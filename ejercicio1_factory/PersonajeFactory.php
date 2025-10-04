<?php

require_once 'Personaje.php';

abstract class PersonajeFactory {
    abstract public function crearEsqueleto($nombre);
    abstract public function crearZombi($nombre);
}

class PersonajeFactoryFacil extends PersonajeFactory {
    public function crearEsqueleto($nombre) {
        $esqueleto = new Esqueleto($nombre);
        return $esqueleto;
    }
    
    public function crearZombi($nombre) {
        $zombi = new Zombi($nombre);
        return $zombi;
    }
}

class EsqueletoFacil extends Esqueleto {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = 10;
    }
}

class ZombiFacil extends Zombi {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = 5;
    }
}

class PersonajeFactoryDificil extends PersonajeFactory {
    public function crearEsqueleto($nombre) {
        return new EsqueletoDificil($nombre);
    }
    
    public function crearZombi($nombre) {
        return new ZombiDificil($nombre);
    }
}

class EsqueletoDificil extends Esqueleto {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = 20;
    }
}

class ZombiDificil extends Zombi {
    public function __construct($nombre) {
        parent::__construct($nombre);
        $this->velocidad = 15;
    }
}

class NivelJuego {
    private $factory;
    
    public function __construct($dificultad) {
        if ($dificultad === 'facil') {
            $this->factory = new PersonajeFactoryFacil();
        } else {
            $this->factory = new PersonajeFactoryDificil();
        }
    }
    
    public function getFactory() {
        return $this->factory;
    }
}

?>