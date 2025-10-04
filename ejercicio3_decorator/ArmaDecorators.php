<?php

require_once 'PersonajeBase.php';

abstract class ArmaDecorator implements PersonajeInterface {
    protected $personaje;
    
    public function __construct(PersonajeInterface $personaje) {
        $this->personaje = $personaje;
    }
    
    public function atacar() {
        return $this->personaje->atacar();
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano();
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion();
    }
}

class EspadaDecorator extends ArmaDecorator {
    private $danoEspada = 15;
    
    public function atacar() {
        return $this->personaje->atacar() . " + ¡Corte de espada mortal!";
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano() + $this->danoEspada;
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " + Espada (+{$this->danoEspada} daño)";
    }
}

class EscudoDecorator extends ArmaDecorator {
    private $defensaEscudo = 5;
    private $danoEscudo = 3;
    
    public function atacar() {
        return $this->personaje->atacar() . " + ¡Golpe con escudo!";
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano() + $this->danoEscudo;
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " + Escudo (+{$this->danoEscudo} daño, +{$this->defensaEscudo} defensa)";
    }
    
    public function obtenerDefensa() {
        return $this->defensaEscudo;
    }
}

class ArcoDecorator extends ArmaDecorator {
    private $danoArco = 12;
    
    public function atacar() {
        return $this->personaje->atacar() . " + ¡Disparo certero con arco!";
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano() + $this->danoArco;
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " + Arco (+{$this->danoArco} daño a distancia)";
    }
}

class HachaDecorator extends ArmaDecorator {
    private $danoHacha = 20;
    
    public function atacar() {
        return $this->personaje->atacar() . " + ¡Hachazo devastador!";
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano() + $this->danoHacha;
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " + Hacha (+{$this->danoHacha} daño crítico)";
    }
}

class MagiaDecorator extends ArmaDecorator {
    private $danoMagia = 18;
    
    public function atacar() {
        return $this->personaje->atacar() . " + ¡Hechizo de fuego ardiente!";
    }
    
    public function obtenerDano() {
        return $this->personaje->obtenerDano() + $this->danoMagia;
    }
    
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " + Magia (+{$this->danoMagia} daño mágico)";
    }
}

?>