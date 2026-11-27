<?php
$converter = json_decode(file_get_contents(__DIR__ . '/jednotky.json'), true);
require __DIR__ . '/../_includes/converter.php';
