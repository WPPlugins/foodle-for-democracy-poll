<?php
/**
 * Small procedural XLSX exporter. PHP >= 7.4, UTF-8.
 * Standalone with ZipArchive; falls back to PclZip in WordPress.
 * Native numeric values use numeric cells; strings remain text, preserving leading zeros.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

function micha_xlsx_xml($text) {
    // Replace invalid UTF-8, remove XML control characters, and protect Excel escapes.
    $text = htmlspecialchars((string) $text, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x{FFFE}\x{FFFF}]/u', '', $text);
    if (preg_match_all('/./us', html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8'), $chars) > 32767) {
        throw new InvalidArgumentException((function_exists('__') ? __('A cell must not contain more than 32767 characters.', 'foodle-for-democracy-poll') : 'A cell must not contain more than 32767 characters.'));
    }
    return preg_replace('/_x([0-9A-Fa-f]{4})_/', '_x005F_x$1_', $text);
}

function micha_xlsx_spalte($index) {
    $name = '';
    do { $name = chr(65 + $index % 26) . $name; $index = intdiv($index, 26) - 1; } while ($index >= 0);
    return $name;
}

function micha_xlsx_zeile(array $werte, $nummer, $stil = 0, array $fett = [], array $stile = []) {
    $xml = '<row r="' . $nummer . '">';
    foreach (array_values($werte) as $i => $wert) {
        if ($wert !== null && !is_scalar($wert)) throw new InvalidArgumentException((function_exists('__') ? __('Cells must contain scalar values.', 'foodle-for-democracy-poll') : 'Cells must contain scalar values.'));
        $reference=micha_xlsx_spalte($i).$nummer;$style=$stile[$i] ?? (isset($fett[$i]) ? 1 : $stil);
        if((is_int($wert)||is_float($wert))&&is_finite((float)$wert)){
            $xml.='<c r="'.$reference.'" t="n" s="'.$style.'"><v>'.json_encode($wert,JSON_PRESERVE_ZERO_FRACTION).'</v></c>';
        }else{
            $xml.='<c r="'.$reference.'" t="inlineStr" s="'.$style.'"><is><t xml:space="preserve">'.micha_xlsx_xml($wert??'').'</t></is></c>';
        }
    }
    return $xml . '</row>';
}

/** Deduplicate workbook styles; only validated colour and alignment values enter XML. */
function micha_xlsx_stil($style, &$registry, &$keys) {
    $normal=['bold'=>!empty($style['bold']),'bg'=>null,'fg'=>null,'align'=>'left','vertical'=>'top','border'=>0];
    foreach(['bg','fg']as$key)if(isset($style[$key])&&preg_match('/^[A-Fa-f0-9]{6}$/D',$style[$key]))$normal[$key]=strtoupper($style[$key]);
    if(in_array($style['align']??'', ['left','center','right','justify'],true))$normal['align']=$style['align'];
    if(in_array($style['vertical']??'', ['top','center','bottom'],true))$normal['vertical']=$style['vertical'];
    if(isset($style['border'])&&is_int($style['border'])&&$style['border']>=0&&$style['border']<=15)$normal['border']=$style['border'];
    $key=json_encode($normal);
    if(!isset($keys[$key])){
        if(count($registry)>=4096)throw new RuntimeException(function_exists('__')?__('Too many different cell styles.', 'foodle-for-democracy-poll'):'Too many different cell styles.');
        $keys[$key]=count($registry);$registry[]=$normal;
    }
    return $keys[$key];
}

function micha_xlsx_stile_xml($registry) {
    $fonts=[];$fontKeys=[];$fills=['<fill><patternFill patternType="none"/></fill>','<fill><patternFill patternType="gray125"/></fill>'];$fillKeys=[];$xfs=[];
    foreach($registry as$style){
        $font='<font>'.($style['bold']?'<b/>':'').'<sz val="11"/><name val="Calibri"/>'.($style['fg']?'<color rgb="FF'.$style['fg'].'"/>':'').'</font>';
        if(!isset($fontKeys[$font])){$fontKeys[$font]=count($fonts);$fonts[]=$font;}
        $fillId=0;
        if($style['bg']){if(!isset($fillKeys[$style['bg']])){$fillKeys[$style['bg']]=count($fills);$fills[]='<fill><patternFill patternType="solid"><fgColor rgb="FF'.$style['bg'].'"/><bgColor indexed="64"/></patternFill></fill>';}$fillId=$fillKeys[$style['bg']];}
        $xfs[]='<xf numFmtId="0" fontId="'.$fontKeys[$font].'" fillId="'.$fillId.'" borderId="'.$style['border'].'" xfId="0" applyBorder="1" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="'.$style['align'].'" vertical="'.$style['vertical'].'" wrapText="1"/></xf>';
    }
    $borders='';
    for($mask=0;$mask<16;$mask++){
        $borders.='<border>';
        foreach(['left'=>1,'right'=>2,'top'=>4,'bottom'=>8]as$side=>$bit)$borders.=($mask&$bit)?'<'.$side.' style="thin"><color rgb="FF808080"/></'.$side.'>':'<'.$side.'/>';
        $borders.='<diagonal/></border>';
    }
    return '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="'.count($fonts).'">'.implode('',$fonts).'</fonts><fills count="'.count($fills).'">'.implode('',$fills).'</fills><borders count="16">'. $borders .'</borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="'.count($xfs).'">'.implode('',$xfs).'</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
}

