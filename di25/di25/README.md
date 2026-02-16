# DI25 - Aplicación MVC (Front Controller) - Entrega etapas

Este proyecto implementa una aplicación PHP con patrón Front Controller + MVC + DAO, estilos con Bootstrap 5 y mejoras de UX en JS, siguiendo las etapas del enunciado.

## Arquitectura
- Front controller: `CFrontal.php` resuelve `controlador` y `metodo`, unifica GET/POST y protege por sesión.
- MVC:
  - Controladores: `controladores/` (p.ej. `CUsuarios.php`).
  - Modelos: `modelos/` (`DAO.php`, `Modelo.php`, `MUsuarios.php`).
  - Vistas: `vistas/` (p.ej. `Usuarios/VUsuariosPrincipal.php`).
- UI: `index.php` carga Bootstrap y `index.js` con lógica SPA (carga de vistas por fetch) + toasts + overlay.

## Personalización (Logo y nombre)
- Logo: colocar un fichero `iconos/logo512.png` (512x512). Se muestra en el encabezado.
- Nombre en cabecera: editar `$appOwner` en `index.php`.

## Etapas del enunciado (marcadas como realizadas)

1) Personalizar la aplicación [TODOS]
- Logo 512x512 en `iconos/logo512.png` + nombre en encabezado (`index.php`).

2) Página de login [NO DUALES]
- Como alumno DUAL, se mantiene la página de clase. En `login.php` se valida en BD (explicado en clase).
- Si se requiere la versión estática (sin funcionalidad), puede entregarse `login.php` recortado.

3) Usuarios – Listado [TODOS]
- Vista Bootstrap: `vistas/Usuarios/VUsuariosPrincipal.php` con tabla, avatar inicial, badges de activo, estado vacío.

4) Usuarios – Nuevo/Edición [TODOS]
- Modal Bootstrap (mismo fichero de vista) con campos: nombre, apellidos, login, email, móvil, sexo, activo, contraseña.
- Sin recarga: envío por fetch en `index.js` (función `guardarUsuario`).

5) Validación cliente + servidor [TODOS]
- Cliente: `index.js` añade `validateUsuarioForm`, errores inline (`invalid-feedback`) y toasts.
- Servidor: `MUsuarios::existeLogin` comprueba duplicados; controladores devuelven JSON con `msj`.
- UI maneja el error de login duplicado destacando el campo `login`.

6) CRUD Usuarios [TODOS]
- Endpoints en `CUsuarios.php`: `crear`, `actualizar`, `borrar`, `obtener` (JSON) + `buscar` (HTML).
- Modelo `MUsuarios.php` con métodos `listar`, `buscarUsuarios`, `obtenerPorId`, `crear`, `actualizar`, `borrar`.

7) Productos [NO DUALES]
- No requerido para DUALES. (Se podría replicar la estructura de Usuarios en `CProductos`/`MProductos` si se solicita.)

## Cómo usar
1. Configura BD en `config/config.php` (host, usuario, pass, base). Importa el SQL del proyecto.
2. Accede a `index.php`. Desde el menú, entra en Mtto.Datos → Usuarios.
3. Usa el buscador, y el modal para crear/editar. Borrar desde la tabla. Verás toasts de resultado.

## Notas
- Contraseñas almacenadas según el volcado (MD5) para compatibilidad con la práctica; migración a `password_hash` recomendada fuera de alcance.
- Seguridad básica: prepared statements, sesión para proteger rutas de controlador.
- UI mejorada: toasts de Bootstrap, overlay de carga, responsive.
