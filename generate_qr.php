<?php
require_once "phpqrcode/qrlib.php";

$text = $_GET["text"] ?? "NO DATA";

// Output directly as PNG
header('Content-Type: image/png');
QRcode::png($text, false, QR_ECLEVEL_L, 5);
