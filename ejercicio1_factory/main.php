<?php

require_once 'PersonajeFactory.php';

echo "=== EJERCICIO 1: PATRÓN FACTORY ===\n\n";

// Crear juego en nivel fácil
echo "--- NIVEL FÁCIL ---\n";
$nivelFacil = new NivelJuego('facil');
$factoryFacil = $nivelFacil->getFactory();

$esqueletoFacil = $factoryFacil->crearEsqueleto("Huesitos");
$zombiFacil = $factoryFacil->crearZombi("Cerebrito");

echo $esqueletoFacil->mostrarInfo() . "\n";
echo $zombiFacil->mostrarInfo() . "\n\n";

// Crear juego en nivel difícil
echo "--- NIVEL DIFÍCIL ---\n";
$nivelDificil = new NivelJuego('dificil');
$factoryDificil = $nivelDificil->getFactory();

$esqueletoDificil = $factoryDificil->crearEsqueleto("HuesitosRapido");
$zombiDificil = $factoryDificil->crearZombi("CerebritoVeloz");

echo $esqueletoDificil->mostrarInfo() . "\n";
echo $zombiDificil->mostrarInfo() . "\n\n";

echo "La creación de personajes depende del nivel del juego.\n";
echo "Los personajes del nivel difícil tienen mayor velocidad.\n";

?>