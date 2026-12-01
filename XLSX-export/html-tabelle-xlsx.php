<?php
/** HTML table -> genuine XLSX with merged cells. SPDX-License-Identifier: GPL-2.0-or-later */
require_once __DIR__ . '/xlsx-export.php';

function micha_html_xlsx_text(DOMNode $node) {
    if ($node instanceof DOMText) return preg_replace('/[\t\r\n\f ]+/u', ' ', $node->nodeValue);
    if (!($node instanceof DOMElement)) return '';
    $tag = strtolower($node->tagName);
    if (in_array($tag, ['script','style','template','table'], true)) return '';
    if ($tag === 'br') return "\n";
    $text = '';
    foreach ($node->childNodes as $child) $text .= micha_html_xlsx_text($child);
    return in_array($tag, ['p','div','li','section','h1','h2','h3','h4','pre'], true) ? "\n".$text."\n" : $text;
}

/** Conservative locale-aware detection; IDs, dates, formulas and long digit strings stay text. */
function micha_html_xlsx_zahl($text, $decimal='.') {
    $value=trim($text);if($value===''||strpos($value,"\n")!==false)return $text;
    $group=$decimal===','?'.':',';
    $d=preg_quote($decimal,'/');$g=preg_quote($group,'/');
    // A leading plus is left untouched because it commonly denotes a phone number.
    $plain='(?:0|[1-9][0-9]*)';
    $grouped='[1-9][0-9]{0,2}(?:'.$g.'[0-9]{3})+';
    $spaced='[1-9][0-9]{0,2}(?:[ \x{00A0}\x{202F}][0-9]{3})+';
    if(!preg_match('/^-?(?:'.$plain.'|'.$grouped.'|'.$spaced.')(?:'.$d.'[0-9]+)?$/uD',$value))return $text;
    $normal=str_replace([$group,' ',"\xC2\xA0","\xE2\x80\xAF"],'',$value);
    $normal=str_replace($decimal,'.',$normal);
    // Excel supports only 15 significant decimal digits. Never silently round identifiers.
    $digits=preg_replace('/[^0-9]/','',$normal);
    if(strlen(ltrim($digits,'0'))>15)return $text;
    $number=(float)$normal;if(!is_finite($number))return $text;
    return $number;
}

