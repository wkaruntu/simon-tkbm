<?php
header('Content-Type: text/plain');

if (extension_loaded('gd')) {
    echo "✅ Ekstensi GD aktif\n";
    $gdInfo = gd_info();
    print_r($gdInfo);
} else {
    echo "❌ Ekstensi GD belum aktif. Silakan aktifkan di php.ini\n";
}
