<?php
echo "Versi PHP: " . PHP_VERSION . "<br>";

echo "Lokasi php.ini: " . php_ini_loaded_file() . "<br>";

echo "GD aktif: ";
var_dump(extension_loaded('gd'));

echo "<br>Fungsi imagecreatefrompng tersedia: ";
var_dump(function_exists('imagecreatefrompng'));
?>