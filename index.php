<?php

use Mike42\Escpos\Printer as PosPrinter;

require 'vendor/autoload.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$setting = file_get_contents('setting.json');
$setting = json_decode($setting);

$data = $_POST;
$printerName = $setting->printerName;
$paperSize = $setting->paperSize;

$connector = new \Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printerName);
$printer = new PosPrinter($connector);

$text = $_POST['print_string'];

$printer->text($text);

$printer->feed(1);

$printer->cut();

$printer->pulse();

$printer->close();

}