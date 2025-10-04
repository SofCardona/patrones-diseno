<?php

abstract class Personaje {
    protected $nombre;
    protected $velocidad;
    
    public function __construct($nombre) {
        $this->nombre = $nombre;
    }
    
    public function getNombre() {
        return $this->nombre;
    }
    
    public function getVelocidad() {
        return $this->velocidad;
    }
    
    abstract public function mostrarInfo();
}

class Esqueleto extends Personaje {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = $this->calcularVelocidadSegunNivel();
    }
    
    private function calcularVelocidadSegunNivel() {
        return 10;
    }
    
    public function mostrarInfo() {
        return "Esqueleto: {$this->nombre}, Velocidad: {$this->velocidad} unidades/seg";
    }
}

class Zombi extends Personaje {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = $this->calcularVelocidadSegunNivel();
    }
    
    private function calcularVelocidadSegunNivel() {
        return 5;
    }
    
    public function mostrarInfo() {
        return "Zombi: {$this->nombre}, Velocidad: {$this->velocidad} unidades/seg";
    }
}

?>