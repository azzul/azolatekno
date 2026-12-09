<?php
$zip = new ZipArchive();
$zipPath = 'C:/Users/SOMEONE/.gemini/antigravity/brain/89e89757-55f4-4ac6-8f30-3e21095a4094/.user_uploaded/media_1795832048068_5defa72f.zip';
if ($zip->open($zipPath) === true) {
    $queriesCsv = $zip->getFromName('Queries.csv');
    $pagesCsv = $zip->getFromName('Pages.csv');
    echo "=== TOP QUERIES (by impressions, pos >= 40) ===\n";
    $lines = array_filter(explode("\n", str_replace("\r", "", $queriesCsv)));
    array_shift($lines);
    $count = 0;
    foreach ($lines as $line) {
        $cols = str_getcsv($line);
        if (count($cols) >= 5) {
            $q = $cols[0]; $clicks = (int)$cols[1]; $imp = (int)$cols[2]; $ctr = $cols[3]; $pos = (float)$cols[4];
            if ($pos >= 40 && $imp >= 5) {
                echo sprintf("%-45s | clicks=%d imp=%d pos=%.1f\n", $q, $clicks, $imp, $pos);
                if (++$count >= 20) break;
            }
        }
    }
    echo "\n=== SERVICE PAGES IN GSC ===\n";
    $plines = array_filter(explode("\n", str_replace("\r", "", $pagesCsv)));
    array_shift($plines);
    foreach ($plines as $line) {
        $cols = str_getcsv($line);
        if (count($cols) >= 5 && (str_contains($cols[0], '/layanan/') || str_contains($cols[0], '/jasa-'))) {
            echo sprintf("%-65s | clicks=%s imp=%s pos=%s\n", $cols[0], $cols[1], $cols[2], $cols[4]);
        }
    }
    $zip->close();
}
