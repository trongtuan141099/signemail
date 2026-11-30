<?php
declare(strict_types=1);
// Render the QR modules carried by the URL. No profile lookup or image storage.
$size = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT, ['options'=>['min_range'=>21,'max_range'=>177]]);
$bits = $_GET['b'] ?? '';
if (!$size || ($size-21)%4 !== 0 || !is_string($bits) || strlen($bits)>5222 || !preg_match('/^[A-Za-z0-9_-]+$/D',$bits)) {
    http_response_code(400); exit;
}
$matrix = base64_decode(strtr($bits,'-_','+/'),true);
if ($matrix === false || strlen($matrix) !== intdiv($size*$size+7,8)) { http_response_code(400); exit; }
// Grayscale PNG with four white modules around the symbol, at four pixels per module.
$scale = 4;
$width = ($size+8)*$scale;
$blank = "\0".str_repeat("\xff",$width);
$rows = str_repeat($blank,4*$scale);
for ($y=0;$y<$size;$y++) {
    $row = "\0".str_repeat("\xff",4*$scale);
    for ($x=0;$x<$size;$x++) {
        $i = $y*$size+$x;
        $dark = ord($matrix[intdiv($i,8)]) & (128 >> ($i%8));
        $row .= str_repeat($dark ? "\0" : "\xff",$scale);
    }
    $rows .= str_repeat($row.str_repeat("\xff",4*$scale),$scale);
}
$rows .= str_repeat($blank,4*$scale);
function png_chunk(string $type,string $data): string {
    return pack('N',strlen($data)).$type.$data.pack('N',crc32($type.$data));
}
header('Content-Type: image/png');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');
header('Cache-Control: private, max-age=86400');
echo "\x89PNG\r\n\x1a\n",png_chunk('IHDR',pack('NNCCCCC',$width,$width,8,0,0,0,0)),png_chunk('IDAT',gzcompress($rows)),png_chunk('IEND','');
