<?php

require_once __DIR__ . '/vendor/autoload.php';

$text = isset($_GET['text']) ? (string) $_GET['text'] : '0';

$generator = new Picqer\Barcode\BarcodeGeneratorSVG();

$barcode = $generator->getBarcode(
    $text,
    $generator::TYPE_CODE_128,
    2,
    50
);

// Menghapus deklarasi XML agar tidak menyebabkan error
$barcode = preg_replace('/<\?xml.*?\?>/s', '', $barcode);

header('Content-Type: image/svg+xml; charset=utf-8');

echo trim($barcode);
exit;
