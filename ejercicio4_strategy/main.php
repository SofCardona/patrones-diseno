<?php

require_once 'SistemaMensajes.php';

echo "=== EJERCICIO 4: PATRÓN STRATEGY ===\n\n";

$sistema = new SistemaMensajes();

echo "Sistema iniciado con estrategia: " . $sistema->obtenerEstrategiaActual() . "\n\n";

$mensajeError = TiposMensajes::obtenerMensajeError(404, "Archivo no encontrado");
$mensajeInfo = TiposMensajes::obtenerMensajeInfo("Proceso iniciado", "El sistema ha comenzado la sincronización de datos");
$mensajeExito = TiposMensajes::obtenerMensajeExito("Usuario registrado correctamente");

echo "--- USANDO ESTRATEGIA DE CONSOLA ---\n";
echo $sistema->procesarMensaje($mensajeError['mensaje'], $mensajeError['datos']) . "\n\n";

echo "--- CAMBIANDO A ESTRATEGIA JSON ---\n";
$sistema->setEstrategia(new SalidaJSON());
echo $sistema->procesarMensaje($mensajeInfo['mensaje'], $mensajeInfo['datos']) . "\n\n";

echo "--- CAMBIANDO A ESTRATEGIA TXT ---\n";
$sistema->setEstrategia(new SalidaTXT());
echo $sistema->procesarMensaje($mensajeExito['mensaje'], $mensajeExito['datos']) . "\n\n";

echo "--- PROCESANDO MÁS MENSAJES EN FORMATO TXT ---\n";
$sistema->procesarMensaje("Sistema reiniciado", ["servidor" => "web01", "tiempo" => "3.2s"]);
echo "\n";
$resultado = $sistema->procesarMensaje("Backup completado", ["archivos" => 1250, "tamaño" => "2.5GB"]);
echo $resultado . "\n\n";

echo "--- VOLVIENDO A JSON PARA REPORTE FINAL ---\n";
$sistema->setEstrategia(new SalidaJSON());
echo $sistema->procesarMensaje("Reporte del día", [
    "mensajes_procesados" => 5,
    "errores" => 1,
    "formato_actual" => "JSON"
]) . "\n\n";

$sistema->mostrarHistorial();

echo "El patrón Strategy permite cambiar dinámicamente cómo se muestran los mensajes\n";
echo "sin modificar el código del sistema principal. Cada estrategia maneja\n";
echo "el formato de salida de manera independiente.\n";

?>