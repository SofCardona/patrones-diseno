<?php

require_once 'ArmaDecorators.php';

echo "=== EJERCICIO 3: PATRÓN DECORATOR ===\n\n";

$guerrero = new PersonajeBase("Arthas el Guerrero", 15);
$mago = new PersonajeBase("Merlin el Sabio", 8);

echo "--- PERSONAJES BASE ---\n";
echo $guerrero->obtenerDescripcion() . "\n";
echo $guerrero->atacar() . " (Daño total: " . $guerrero->obtenerDano() . ")\n\n";

echo $mago->obtenerDescripcion() . "\n";
echo $mago->atacar() . " (Daño total: " . $mago->obtenerDano() . ")\n\n";

echo "--- AÑADIENDO ARMAS (DECORATORS) ---\n\n";

$guerreroConEspada = new EspadaDecorator($guerrero);
echo "1. " . $guerreroConEspada->obtenerDescripcion() . "\n";
echo "   " . $guerreroConEspada->atacar() . " (Daño total: " . $guerreroConEspada->obtenerDano() . ")\n\n";

$guerreroConEspadaYEscudo = new EscudoDecorator($guerreroConEspada);
echo "2. " . $guerreroConEspadaYEscudo->obtenerDescripcion() . "\n";
echo "   " . $guerreroConEspadaYEscudo->atacar() . " (Daño total: " . $guerreroConEspadaYEscudo->obtenerDano() . ")\n\n";

$magoConMagia = new MagiaDecorator($mago);
echo "3. " . $magoConMagia->obtenerDescripcion() . "\n";
echo "   " . $magoConMagia->atacar() . " (Daño total: " . $magoConMagia->obtenerDano() . ")\n\n";

$magoConMagiaYArco = new ArcoDecorator($magoConMagia);
echo "4. " . $magoConMagiaYArco->obtenerDescripcion() . "\n";
echo "   " . $magoConMagiaYArco->atacar() . " (Daño total: " . $magoConMagiaYArco->obtenerDano() . ")\n\n";

$personajeSuperEquipado = new HachaDecorator(
    new ArcoDecorator(
        new EscudoDecorator(
            new EspadaDecorator(
                new MagiaDecorator($guerrero)
            )
        )
    )
);

echo "5. PERSONAJE SÚPER EQUIPADO:\n";
echo "   " . $personajeSuperEquipado->obtenerDescripcion() . "\n";
echo "   " . $personajeSuperEquipado->atacar() . " (Daño total: " . $personajeSuperEquipado->obtenerDano() . ")\n\n";

echo "El patrón Decorator permite añadir armas dinámicamente sin modificar la clase base.\n";
echo "Se pueden combinar múltiples decorators para crear personajes únicos.\n";

?>