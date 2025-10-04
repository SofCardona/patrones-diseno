<?php

interface PersonajeInterface {
    public function atacar();
    public function obtenerDano();
    public function obtenerDescripcion();
}

class PersonajeBase implements PersonajeInterface {
    protected $nombre;
    protected $danoBase;
    
    public function __construct($nombre, $danoBase = 10) {
        $this->nombre = $nombre;
        $this->danoBase = $danoBase;
    }
    
    public function atacar() {
        return "{$this->nombre} ataca con sus puños";
    }
    
    public function obtenerDano() {
        return $this->danoBase;
    }
    
    public function obtenerDescripcion() {
        return "Personaje: {$this->nombre} (Daño base: {$this->danoBase})";
    }
    
    public function getNombre() {
        return $this->nombre;
    }
}

?>