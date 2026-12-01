<?php
// Include this file from the host plugin with require_once.
require_once __DIR__ . '/html-tabelle-xlsx.php';

add_action('admin_post_mein_plugin_html_xlsx', function () {
    if (!is_user_logged_in()) wp_die((function_exists('__') ? __('Permission denied.', 'foodle-for-democracy-poll') : 'Permission denied.'), '', ['response'=>403]);
    check_admin_referer('mein_plugin_html_xlsx');
    $file=null;
    try {
        $html=$_POST['tabelle']??null;
        if (!is_string($html)) throw new InvalidArgumentException((function_exists('__') ? __('The table is missing.', 'foodle-for-democracy-poll') : 'The table is missing.'));
        $file=micha_html_xlsx_datei(wp_unslash($html));
        if (headers_sent()) throw new RuntimeException((function_exists('__') ? __('The download was prevented by earlier output.', 'foodle-for-democracy-poll') : 'The download was prevented by earlier output.'));
        $name=isset($_POST['dateiname'])&&is_string($_POST['dateiname'])?sanitize_file_name(wp_unslash($_POST['dateiname'])):'table.xlsx';
        $name=preg_replace('/[^A-Za-z0-9._-]/','-',$name);
        if (!preg_match('/\.xlsx$/i',$name))$name.='.xlsx';
        nocache_headers();header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$name.'"');header('Content-Length: '.filesize($file));
        header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');
        readfile($file);
    } catch(Throwable $error) {
        if($file&&is_file($file)){unlink($file);$file=null;}
        wp_die(esc_html($error->getMessage()),__('XLSX export', 'foodle-for-democracy-poll'),['response'=>400]);
    } finally {if($file&&is_file($file))unlink($file);}
    exit;
});

/** Pass the table selector when rendering the button on your plugin page. */
function mein_plugin_tabellenexport_button($selektor, $dateiname='table.xlsx', $formatierung=true, $formatauswahl=false) {
    if(!is_user_logged_in())return;
    wp_enqueue_script('mein-plugin-html-xlsx',plugins_url('html-tabelle-xlsx.js',__FILE__),[], '1.5.0',true);
    global $wp_locale;
    wp_localize_script('mein-plugin-html-xlsx','MeinPluginHtmlXlsx',[
        'url'=>admin_url('admin-post.php'),'nonce'=>wp_create_nonce('mein_plugin_html_xlsx'),
        'decimalSeparator'=>isset($wp_locale->number_format['decimal_point'])?$wp_locale->number_format['decimal_point']:'.',
        'strings'=>[
            'exporting'=>__('Creating export …', 'foodle-for-democracy-poll'),
            'selector'=>__('The selector must match exactly one HTML table.', 'foodle-for-democracy-poll'),
            'failed'=>__('Export failed.', 'foodle-for-democracy-poll'),
            'created'=>__('File created.', 'foodle-for-democracy-poll'),
            'timeout'=>__('The request timed out. Please try again.', 'foodle-for-democracy-poll'),
            'network'=>__('The export request could not be completed. Please try again.', 'foodle-for-democracy-poll'),
        ],
    ]);
    if($formatauswahl){
        echo '<span data-html-xlsx-controls style="display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap">';
        echo '<label style="display:inline-flex;align-items:center;gap:4px;margin:0;font-size:0.85em;"><input type="checkbox" data-html-xlsx-formats checked style="margin:0"> <span>'.esc_html__('Cell Formats', 'foodle-for-democracy-poll').'</span></label>';
    }
    $format_text = ( $formatierung ) ? ' (' . __('with cell formats','foodle-for-democracy-poll') . ")" : ' (' . __('no formats','foodle-for-democracy-poll') . ")";
    $format_text = ( $formatauswahl ) ? '' : $format_text;
    echo '<button type="button" class="button foodle-download-button" data-html-xlsx-table="'.esc_attr($selektor).'" data-html-xlsx-filename="'.esc_attr($dateiname).'" data-html-xlsx-formatting="'.($formatierung?'1':'0').'">'.esc_html__('Download to EXCEL format', 'foodle-for-democracy-poll').$format_text.'</button>';
    echo '<span data-html-xlsx-status role="status" style="margin-inline-start:8px;color:DarkCyan;font-size:0.85em;"></span>';
    if($formatauswahl)echo '</span>';
}
