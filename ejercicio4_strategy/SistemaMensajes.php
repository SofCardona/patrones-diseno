<?php

require_once 'EstrategiasSalida.php';

class SistemaMensajes {
    private $estrategia;
    private $historial = [];
    
    public function __construct(EstrategiaSalida $estrategia = null) {
        $this->estrategia = $estrategia ?? new SalidaConsola();
    }
    
    public function setEstrategia(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
        echo "Estrategia cambiada a: " . $this->estrategia->obtenerTipo() . "\n\n";
    }
    
    public function procesarMensaje($mensaje, $datos = []) {
        $resultado = $this->estrategia->mostrarMensaje($mensaje, $datos);
        
        $this->historial[] = [
            'tipo' => $this->estrategia->obtenerTipo(),
            'mensaje' => $mensaje,
            'fecha' => date("Y-m-d H:i:s")
        ];
        
        return $resultado;
    }
    
    public function obtenerEstrategiaActual() {
        return $this->estrategia->obtenerTipo();
    }
    
    public function mostrarHistorial() {
        echo "HISTORIAL DE MENSAJES:\n";
        foreach ($this->historial as $index => $entrada) {
            echo ($index + 1) . ". [{$entrada['fecha']}] {$entrada['tipo']}: {$entrada['mensaje']}\n";
        }
        echo "\n";
    }
}

class TiposMensajes {
    public static function obtenerMensajeError($codigo, $descripcion) {
        return [
            'mensaje' => "ERROR #{$codigo}: {$descripcion}",
            'datos' => [
                'codigo_error' => $codigo,
                'nivel' => 'ERROR',
                'solucion' => 'Contacte al administrador del sistema'
            ]
        ];
    }
    
    public static function obtenerMensajeInfo($titulo, $contenido) {
        return [
            'mensaje' => "INFO: {$titulo}",
            'datos' => [
                'contenido' => $contenido,
                'nivel' => 'INFORMATIVO',
                'categoria' => 'Sistema'
            ]
        ];
    }
    
    public static function obtenerMensajeExito($operacion) {
        return [
            'mensaje' => "ÉXITO: {$operacion}",
            'datos' => [
                'estado' => 'completado',
                'nivel' => 'SUCCESS',
                'timestamp' => time()
            ]
        ];
    }
}

?>