/** $html contains exactly one table, such as the outerHTML captured by JavaScript. */
function micha_html_xlsx_daten($html) {
    if (!is_string($html) || strlen($html) > 2*1024*1024) throw new InvalidArgumentException((function_exists('__') ? __('The table is missing or exceeds 2 MB.', 'foodle-for-democracy-poll') : 'The table is missing or exceeds 2 MB.'));
    if (!class_exists('DOMDocument')) throw new RuntimeException((function_exists('__') ? __('The PHP DOM extension is required.', 'foodle-for-democracy-poll') : 'The PHP DOM extension is required.'));
    if (preg_match('//u', $html) !== 1) throw new InvalidArgumentException((function_exists('__') ? __('The table must use UTF-8 encoding.', 'foodle-for-democracy-poll') : 'The table must use UTF-8 encoding.'));
    $doc = new DOMDocument(); $prior = libxml_use_internal_errors(true);
    try {
        $ok = $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_NONET | LIBXML_COMPACT);
    } finally { libxml_clear_errors(); libxml_use_internal_errors($prior); }
    if (!$ok) throw new InvalidArgumentException((function_exists('__') ? __('Could not parse the HTML.', 'foodle-for-democracy-poll') : 'Could not parse the HTML.'));
    $xpath = new DOMXPath($doc);
    $tables = $xpath->query('//table[not(ancestor::table)]');
    if ($tables->length !== 1) throw new InvalidArgumentException((function_exists('__') ? __('Please provide exactly one table.', 'foodle-for-democracy-poll') : 'Please provide exactly one table.'));
    $table = $tables->item(0);
    $borders=$table->getAttribute('data-xlsx-formatting')==='1';
    $decimal=$table->getAttribute('data-xlsx-decimal-separator');
    if(!in_array($decimal,['.',','],true)){
        global $wp_locale;$decimal=isset($wp_locale->number_format['decimal_point'])?$wp_locale->number_format['decimal_point']:'.';
        if(!in_array($decimal,['.',','],true))$decimal='.';
    }
    if ($xpath->query('.//table', $table)->length) throw new InvalidArgumentException((function_exists('__') ? __('Nested tables are not supported.', 'foodle-for-democracy-poll') : 'Nested tables are not supported.'));
    // Browser order: header, body, footer, regardless of tfoot position in the source.
    $groups = []; $foot = []; $body = [];
    foreach ($table->childNodes as $child) {
        if (!($child instanceof DOMElement)) continue;
        $tag = strtolower($child->tagName);
        if ($tag === 'tr') { $body[] = $child; continue; }
        if ($body) { $groups[] = ['rows'=>$body, 'head'=>false]; $body=[]; }
        if (in_array($tag,['thead','tbody','tfoot'],true)) {
            $rows = []; foreach ($child->childNodes as $row) if ($row instanceof DOMElement && strtolower($row->tagName)==='tr') $rows[]=$row;
            $group=['rows'=>$rows,'head'=>$tag==='thead'];
            if ($tag==='thead') array_unshift($groups,$group); elseif ($tag==='tfoot') $foot[]=$group; else $groups[]=$group;
        }
    }
    if ($body) $groups[]=['rows'=>$body,'head'=>false];
    $groups=array_merge($groups,$foot);
    $grid=[]; $occupied=[]; $merges=[]; $bold=[]; $styles=[]; $r=0; $width=0; $header=0; $leading=true;
    foreach ($groups as $group) {
        $rows=$group['rows'];$groupEnd=$r+count($rows);
        foreach ($rows as $row) {
            if ($r>=10000) throw new InvalidArgumentException((function_exists('__') ? __('A maximum of 10000 table rows is supported.', 'foodle-for-democracy-poll') : 'A maximum of 10000 table rows is supported.'));
            $c=0;$allHead=true;$found=false;
            foreach ($row->childNodes as $cell) {
                if (!($cell instanceof DOMElement) || !in_array(strtolower($cell->tagName),['td','th'],true)) continue;
                $found=true;$isHead=strtolower($cell->tagName)==='th';$allHead=$allHead&&$isHead;
                while(isset($occupied[$r][$c])) $c++;
                $cs=$cell->getAttribute('colspan');$rs=$cell->getAttribute('rowspan');
                $cs=ctype_digit(trim($cs))?max(1,min(1000,(int)$cs)):1;
                $rs=ctype_digit(trim($rs))?min(65534,(int)$rs):1;
                $rs=$rs===0?$groupEnd-$r:min(max(1,$rs),$groupEnd-$r);
                if ($c+$cs>16384 || ($r+$rs)*max($width,$c+$cs)>100000) throw new InvalidArgumentException((function_exists('__') ? __('The table is too large for this compact exporter.', 'foodle-for-democracy-poll') : 'The table is too large for this compact exporter.'));
                $style=['bold'=>$isHead];
                foreach(['bg','fg']as$key){$value=$cell->getAttribute('data-xlsx-'.$key);if(preg_match('/^[0-9a-f]{6}$/iD',$value))$style[$key]=strtoupper($value);}
                $weight=$cell->getAttribute('data-xlsx-bold');if($weight==='0'||$weight==='1')$style['bold']=$weight==='1';
                $align=$cell->getAttribute('data-xlsx-align');if(in_array($align,['left','center','right','justify'],true))$style['align']=$align;
                $vertical=$cell->getAttribute('data-xlsx-vertical');if(in_array($vertical,['top','center','bottom'],true))$style['vertical']=$vertical;
                for($y=$r;$y<$r+$rs;$y++) for($x=$c;$x<$c+$cs;$x++) {
                    if(isset($occupied[$y][$x])) throw new InvalidArgumentException((function_exists('__') ? __('Overlapping colspan/rowspan ranges.', 'foodle-for-democracy-poll') : 'Overlapping colspan/rowspan ranges.'));
                    $occupied[$y][$x]=true;$grid[$y][$x]='';$styles[$y][$x]=$style;
                    if($borders)$styles[$y][$x]['border']=($x===$c?1:0)|($x===$c+$cs-1?2:0)|($y===$r?4:0)|($y===$r+$rs-1?8:0);
                }
                $text='';foreach($cell->childNodes as $child)$text.=micha_html_xlsx_text($child);
                $text=preg_replace('/ *\n */u',"\n",$text);$text=preg_replace('/\n{3,}/',"\n\n",$text);
                $text=trim($text," \t\r\n");
                $grid[$r][$c]=($isHead||$cell->getAttribute('data-xlsx-type')==='text')?$text:micha_html_xlsx_zahl($text,$decimal);if($isHead)$bold[$r][$c]=true;
                if($cs>1||$rs>1)$merges[]=micha_xlsx_spalte($c).($r+1).':'.micha_xlsx_spalte($c+$cs-1).($r+$rs);
                $c+=$cs;$width=max($width,$c);
            }
            if($leading&&($group['head']||($found&&$allHead)))$header++;else $leading=false;
            $r++;
        }
    }
    if(!$r||!$width)throw new InvalidArgumentException((function_exists('__') ? __('The table does not contain any cells.', 'foodle-for-democracy-poll') : 'The table does not contain any cells.'));
    if($r*$width>100000)throw new InvalidArgumentException((function_exists('__') ? __('The table contains too many cells.', 'foodle-for-democracy-poll') : 'The table contains too many cells.'));
    if($borders)for($y=0;$y<$r;$y++)for($x=0;$x<$width;$x++)if(!isset($styles[$y][$x]))$styles[$y][$x]=['border'=>15];
    if($borders)for($y=0;$y<$r;$y++)for($x=0;$x<$width;$x++)if(!isset($styles[$y][$x]))$styles[$y][$x]=['bold'=>false,'border'=>15];
    $values=[];for($y=0;$y<$r;$y++){$line=array_fill(0,$width,'');foreach($grid[$y]??[]as$x=>$v)$line[$x]=$v;$values[]=$line;}
    return ['rows'=>$values,'layout'=>['header_rows'=>$header,'merges'=>$merges,'bold_cells'=>$bold,'cell_styles'=>$styles]];
}

function micha_html_xlsx_datei($html, $blattname=null) {
    $data=micha_html_xlsx_daten($html);$first=array_shift($data['rows']);
    return micha_xlsx_datei($first,$data['rows'],$blattname,$data['layout']);
}