/** Returns a temporary XLSX path. Remove it with unlink() after use. */
function micha_xlsx_datei(array $spalten, iterable $zeilen, $blattname = null, array $layout = []) {
    $blattname = $blattname ?? (function_exists('__') ? __('Table', 'foodle-for-democracy-poll') : 'Table');
    $spalten = array_values($spalten);
    if (!$spalten || count($spalten) > 16384) throw new InvalidArgumentException((function_exists('__') ? __('Invalid number of columns.', 'foodle-for-democracy-poll') : 'Invalid number of columns.'));
    if (!is_string($blattname) || $blattname === '' || preg_match('/[\\\\\/\?\*\[\]:]/u', $blattname) || substr($blattname, 0, 1) === "'" || substr($blattname, -1) === "'" || preg_match_all('/./us', $blattname) > 31) {
        throw new InvalidArgumentException((function_exists('__') ? __('Invalid worksheet name (maximum 31 characters).', 'foodle-for-democracy-poll') : 'Invalid worksheet name (maximum 31 characters).'));
    }
    $sheet = tempnam(sys_get_temp_dir(), 'xlsx-sheet-');
    $archive = tempnam(sys_get_temp_dir(), 'xlsx-file-');
    $handle = false;
    try {
        if (!$sheet || !$archive) throw new RuntimeException((function_exists('__') ? __('Could not create a temporary file.', 'foodle-for-democracy-poll') : 'Could not create a temporary file.'));
        foreach ([$sheet, $archive] as $file) {
            if (!@chmod($file, 0600) && PHP_OS_FAMILY !== 'Windows') throw new RuntimeException((function_exists('__') ? __('Could not protect the temporary file.', 'foodle-for-democracy-poll') : 'Could not protect the temporary file.'));
        }
        $handle = fopen($sheet, 'wb');
        if (!$handle) throw new RuntimeException((function_exists('__') ? __('Could not write the worksheet.', 'foodle-for-democracy-poll') : 'Could not write the worksheet.'));
        $write = static function ($data) use ($handle) {
            $offset = 0; $length = strlen($data);
            while ($offset < $length) {
                $written = fwrite($handle, substr($data, $offset));
                if ($written === false || $written === 0) throw new RuntimeException((function_exists('__') ? __('An error occurred while writing the worksheet.', 'foodle-for-democracy-poll') : 'An error occurred while writing the worksheet.'));
                $offset += $written;
            }
        };
        $kopf = isset($layout['header_rows']) ? (int) $layout['header_rows'] : 1;
        $fett = $layout['bold_cells'] ?? [];
        $registry=[];$styleKeys=[];
        micha_xlsx_stil([], $registry, $styleKeys);micha_xlsx_stil(['bold'=>true], $registry, $styleKeys);
        $cellStyles=[];
        foreach($layout['cell_styles']??[]as$y=>$row)foreach($row as$x=>$style)$cellStyles[$y][$x]=micha_xlsx_stil($style,$registry,$styleKeys);
        $merges = $layout['merges'] ?? [];
        $write('<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetViews><sheetView workbookViewId="0">');
        if ($kopf > 0) $write('<pane ySplit="'.$kopf.'" topLeftCell="A'.($kopf+1).'" activePane="bottomLeft" state="frozen"/>');
        $write('</sheetView></sheetViews><cols>');
        foreach ($spalten as $i => $label) {
            $width = max(14, min(45, strlen((string) $label) + 6));
            $write('<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $width . '" customWidth="1"/>');
        }
        $write('</cols><sheetData>' . micha_xlsx_zeile($spalten, 1, $layout ? 0 : 1, $fett[0] ?? [], $cellStyles[0] ?? []));
        $n = 1;
        foreach ($zeilen as $zeile) {
            if (!is_array($zeile) || count($zeile) > count($spalten)) throw new InvalidArgumentException((function_exists('__') ? __('Invalid data row.', 'foodle-for-democracy-poll') : 'Invalid data row.'));
            if ($n >= 1048576) throw new RuntimeException((function_exists('__') ? __('The Excel row limit has been exceeded.', 'foodle-for-democracy-poll') : 'The Excel row limit has been exceeded.'));
            $n++;
            $write(micha_xlsx_zeile(array_pad(array_values($zeile), count($spalten), ''), $n, 0, $fett[$n-1] ?? [], $cellStyles[$n-1] ?? []));
        }
        $write('</sheetData>');
        if (!$merges && $kopf === 1) $write('<autoFilter ref="A1:'.micha_xlsx_spalte(count($spalten)-1).$n.'"/>');
        if ($merges) {
            $write('<mergeCells count="'.count($merges).'">');
            foreach ($merges as $ref) {
                if (!preg_match('/^[A-Z]+[1-9][0-9]*:[A-Z]+[1-9][0-9]*$/D', $ref)) throw new InvalidArgumentException((function_exists('__') ? __('Invalid merged-cell range.', 'foodle-for-democracy-poll') : 'Invalid merged-cell range.'));
                $write('<mergeCell ref="'.$ref.'"/>');
            }
            $write('</mergeCells>');
        }
        $write('</worksheet>');
        if (!fclose($handle)) throw new RuntimeException((function_exists('__') ? __('Could not finish writing the worksheet.', 'foodle-for-democracy-poll') : 'Could not finish writing the worksheet.'));
        $handle = false;
        $prefix = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
            $parts=[
                '[Content_Types].xml'=>'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
                '_rels/.rels'=>'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
                'xl/workbook.xml'=>'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="'.micha_xlsx_xml($blattname).'" sheetId="1" r:id="rId1"/></sheets></workbook>',
                'xl/_rels/workbook.xml.rels'=>'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
                'xl/styles.xml'=>micha_xlsx_stile_xml($registry),
            ];

        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($archive, ZipArchive::OVERWRITE) !== true) throw new RuntimeException((function_exists('__') ? __('Could not open the ZIP archive.', 'foodle-for-democracy-poll') : 'Could not open the ZIP archive.'));
            try {
                foreach ($parts as $name => $content) if (!$zip->addFromString($name, $prefix . $content)) throw new RuntimeException((function_exists('__') ? __('Could not write an XLSX component.', 'foodle-for-democracy-poll') : 'Could not write an XLSX component.'));
                if (!$zip->addFile($sheet, 'xl/worksheets/sheet1.xml')) throw new RuntimeException((function_exists('__') ? __('Could not add the worksheet.', 'foodle-for-democracy-poll') : 'Could not add the worksheet.'));
            } catch (Throwable $error) { $zip->close(); throw $error; }
            if (!$zip->close()) throw new RuntimeException((function_exists('__') ? __('Could not finalize the XLSX file.', 'foodle-for-democracy-poll') : 'Could not finalize the XLSX file.'));
        } elseif (defined('ABSPATH') && is_file(ABSPATH . 'wp-admin/includes/class-pclzip.php')) {
            require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
            $files = [];
            foreach ($parts as $name => $content) $files[] = [PCLZIP_ATT_FILE_NAME => $name, PCLZIP_ATT_FILE_CONTENT => $prefix . $content];
            $files[] = [PCLZIP_ATT_FILE_NAME => $sheet, PCLZIP_ATT_FILE_NEW_FULL_NAME => 'xl/worksheets/sheet1.xml'];
            $zip = new PclZip($archive);
            if ($zip->create($files) === 0) throw new RuntimeException((function_exists('__') ? __('Could not create the XLSX file.', 'foodle-for-democracy-poll') : 'Could not create the XLSX file.'));
        } else {
            throw new RuntimeException((function_exists('__') ? __('The PHP ZipArchive extension is required (WordPress can use PclZip instead).', 'foodle-for-democracy-poll') : 'The PHP ZipArchive extension is required (WordPress can use PclZip instead).'));
        }
        return $archive;
    } catch (Throwable $error) {
        if ($archive && is_file($archive)) unlink($archive);
        throw $error;
    } finally {
        if (is_resource($handle)) fclose($handle);
        if ($sheet && is_file($sheet)) unlink($sheet);
    }
}

/** Check permissions and the WordPress nonce first. Call before any HTML output. */
function micha_xlsx_download(array $spalten, iterable $zeilen, $dateiname = 'export.xlsx', $blattname = null) {
    if (headers_sent()) throw new RuntimeException((function_exists('__') ? __('The download must start before any HTML output.', 'foodle-for-democracy-poll') : 'The download must start before any HTML output.'));
    $name = preg_replace('/[^A-Za-z0-9._-]/', '-', $dateiname);
    if (!preg_match('/\.xlsx$/i', $name)) $name .= '.xlsx';
    $file = micha_xlsx_datei($spalten, $zeilen, $blattname);
    try {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . filesize($file));
        if (readfile($file) === false) throw new RuntimeException((function_exists('__') ? __('Could not send the file.', 'foodle-for-democracy-poll') : 'Could not send the file.'));
    } finally { unlink($file); }
    exit;
}
