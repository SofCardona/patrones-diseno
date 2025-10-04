<?php

interface EstrategiaSalida {
    public function mostrarMensaje($mensaje, $datos = []);
    public function obtenerTipo();
}

class SalidaConsola implements EstrategiaSalida {
    public function mostrarMensaje($mensaje, $datos = []) {
        $output = "CONSOLA: " . $mensaje;
        if (!empty($datos)) {
            $output .= "\nDatos adicionales: " . print_r($datos, true);
        }
        return $output;
    }
    
    public function obtenerTipo() {
        return "Consola de texto plano";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrarMensaje($mensaje, $datos = []) {
        $estructura = [
            "tipo" => "JSON",
            "timestamp" => date("Y-m-d H:i:s"),
            "mensaje" => $mensaje,
            "datos" => $datos
        ];
        return json_encode($estructura, JSON_PRETTY_PRINT);
    }
    
    public function obtenerTipo() {
        return "Formato JSON estructurado";
    }
}

class SalidaTXT implements EstrategiaSalida {
    private $contador = 1;
    
    public function mostrarMensaje($mensaje, $datos = []) {
        $linea = str_repeat("=", 50) . "\n";
        $output = $linea;
        $output .= "ARCHIVO TXT - Entrada #" . $this->contador++ . "\n";
        $output .= "Fecha: " . date("d/m/Y H:i:s") . "\n";
        $output .= $linea;
        $output .= "MENSAJE: " . $mensaje . "\n";
        
        if (!empty($datos)) {
            $output .= "DATOS ADICIONALES:\n";
            foreach ($datos as $clave => $valor) {
                $output .= "  - {$clave}: {$valor}\n";
            }
        }
        
        $output .= $linea;
        return $output;
    }
    
    public function obtenerTipo() {
        return "Archivo de texto plano (.txt)";
    }
}

?>