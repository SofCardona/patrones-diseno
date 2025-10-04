<?php

interface SistemaModerno {
    public function abrirArchivo($nombreArchivo);
    public function procesarDatos($datos);
}

class SistemaWindows7 {
    public function abrir_archivo_legacy($archivo) {
        return "Windows 7: Abriendo archivo legacy '{$archivo}' usando método antiguo";
    }
    
    public function procesar_datos_legacy($informacion) {
        return "Windows 7: Procesando datos legacy: " . json_encode($informacion);
    }
    
    public function verificar_compatibilidad() {
        return "Sistema Windows 7 - Métodos legacy disponibles";
    }
}

class SistemaExcel {
    public function openExcelFile($fileName) {
        return "Excel: Abriendo archivo Excel '{$fileName}' con formato .xlsx";
    }
    
    public function processExcelData($excelData) {
        return "Excel: Procesando datos de hoja de cálculo: " . implode(", ", $excelData);
    }
    
    public function getExcelVersion() {
        return "Microsoft Excel 2019";
    }
}

class SistemaPowerPoint {
    public function loadPresentation($presentationName) {
        return "PowerPoint: Cargando presentación '{$presentationName}' formato .pptx";
    }
    
    public function processPresentationData($slideData) {
        return "PowerPoint: Procesando datos de diapositivas: " . count($slideData) . " diapositivas";
    }
    
    public function getPowerPointInfo() {
        return "Microsoft PowerPoint 2019";
    }
}

?>