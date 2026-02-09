<?php
header("Content-Type: application/json");

$marca = $_GET["marca"];
$modelo = $_GET["modelo"];
$ano = $_GET["ano"];

$ch = curl_init("https://parallelum.com.br/fipe/api/v1/carros/marcas/$marca/modelos/$modelo/anos/$ano");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo curl_exec($ch);
curl_close($ch);