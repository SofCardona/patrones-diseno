# Patrones de Diseño en PHP
## Ejercicios Completos y Organizados

Este proyecto contiene la implementación completa de 4 ejercicios de patrones de diseño en PHP, cada uno en su propia carpeta organizada.

## 🎯 Ejercicios Implementados

### Ejercicio 1: Factory Pattern (2 puntos)
**Objetivo:** Crear personajes con diferentes velocidades según el nivel del juego.

**Implementación:**
- ✅ Clase abstracta `Personaje` con `Esqueleto` y `Zombi`
- ✅ `PersonajeFactory` abstracto con factories concretos para nivel fácil y difícil
- ✅ Velocidades diferentes según el nivel (fácil vs difícil)
- ✅ Clase `NivelJuego` que gestiona la creación según dificultad

**Archivos:**
- `Personaje.php` - Clases base y específicas por nivel
- `PersonajeFactory.php` - Factory pattern implementation
- `main.php` - Demostración completa

### Ejercicio 2: Adapter Pattern (2 puntos)  
**Objetivo:** Sistema compatible con Windows 7, Excel, PowerPoint usando adaptadores.

**Implementación:**
- ✅ Interfaz `SistemaModerno` para Windows 10
- ✅ Sistemas legacy: `SistemaWindows7`, `SistemaExcel`, `SistemaPowerPoint`
- ✅ Adapters: `AdapterWindows7`, `AdapterExcel`, `AdapterPowerPoint`
- ✅ `SistemaWindows10` que acepta cualquier adapter
- ✅ Compatibilidad total entre versiones anteriores

**Archivos:**
- `SistemasLegacy.php` - Sistemas con interfaces diferentes
- `AdapterPattern.php` - Adapters y sistema moderno
- `main.php` - Demostración de compatibilidad

### Ejercicio 3: Decorator Pattern (2 puntos)
**Objetivo:** Añadir diferentes armas a personajes dinámicamente.

**Implementación:**
- ✅ Interfaz `PersonajeInterface` y clase `PersonajeBase`
- ✅ Decorator abstracto `ArmaDecorator`
- ✅ Decorators concretos: `EspadaDecorator`, `EscudoDecorator`, `ArcoDecorator`, `HachaDecorator`, `MagiaDecorator`
- ✅ Combinación múltiple de armas
- ✅ Cálculo dinámico de daño acumulativo

**Archivos:**
- `PersonajeBase.php` - Interface y clase base
- `ArmaDecorators.php` - Todos los decorators de armas
- `main.php` - Demostración con múltiples combinaciones

### Ejercicio 4: Strategy Pattern (2 puntos)
**Objetivo:** Sistema de mensajes con diferentes formatos de salida.

**Implementación:**
- ✅ Interfaz `EstrategiaSalida` 
- ✅ Estrategias concretas: `SalidaConsola`, `SalidaJSON`, `SalidaTXT`
- ✅ Contexto `SistemaMensajes` que usa las estrategias
- ✅ Cambio dinámico de estrategias en tiempo de ejecución
- ✅ Clase `TiposMensajes` para diferentes tipos (error, info, éxito)

**Archivos:**
- `EstrategiasSalida.php` - Todas las estrategias de formato
- `SistemaMensajes.php` - Context y tipos de mensajes
- `main.php` - Demostración con cambios dinámicos

## 🚀 Cómo Ejecutar

### Opción 1: Ejecutar todos los ejercicios de una vez
```bash
php ejecutar_todos.php
```

### Opción 2: Ejecutar ejercicios individualmente
```bash
# Ejercicio 1 - Factory Pattern
php ejercicio1_factory/main.php

# Ejercicio 2 - Adapter Pattern  
php ejercicio2_adapter/main.php

# Ejercicio 3 - Decorator Pattern
php ejercicio3_decorator/main.php

# Ejercicio 4 - Strategy Pattern
php ejercicio4_strategy/main.php
```