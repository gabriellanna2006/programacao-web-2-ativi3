<?php
header("Content-Type: application/json");

$marca = $_GET["marca"];
$modelo = $_GET["modelo"];

$ch = curl_init("https://parallelum.com.br/fipe/api/v1/carros/marcas/$marca/modelos/$modelo/anos");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo curl_exec($ch);
curl_close($ch);