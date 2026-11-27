<?php
$map = json_decode(file_get_contents(__DIR__ . '/mapa.json'), true);
require __DIR__ . '/../_includes/slepa-mapa.php';
