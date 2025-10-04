<?php

require_once 'AdapterPattern.php';

echo "=== EJERCICIO 2: PATRÓN ADAPTER ===\n\n";

$windows10 = new SistemaWindows10();

echo "Windows 10 puede aceptar archivos de versiones anteriores gracias al patrón Adapter:\n\n";

echo "--- PROCESANDO ARCHIVO DE WINDOWS 7 ---\n";
$adapterW7 = new AdapterWindows7();
$windows10->procesarConSistema($adapterW7, "documento_viejo.doc", ["texto" => "Contenido legacy"]);

echo "--- PROCESANDO ARCHIVO DE EXCEL ---\n";
$adapterExcel = new AdapterExcel();
$windows10->procesarConSistema($adapterExcel, "hoja_calculo.xlsx", ["col1", "col2", "col3"]);

echo "--- PROCESANDO ARCHIVO DE POWERPOINT ---\n";
$adapterPowerPoint = new AdapterPowerPoint();
$windows10->procesarConSistema($adapterPowerPoint, "presentacion.pptx", ["slide1", "slide2", "slide3"]);

echo "El patrón Adapter permite que Windows 10 trabaje con archivos de diferentes versiones\n";
echo "sin importar que tengan interfaces o métodos diferentes.\n";

?>