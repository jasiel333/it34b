<?php 

function exportCsv(string $filename, array $headers, array $rows): void
{
    if(ob_get_level()){
        ob_end_clean();
    }

    $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename);
    $safeName .= '_' .date('Y-m-d_Hi/s') . '.csv';

    header('Content-Type: text/csv;charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $safeName . '"');
    header('pragma: no-cache');
    header('expires: 0');

    $out = fopen('php://output', 'w');

    fwrite($out, "\xEF\xBB\xBF"); 

    fputcsv($out, $headers);

    foreach ($rows as $row) {
        fputcsv($out, array_values ($row));
    }

    fclose($out);

    exit;
}
?>