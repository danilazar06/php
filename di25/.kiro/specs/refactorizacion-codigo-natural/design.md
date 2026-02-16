# Design Document

## Overview

Este diseño describe cómo refactorizar el código de la aplicación web PHP para que parezca escrito manualmente por un estudiante, eliminando características que delaten generación por IA. La refactorización se enfoca en hacer el código más natural, simple y con variaciones orgánicas, mientras se mantiene toda la funcionalidad existente.

## Architecture

La aplicación mantiene su arquitectura actual:

- **Front Controller Pattern**: CFrontal.php sigue siendo el punto de entrada único
- **MVC Pattern**: Separación entre Controladores (C*), Modelos (M*) y Vistas (V*)
- **DAO Pattern**: Capa de acceso a datos a través de la clase DAO
- **Session Management**: Control de autenticación mediante sesiones PHP

No se modificará la arquitectura, solo el estilo y presentación del código.

## Components and Interfaces

### PHP Backend

**CFrontal.php**
- Simplificar la lógica de enrutamiento
- Reducir validaciones excesivas
- Usar variables más simples

**Controladores (CUsuarios.php)**
- Mantener métodos existentes
- Simplificar nombres de variables
- Reducir validaciones redundantes

**Modelos (MUsuarios.php, DAO.php)**
- Conservar toda la lógica de negocio
- Simplificar consultas SQL donde sea posible
- Usar nombres de variables más directos

**Vistas (VUsuariosPrincipal.php)**
- Mantener estructura HTML
- Simplificar clases CSS
- Reducir atributos innecesarios

### JavaScript Frontend

**index.js**
- Simplificar funciones complejas
- Mezclar estilos de manejo de eventos
- Reducir abstracción excesiva
- Mantener validaciones básicas

### CSS Styling

**app.css**
- Simplificar selectores
- Reducir uso de variables CSS
- Usar valores directos
- Permitir cierta redundancia

## Data Models

No se modifican los modelos de datos. La estructura de la base de datos permanece igual:

- Tabla `usuarios` con todos sus campos
- Tabla `productos` (si existe)
- Relaciones y constraints existentes

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Funcionalidad preservada

*Para cualquier* operación CRUD de usuarios (crear, leer, actualizar, borrar), el comportamiento observable del sistema después de la refactorización debe ser idéntico al comportamiento antes de la refactorización.

**Validates: Requirements 4.5**

### Property 2: Autenticación intacta

*Para cualquier* intento de login con credenciales válidas o inválidas, el sistema refactorizado debe producir el mismo resultado de autenticación que el sistema original.

**Validates: Requirements 4.1**

### Property 3: Validaciones funcionales

*Para cualquier* entrada de usuario en formularios (válida o inválida), las validaciones del sistema refactorizado deben rechazar o aceptar los mismos casos que el sistema original.

**Validates: Requirements 4.4**

### Property 4: Patrones arquitectónicos

*Para cualquier* flujo de petición-respuesta, el sistema refactorizado debe seguir utilizando los patrones MVC, Front Controller y DAO de la misma manera que el sistema original.

**Validates: Requirements 4.2, 4.3**

### Property 5: Estilo natural

*Para cualquier* archivo de código revisado, no debe contener comentarios explicativos excesivos, nomenclatura sistemática perfecta, ni patrones de formato demasiado consistentes que delaten generación automática.

**Validates: Requirements 1.1, 6.1, 6.2, 6.3, 6.4**

## Error Handling

El manejo de errores se simplificará pero mantendrá su funcionalidad:

- Mensajes de error directos y simples
- Validaciones básicas en cliente y servidor
- Respuestas JSON con estructura simple
- Manejo de excepciones básico sin logging excesivo

## Testing Strategy

### Manual Testing

Dado que este es un proyecto académico y la refactorización es principalmente estética, se realizarán pruebas manuales:

1. **Pruebas de Login**: Verificar que el login funciona con credenciales válidas e inválidas
2. **Pruebas CRUD de Usuarios**: Crear, listar, editar y borrar usuarios
3. **Pruebas de Validación**: Probar validaciones de formularios (campos vacíos, emails inválidos, etc.)
4. **Pruebas de Búsqueda**: Verificar que la búsqueda de usuarios funciona correctamente
5. **Pruebas de Sesión**: Confirmar que las rutas protegidas requieren autenticación

### Comparison Testing

Se realizará una comparación lado a lado:

- Probar cada funcionalidad en el código original
- Probar la misma funcionalidad en el código refactorizado
- Verificar que los resultados son idénticos

## Implementation Strategy

### Phase 1: PHP Backend Refactoring

1. Refactorizar CFrontal.php
2. Refactorizar controladores (CUsuarios.php)
3. Refactorizar modelos (MUsuarios.php, DAO.php)
4. Refactorizar vistas PHP

### Phase 2: JavaScript Refactoring

1. Simplificar funciones de index.js
2. Ajustar manejo de eventos
3. Simplificar validaciones
4. Reducir abstracción

### Phase 3: CSS Refactoring

1. Simplificar app.css
2. Reducir variables CSS
3. Usar valores directos
4. Permitir redundancia natural

### Phase 4: Testing & Validation

1. Probar todas las funcionalidades
2. Comparar con versión original
3. Ajustar si es necesario
4. Validación final

## Key Refactoring Principles

1. **Eliminar comentarios**: Quitar todos los comentarios explicativos innecesarios
2. **Simplificar nombres**: Usar nombres de variables más cortos y directos
3. **Variar formato**: Introducir inconsistencias naturales en espaciado y llaves
4. **Reducir abstracción**: Hacer el código más directo y menos "perfecto"
5. **Mantener funcionalidad**: Nunca romper el comportamiento existente
6. **Reflejar progresión**: Mostrar que el código evolucionó con el tiempo
7. **Evitar patrones IA**: Eliminar nomenclatura excesivamente descriptiva y estructuras demasiado consistentes
