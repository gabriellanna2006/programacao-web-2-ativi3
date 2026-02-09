<?php
header("Content-Type: application/json");

$ch = curl_init("https://parallelum.com.br/fipe/api/v1/carros/marcas");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo curl_exec($ch);
curl_close($ch);