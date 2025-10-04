<?php

require_once 'SistemasLegacy.php';

class AdapterWindows7 implements SistemaModerno {
    private $sistemaWindows7;
    
    public function __construct() {
        $this->sistemaWindows7 = new SistemaWindows7();
    }
    
    public function abrirArchivo($nombreArchivo) {
        $resultado = $this->sistemaWindows7->abrir_archivo_legacy($nombreArchivo);
        return "ADAPTER W7: " . $resultado;
    }
    
    public function procesarDatos($datos) {
        $resultado = $this->sistemaWindows7->procesar_datos_legacy($datos);
        return "ADAPTER W7: " . $resultado;
    }
    
    public function obtenerInfoSistema() {
        return $this->sistemaWindows7->verificar_compatibilidad();
    }
}

class AdapterExcel implements SistemaModerno {
    private $sistemaExcel;
    
    public function __construct() {
        $this->sistemaExcel = new SistemaExcel();
    }
    
    public function abrirArchivo($nombreArchivo) {
        $resultado = $this->sistemaExcel->openExcelFile($nombreArchivo);
        return "ADAPTER EXCEL: " . $resultado;
    }
    
    public function procesarDatos($datos) {
        $datosArray = is_array($datos) ? $datos : [$datos];
        $resultado = $this->sistemaExcel->processExcelData($datosArray);
        return "ADAPTER EXCEL: " . $resultado;
    }
    
    public function obtenerVersionExcel() {
        return $this->sistemaExcel->getExcelVersion();
    }
}

class AdapterPowerPoint implements SistemaModerno {
    private $sistemaPowerPoint;
    
    public function __construct() {
        $this->sistemaPowerPoint = new SistemaPowerPoint();
    }
    
    public function abrirArchivo($nombreArchivo) {
        $resultado = $this->sistemaPowerPoint->loadPresentation($nombreArchivo);
        return "ADAPTER POWERPOINT: " . $resultado;
    }
    
    public function procesarDatos($datos) {
        $slidesData = is_array($datos) ? $datos : [$datos];
        $resultado = $this->sistemaPowerPoint->processPresentationData($slidesData);
        return "ADAPTER POWERPOINT: " . $resultado;
    }
    
    public function obtenerInfoPowerPoint() {
        return $this->sistemaPowerPoint->getPowerPointInfo();
    }
}

class SistemaWindows10 {
    public function procesarConSistema(SistemaModerno $sistema, $archivo, $datos) {
        echo "Windows 10: Iniciando procesamiento universal...\n";
        echo $sistema->abrirArchivo($archivo) . "\n";
        echo $sistema->procesarDatos($datos) . "\n";
        echo "Windows 10: Procesamiento completado exitosamente.\n\n";
    }
}

?>