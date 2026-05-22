# SISTEMA DE ESCRUTINIO ELECTORAL DIGITAL
## Documentación Técnica del Proyecto — ASOCOLVAS

---

> **Módulo:** Desarrollo de Aplicaciones Web  
> **Ciclo Formativo:** Grado Superior — DAW  
> **Tecnologías principales:** Laravel 11 · Livewire 3 · Tailwind CSS · PHP 8.2 · SQLite  
> **Última actualización:** Mayo 2026  

---

## ÍNDICE

1. [Introducción y Contextualización](#1-introducción-y-contextualización)
2. [Análisis de Requisitos](#2-análisis-de-requisitos)
3. [Tecnologías y Herramientas Utilizadas](#3-tecnologías-y-herramientas-utilizadas)
4. [Arquitectura del Sistema](#4-arquitectura-del-sistema)
5. [Diseño de la Base de Datos](#5-diseño-de-la-base-de-datos)
6. [Estructura de Ficheros del Proyecto](#6-estructura-de-ficheros-del-proyecto)
7. [Descripción de los Componentes Principales](#7-descripción-de-los-componentes-principales)
8. [Seguridad y Control de Acceso](#8-seguridad-y-control-de-acceso)
9. [Manual de Instalación y Puesta en Marcha](#9-manual-de-instalación-y-puesta-en-marcha)
10. [Manual de Usuario](#10-manual-de-usuario)
11. [Pruebas Realizadas](#11-pruebas-realizadas)
12. [Conclusiones y Trabajo Futuro](#12-conclusiones-y-trabajo-futuro)
13. [Glosario de Términos](#13-glosario-de-términos)

---

## 1. Introducción y Contextualización

### 1.1 Descripción del proyecto

El presente proyecto consiste en el desarrollo de una aplicación web para la gestión y escrutinio de resultados electorales de la organización **ASOCOLVAS**. La aplicación permite a los testigos electorales (denominados en el sistema como *delegados* o *testigos*) registrar los votos de su mesa asignada de forma digital, mientras que el administrador puede consultar en tiempo real los totales consolidados de todas las mesas.

La necesidad de digitalizar este proceso surge de la problemática habitual en los procesos electorales presenciales: errores en el recuento manual, dificultad para consolidar los datos de múltiples mesas y falta de trazabilidad en los cambios. Con esta aplicación hemos intentado resolver todos esos problemas ofreciendo una solución sencilla, segura y accesible desde cualquier dispositivo con navegador.

### 1.2 Objetivos del proyecto

Los objetivos que nos planteamos al inicio del desarrollo fueron los siguientes:

**Objetivo general:**
Desarrollar una aplicación web que facilite el escrutinio electoral digital de ASOCOLVAS, garantizando la seguridad, integridad y trazabilidad de los datos.

**Objetivos específicos:**
- Implementar un sistema de autenticación diferenciado para administradores y delegados.
- Permitir a cada delegado gestionar una o varias mesas electorales de forma independiente.
- Ofrecer al administrador una vista consolidada y en tiempo real de los resultados.
- Garantizar la integridad de los datos mediante validaciones a nivel de base de datos, servidor y cliente.
- Registrar un log inmutable de todas las modificaciones realizadas sobre los datos de votos.
- Proporcionar una interfaz de usuario intuitiva y adaptada a dispositivos móviles (*responsive*).

### 1.3 Alcance del sistema

El sistema gestiona el proceso electoral desde que el administrador crea las cuentas de los testigos hasta que se cierra el escrutinio con el envío definitivo de todas las actas. No incluye funcionalidades de voto electrónico ni gestión de censos; se limita al recuento y envío de resultados.

### 1.4 Contexto tecnológico

La aplicación se ha desarrollado con el framework **Laravel 11** para el backend, **Livewire 3** para la gestión reactiva de la interfaz sin necesidad de una API REST separada, y **Tailwind CSS** para el diseño mediante clases de utilidad. La base de datos utilizada en desarrollo es **SQLite**, aunque la arquitectura es compatible con MySQL o PostgreSQL para un entorno de producción.

---

## 2. Análisis de Requisitos

### 2.1 Identificación de actores

El sistema contempla dos tipos de usuario con roles y permisos claramente diferenciados:

| Actor | Descripción | Método de acceso |
|---|---|---|
| **Administrador** | Gestiona cuentas, supervisa resultados globales | Email + contraseña |
| **Delegado (testigo)** | Registra votos de su mesa asignada | Cédula colombiana + contraseña |

### 2.2 Requisitos funcionales

**RF-01 — Autenticación diferenciada por rol:**  
El sistema debe distinguir entre administrador y delegado en el momento del login, aplicando los flujos de acceso correspondientes a cada uno.

**RF-02 — Verificación de identidad por OTP:**  
Los delegados nuevos deben verificar su número de teléfono mediante un código OTP de seis dígitos antes de poder acceder al panel de conteo.

**RF-03 — Gestión de delegados por el administrador:**  
El administrador puede crear, editar, activar/desactivar y eliminar cuentas de delegados. Cada delegado puede tener asignada una o más mesas electorales.

**RF-04 — Validación de mesas únicas:**  
El sistema debe impedir que dos delegados compartan el mismo número de mesa. La validación opera tanto en tiempo real (advertencia visual al escribir) como en el momento de guardar (error de servidor).

**RF-05 — Registro de votos por candidato:**  
Cada delegado puede incrementar o decrementar los votos de cada candidato desde la interfaz, con botones de incremento y un campo de entrada directa.

**RF-06 — Soporte de múltiples mesas por delegado:**  
Un delegado puede tener varias mesas asignadas. La interfaz presenta una pestaña coloreada por cada mesa, y los datos de cada una se guardan de forma independiente.

**RF-07 — Persistencia en memoria al cambiar de mesa:**  
Al navegar entre mesas, los cambios no guardados se mantienen en memoria hasta que el delegado los guarda explícitamente o abandona la sesión.

**RF-08 — Envío de acta:**  
El delegado puede enviar todas las mesas de una vez pulsando un único botón. El envío marca los registros como definitivos e incluye marca de tiempo e IP del envío.

**RF-09 — Corrección post-envío:**  
Un delegado puede corregir un acta ya enviada. Cada corrección queda registrada en el log de auditoría con el valor anterior, el nuevo valor y la IP desde la que se realizó.

**RF-10 — Panel de administración en tiempo real:**  
El administrador visualiza los totales de cada candidato sumando todas las mesas, con filtros por ciudad y desglose por mesa individual.

**RF-11 — Log de auditoría inmutable:**  
Todos los cambios sobre los datos de votos (guardar borrador, envío de acta, corrección) quedan registrados en una tabla dedicada. Estos registros nunca pueden ser modificados ni eliminados.

### 2.3 Requisitos no funcionales

**RNF-01 — Seguridad:**  
El sistema debe proteger todas las rutas sensibles con middleware de autenticación y gates de autorización. Las contraseñas se almacenan con hash bcrypt. Se validan y sanean todos los datos de entrada.

**RNF-02 — Rendimiento:**  
La interfaz del delegado debe responder de forma fluida. El uso de Livewire permite actualizaciones parciales de la página sin recargas completas.

**RNF-03 — Usabilidad:**  
La interfaz debe ser accesible desde móviles y tablets, ya que los testigos pueden trabajar desde sus propios dispositivos en la mesa electoral.

**RNF-04 — Integridad de datos:**  
Las restricciones de unicidad en la base de datos garantizan que no puedan existir registros duplicados, incluso si la lógica de aplicación fallase.

**RNF-05 — Trazabilidad:**  
Cada acción importante (envío de acta, corrección) queda registrada con usuario, fecha, IP y motivo, permitiendo auditorías posteriores.

---

## 3. Tecnologías y Herramientas Utilizadas

### 3.1 Backend — Laravel 11

Laravel es un framework PHP de código abierto que sigue el patrón arquitectónico **MVC** (Modelo-Vista-Controlador). Elegimos Laravel 11 porque es la versión más reciente en el momento del desarrollo, incluye mejoras en el rendimiento respecto a versiones anteriores y tiene una comunidad de soporte muy activa.

Características de Laravel 11 que hemos utilizado:
- **Eloquent ORM**: Para el mapeo objeto-relacional, permitiéndonos trabajar con la base de datos usando objetos PHP en lugar de SQL directo.
- **Migrations y Seeders**: Para versionar la estructura de la base de datos y poblarla con datos iniciales.
- **Policies y Gates**: Para el control de acceso a nivel de objetos y acciones globales.
- **Middleware**: Para proteger rutas y aplicar lógica transversal (autenticación, autorización).
- **Validation**: Para validar los datos de entrada del usuario tanto en controladores como en componentes Livewire.
- **Artisan CLI**: La herramienta de línea de comandos de Laravel que hemos usado para crear migraciones, seeders y ejecutar el servidor de desarrollo.

### 3.2 Frontend Reactivo — Livewire 3

Livewire es una librería de Laravel que permite crear interfaces de usuario dinámicas sin necesidad de escribir JavaScript de forma explícita. Funciona mediante la comunicación transparente entre componentes PHP en el servidor y el DOM del navegador.

Hemos decidido usar Livewire en lugar de un framework JavaScript independiente (como Vue.js o React) porque se integra de forma nativa con Laravel, comparte el mismo sistema de validación, y reduce significativamente la complejidad del proyecto al no requerir una API REST separada.

Livewire 3 presenta mejoras importantes respecto a la versión 2, como la nueva sintaxis `wire:`, mejor rendimiento de red y soporte para componentes anidados.

### 3.3 Estilos — Tailwind CSS (Play CDN)

Tailwind CSS es un framework de CSS de tipo *utility-first*, es decir, en lugar de clases de componentes predefinidas (como en Bootstrap), proporciona clases de utilidad de bajo nivel que se combinan directamente en el HTML. Esto nos ha dado mayor flexibilidad de diseño sin necesidad de escribir CSS personalizado.

Para este proyecto se utiliza el **Play CDN** de Tailwind, que escanea el HTML renderizado dinámicamente para detectar las clases usadas. Los colores corporativos de ASOCOLVAS están definidos como colores personalizados en la configuración de Tailwind.

Colores corporativos utilizados:
- `aso-blue`: `#003087` — Azul institucional
- `aso-yellow`: `#FCD116` — Amarillo corporativo
- `aso-red`: `#CE1126` — Rojo corporativo

### 3.4 Base de Datos — SQLite

Para el entorno de desarrollo se utiliza SQLite, que es una base de datos relacional que almacena toda la información en un único fichero en disco. Es muy práctica para desarrollo porque no requiere instalar un servidor de base de datos separado.

En un entorno de producción real se recomienda migrar a **MySQL 8** o **PostgreSQL 15**, simplemente cambiando la variable `DB_CONNECTION` en el fichero `.env` de Laravel.

### 3.5 Herramientas de desarrollo

| Herramienta | Versión | Uso |
|---|---|---|
| PHP | 8.2+ | Lenguaje base del servidor |
| Composer | 2.x | Gestor de dependencias PHP |
| Node.js + npm | LTS | Compilación de assets (Vite) |
| Visual Studio Code | Última | Editor de código |
| Git | 2.x | Control de versiones |
| SQLite Browser | 3.x | Inspección visual de la BD |

---

## 4. Arquitectura del Sistema

### 4.1 Visión general

La aplicación sigue la arquitectura **MVC** de Laravel, extendida con el patrón de **componentes Livewire** para las interfaces reactivas. El flujo de una petición típica es:

```
NAVEGADOR
    │
    │ HTTP Request (GET/POST)
    ▼
routes/web.php  ←──── Define qué controlador o componente atiende cada URL
    │
    ├─── Ruta Livewire ──────► Livewire Component (app/Livewire/)
    │                               │
    │                               ├── Gestiona estado ($properties)
    │                               ├── Ejecuta acciones (public methods)
    │                               └── Renderiza vista (resources/views/livewire/)
    │
    └─── Ruta Controller ────► Controller (app/Http/Controllers/)
                                    │
                                    ├── Valida la Request
                                    ├── Usa Models (Eloquent)
                                    └── Devuelve View / Redirect
                                            │
                                    resources/views/admin/
    │
    ▼
MODELS (app/Models/)
    │
    └── Eloquent ORM ──────► BASE DE DATOS (SQLite / MySQL)
```

### 4.2 Capa de rutas

Toda la lógica de enrutamiento se concentra en `routes/web.php`. Las rutas están organizadas en grupos protegidos por middleware:

```
/ ────────────────────────────────────── Página de bienvenida
/login ────────────────────────────────── Login (Livewire - guest only)

[ Rutas protegidas con auth middleware ]
/logout ─────────────────── POST, AuthController@logout
/verify-otp ─────────────── Livewire, verificación OTP
/dashboard ──────────────── Livewire Delegado/Dashboard
/admin/dashboard ────────── Livewire Admin/Dashboard

[ Rutas admin (admin.users.*) ]
/admin/usuarios ──────────────────────── Listado de delegados
/admin/usuarios/crear ────────────────── Formulario de creación
/admin/usuarios/check-mesa ───────────── AJAX: verificar mesa disponible
/admin/usuarios (POST) ───────────────── Crear delegado
/admin/usuarios/{user}/editar ────────── Formulario de edición
/admin/usuarios/{user} (PUT) ─────────── Actualizar delegado
/admin/usuarios/{user}/toggle (PATCH) ── Activar/desactivar
/admin/usuarios/{user} (DELETE) ─────── Eliminar delegado
```

### 4.3 Componentes Livewire

Los componentes Livewire son clases PHP que mantienen un estado en el servidor y se comunican con la vista mediante propiedades públicas. Hemos usado el patrón de **componente de página completa**, donde cada componente Livewire actúa como un controlador que renderiza su propia vista.

```
app/Livewire/
├── Auth/
│   ├── Login.php        ← Login en 3 pasos: selección de rol → credenciales
│   └── VerifyOtp.php    ← Validación del código OTP
├── Admin/
│   └── Dashboard.php    ← Vista consolidada de todas las mesas
└── Delegado/
    └── Dashboard.php    ← Conteo de votos por mesa (con caché en memoria)
```

### 4.4 Patrón de caché en memoria para mesas múltiples

Uno de los aspectos más importantes del diseño del componente `Delegado/Dashboard` es el manejo de la navegación entre mesas sin perder datos no guardados.

El problema: cuando un delegado tiene varias mesas y cambia de una pestaña a otra, si no se guardan los datos antes de cambiar, se perderían los votos que había introducido.

La solución que hemos implementado es un array `$mesaCache` en el componente Livewire que actúa como caché en memoria del servidor. Cada vez que el delegado cambia de mesa, los datos de la mesa activa se guardan en `$mesaCache` antes de cargar los de la nueva mesa:

```php
public function seleccionarMesa(string $mesa): void
{
    // 1. Guardar estado actual en caché
    $this->guardarEnCache($this->mesaActiva);

    // 2. Cambiar a la nueva mesa
    $this->mesaActiva = $mesa;

    // 3. Cargar desde caché si ya fue visitada, o desde BD si es nueva
    if (isset($this->mesaCache[$mesa])) {
        $this->cargarDesdeCache($mesa);
    } else {
        $this->cargarDatosMesa();
    }
}
```

---

## 5. Diseño de la Base de Datos

### 5.1 Diagrama Entidad-Relación (ERD)

El siguiente diagrama muestra las entidades principales del sistema y sus relaciones:

```
╔══════════════════════════════════════════════════════╗
║                      users                          ║
╠══════════════════════════════════════════════════════╣
║ PK  id               BIGINT AUTO_INCREMENT           ║
║     cedula           VARCHAR(12) UNIQUE NULL         ║
║     name             VARCHAR                         ║
║     apellidos        VARCHAR NULL                    ║
║     username         VARCHAR(50) UNIQUE NULL         ║
║     email            VARCHAR UNIQUE NULL             ║
║     telefono         VARCHAR(15) NULL                ║
║     ciudad           VARCHAR(100) NULL               ║
║     fecha_nacimiento DATE NULL                       ║
║     role             ENUM('admin','delegado')        ║
║     numero_mesa      JSON NULL  → ["1","2","3"]      ║
║     password         VARCHAR (bcrypt)                ║
║     otp_code         VARCHAR(6) NULL                 ║
║     otp_expires_at   TIMESTAMP NULL                  ║
║     telefono_verificado  BOOLEAN DEFAULT false       ║
║     activo           BOOLEAN DEFAULT false           ║
║     created_at / updated_at                          ║
╚═══════════╤═══════════════════════════╤══════════════╝
            │ 1                         │ 1
            │                           │
            │ N                         │ N
            ▼                           ▼
╔═══════════════════════════╗  ╔════════════════════════════════════════╗
║     mesa_summaries        ║  ║          table_results                 ║
╠═══════════════════════════╣  ╠════════════════════════════════════════╣
║ PK  id                    ║  ║ PK  id                                 ║
║ FK  user_id → users       ║  ║ FK  user_id     → users               ║
║     mesa_numero VARCHAR   ║  ║ FK  candidate_id → candidates         ║
║     nombre_responsable    ║  ║     votos        UINT DEFAULT 0       ║
║     ubicacion_mesa        ║  ║     mesa_numero  VARCHAR(20) NOT NULL ║
║     votos_blanco  UINT    ║  ║     enviado      BOOLEAN DEFAULT false║
║     votos_nulos   UINT    ║  ║     enviado_at   TIMESTAMP NULL       ║
║     votos_totales UINT    ║  ║     ip_envio     VARCHAR NULL         ║
║     notas         TEXT    ║  ║ UNIQUE(user_id, candidate_id,         ║
║ UNIQUE(user_id,           ║  ║        mesa_numero)                   ║
║        mesa_numero)       ║  ╚═════════════════╤══════════════════════╝
╚═══════════════════════════╝                    │ N
                                                  │
                                                  │ 1
                                     ╔════════════▼═══════════════╗
                                     ║        candidates          ║
                                     ╠════════════════════════════╣
                                     ║ PK  id                     ║
                                     ║     nombre                 ║
                                     ║     partido                ║
                                     ║     numero_lista NULL      ║
                                     ║     foto_path NULL         ║
                                     ║     color_partido VARCHAR  ║
                                     ║     activo BOOLEAN         ║
                                     ║     orden INT              ║
                                     ╚════════════════════════════╝

╔═══════════════════════════════════════════════════════════════════════╗
║                       vote_audit_logs                                ║
╠═══════════════════════════════════════════════════════════════════════╣
║ PK  id                                                               ║
║ FK  user_id         → users    (el delegado dueño de los votos)      ║
║ FK  modified_by     → users    (quien ejecutó la acción)             ║
║ FK  table_result_id → table_results  NULL (SET NULL si se borra)     ║
║ FK  candidate_id    → candidates     NULL (SET NULL si se borra)     ║
║     campo_modificado  VARCHAR(50)                                    ║
║     valor_anterior    UINT DEFAULT 0                                 ║
║     valor_nuevo       UINT DEFAULT 0                                 ║
║     accion            ENUM('guardar_borrador',                       ║
║                             'enviar_acta',                           ║
║                             'correccion_post_envio')                 ║
║     numero_mesa       VARCHAR NULL (desnormalizado)                  ║
║     ip_address        VARCHAR(45) NULL                               ║
║     user_agent        TEXT NULL                                      ║
║     motivo            TEXT NULL                                      ║
║     created_at        TIMESTAMP  ← SOLO INSERT. Registro inmutable.  ║
╚═══════════════════════════════════════════════════════════════════════╝
```

**Tablas auxiliares de Laravel** (no de negocio):

```
sessions            → Gestión de sesiones del servidor
password_reset_tokens → Recuperación de contraseñas
cache / cache_locks → Caché de aplicación
jobs / job_batches  → Cola de trabajos asíncronos
failed_jobs         → Trabajos fallidos para reintentar
```

### 5.2 Descripción detallada de las tablas

#### Tabla `users`

Esta tabla almacena tanto al administrador como a todos los delegados. El campo `role` distingue entre ambos tipos. La decisión de unificarlos en una sola tabla (en lugar de tablas separadas) simplifica las relaciones y las consultas de autenticación.

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | BIGINT | PK, AUTO | Identificador único |
| `cedula` | VARCHAR(12) | UNIQUE, NULL | Cédula colombiana (5-12 dígitos). NULL para el admin |
| `name` | VARCHAR | NOT NULL | Nombre(s) del usuario |
| `apellidos` | VARCHAR | NULL | Apellidos (separado del nombre para búsquedas) |
| `username` | VARCHAR(50) | UNIQUE, NULL | Identificador de acceso asignado por el admin |
| `email` | VARCHAR | UNIQUE, NULL | Correo electrónico (solo para el admin) |
| `telefono` | VARCHAR(15) | NULL | Teléfono con indicativo. Ej: `+573001234567` |
| `ciudad` | VARCHAR(100) | NULL | Zona del delegado: `madrid` o `bilbao` |
| `fecha_nacimiento` | DATE | NULL | Fecha de nacimiento (opcional) |
| `role` | ENUM | NOT NULL | `admin` o `delegado` |
| `numero_mesa` | JSON | NULL | Array de mesas asignadas: `["1","2","3"]` |
| `password` | VARCHAR | NOT NULL | Hash bcrypt de la contraseña |
| `otp_code` | VARCHAR(6) | NULL | Código OTP de 6 dígitos para verificación |
| `otp_expires_at` | TIMESTAMP | NULL | Fecha/hora de expiración del OTP (10 min) |
| `telefono_verificado` | BOOLEAN | DEFAULT false | ¿Ha completado la verificación OTP? |
| `activo` | BOOLEAN | DEFAULT false | Cuenta habilitada para operar |

#### Tabla `candidates`

Contiene los candidatos que aparecen en el tarjetón electoral. No tiene relación directa con los delegados: los delegados votan *por* los candidatos a través de `table_results`.

| Campo | Tipo | Descripción |
|---|---|---|
| `nombre` | VARCHAR | Nombre completo del candidato |
| `partido` | VARCHAR | Nombre del partido o coalición |
| `numero_lista` | VARCHAR | Número en el tarjetón electoral |
| `foto_path` | VARCHAR | Ruta en `storage/app/public/` |
| `color_partido` | VARCHAR(7) | Color HEX para identificar el partido en la UI |
| `activo` | BOOLEAN | Permite ocultar candidatos sin borrarlos |
| `orden` | INT | Orden de aparición en pantalla |

#### Tabla `table_results`

Es la tabla central del sistema. Almacena cuántos votos ha registrado cada delegado para cada candidato en cada mesa. La restricción `UNIQUE(user_id, candidate_id, mesa_numero)` garantiza que no puede haber duplicados.

| Campo | Tipo | Descripción |
|---|---|---|
| `user_id` | FK → users | Delegado propietario de los votos |
| `candidate_id` | FK → candidates | Candidato votado |
| `votos` | UINT | Número de votos (nunca negativo) |
| `mesa_numero` | VARCHAR(20) | Número de mesa (clave de unicidad junto a user+candidate) |
| `enviado` | BOOLEAN | `true` = acta cerrada y definitiva |
| `enviado_at` | TIMESTAMP | Momento exacto del cierre del acta |
| `ip_envio` | VARCHAR | IP desde donde se envió el acta |

#### Tabla `mesa_summaries`

Complementa a `table_results` con los datos globales de cada mesa: votos en blanco, votos nulos y total de votos según el acta física. El total del acta física puede usarse para detectar descuadres respecto a la suma de votos nominales.

| Campo | Tipo | Descripción |
|---|---|---|
| `user_id` | FK → users | Delegado propietario |
| `mesa_numero` | VARCHAR(20) | Número de la mesa |
| `nombre_responsable` | VARCHAR | Nombre del jurado o persona física en la mesa |
| `ubicacion_mesa` | VARCHAR | Nombre del colegio/puesto electoral |
| `votos_blanco` | UINT | Votos en blanco contabilizados |
| `votos_nulos` | UINT | Votos nulos contabilizados |
| `votos_totales` | UINT | Total de votos según el acta física |
| `notas` | TEXT | Observaciones o incidencias del testigo |

#### Tabla `vote_audit_logs`

Registro inmutable de todos los cambios sobre los datos de votos. Solo se hacen operaciones `INSERT`; nunca `UPDATE` ni `DELETE`. Esto garantiza que el historial de cambios no pueda ser manipulado.

Los tres tipos de acción registrados son:
- `guardar_borrador`: El delegado guardó sin enviar.
- `enviar_acta`: Cierre definitivo del acta.
- `correccion_post_envio`: Modificación posterior al envío.

### 5.3 Decisiones de diseño de la base de datos

**¿Por qué `numero_mesa` como JSON en `users`?**  
Cada delegado puede tener asignadas múltiples mesas. En lugar de crear una tabla pivote `mesa_user`, hemos optado por almacenar el array de mesas en un campo JSON. Esta decisión reduce la complejidad para el nivel actual del proyecto. Si en el futuro el sistema creciera y necesitara consultas complejas sobre mesas, se recomienda normalizar a una tabla separada.

**¿Por qué `mesa_numero` desnormalizado en `table_results` y `vote_audit_logs`?**  
Copiar el número de mesa en la fila de votos permite hacer consultas rápidas de "votos de la mesa 5" sin necesitar un JOIN adicional con la tabla `users`. Es una técnica de desnormalización controlada que mejora el rendimiento a costa de un pequeño riesgo de inconsistencia (gestionado desde la lógica de aplicación).

**¿Por qué `vote_audit_logs` no tiene `updated_at`?**  
Los registros de auditoría son inmutables por diseño. No tiene sentido actualizar un log de cambios. Al eliminar el campo `updated_at` hacemos explícita esta intención en el esquema de la base de datos.

---

## 6. Estructura de Ficheros del Proyecto

```
laravel/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php          ← Solo gestiona el logout
│   │       └── Admin/
│   │           └── UserController.php      ← CRUD completo de delegados
│   │
│   ├── Livewire/
│   │   ├── Auth/
│   │   │   ├── Login.php                   ← Login multirrol
│   │   │   └── VerifyOtp.php               ← Verificación código OTP
│   │   ├── Admin/
│   │   │   └── Dashboard.php               ← Panel consolidado admin
│   │   └── Delegado/
│   │       └── Dashboard.php               ← Panel de conteo de mesa
│   │
│   ├── Models/
│   │   ├── User.php                        ← Modelo principal + helpers
│   │   ├── Candidate.php                   ← Candidatos electorales
│   │   ├── TableResult.php                 ← Votos por candidato+mesa
│   │   ├── MesaSummary.php                 ← Resumen de mesa (blanco/nulos)
│   │   └── VoteAuditLog.php                ← Log de auditoría inmutable
│   │
│   ├── Policies/
│   │   └── TableResultPolicy.php           ← Control de acceso a votos
│   │
│   ├── Providers/
│   │   └── AppServiceProvider.php          ← Registro de Gates y Policy
│   │
│   └── Rules/
│       └── CedulaColombiana.php            ← Validación de cédula
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_candidates_table.php
│   │   ├── 2024_01_01_000003_create_table_results_table.php
│   │   ├── 2024_01_01_000004_create_mesa_summaries_table.php
│   │   ├── 2024_01_01_000005_add_missing_fields_to_users_table.php
│   │   ├── 2024_01_01_000006_add_responsable_to_mesa_summaries_table.php
│   │   ├── 2024_01_01_000007_create_vote_audit_logs_table.php
│   │   ├── 2024_01_01_000008_add_notas_to_mesa_summaries_table.php
│   │   ├── 2024_01_01_000009_add_mesa_numero_to_table_results.php
│   │   └── 2024_01_01_000010_add_mesa_numero_to_mesa_summaries.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php              ← Orquestador principal
│       ├── AdminUserSeeder.php             ← Crea la cuenta de administrador
│       └── CandidateSeeder.php             ← Carga los candidatos
│
├── resources/
│   └── views/
│       ├── livewire/
│       │   ├── auth/
│       │   │   ├── login.blade.php
│       │   │   └── verify-otp.blade.php
│       │   ├── admin/
│       │   │   └── dashboard.blade.php
│       │   └── delegado/
│       │       └── dashboard.blade.php
│       ├── admin/
│       │   └── users/
│       │       ├── index.blade.php         ← Listado de delegados
│       │       ├── create.blade.php        ← Formulario creación
│       │       └── edit.blade.php          ← Formulario edición
│       └── components/
│           └── layouts/
│               ├── admin.blade.php         ← Layout del panel admin
│               └── app.blade.php           ← Layout del delegado
│
└── routes/
    └── web.php                             ← Definición de todas las rutas
```

---

## 7. Descripción de los Componentes Principales

### 7.1 Componente `Delegado/Dashboard.php`

Este es el componente más complejo del sistema. Gestiona toda la lógica del panel de conteo de votos para un delegado.

**Propiedades principales:**

| Propiedad | Tipo | Descripción |
|---|---|---|
| `$votos` | array | Mapa `[candidateId => count]` de la mesa activa |
| `$votoBlanco` | int | Votos en blanco de la mesa activa |
| `$votosNulos` | int | Votos nulos de la mesa activa |
| `$votosTotales` | int | Total de votos según el acta física |
| `$notas` | string | Observaciones del delegado |
| `$enviado` | bool | Si el acta de la mesa activa está enviada |
| `$mesaActiva` | string | Número de la mesa actualmente visible |
| `$mesaCache` | array | Caché en memoria: `[mesaNumero => [votos, blanco, nulos...]]` |

**Métodos principales:**

```php
mount()              // Inicializa el componente, carga primera mesa
seleccionarMesa()    // Guarda en caché + cambia de mesa activa
guardarEnCache()     // Serializa estado actual → $mesaCache[$mesa]
cargarDesdeCache()   // Restaura estado desde $mesaCache[$mesa]
cargarDatosMesa()    // Lee desde BD y rellena el estado
guardar()            // INSERT/UPDATE en table_results + mesa_summaries
enviarTodo()         // Envía TODAS las mesas del delegado a la vez
```

**Flujo de `enviarTodo()`:**
1. Guarda la mesa activa en caché.
2. Itera sobre todas las mesas del delegado.
3. Para cada mesa: usa los datos del caché si fue visitada, o carga desde BD si no.
4. Guarda los datos en `table_results` y `mesa_summaries` con `enviado = true`.
5. Registra la acción en `vote_audit_logs`.
6. Emite un flash de confirmación.

### 7.2 Componente `Admin/Dashboard.php`

Proporciona una vista consolidada para el administrador. Lee los datos de todas las mesas y los agrega por candidato.

Funcionalidades:
- Totales de votos por candidato sumando todas las mesas.
- Filtro por ciudad (Bilbao / Madrid).
- Desglose por mesa individual para detectar discrepancias.
- Contador de mesas enviadas vs pendientes.
- Gráfico de barras con Chart.js 4.4.0.

### 7.3 Controlador `Admin/UserController.php`

Gestiona el CRUD de los delegados. Implementa la interfaz `HasMiddleware` de Laravel 11 para proteger todas sus acciones con el Gate `acceder-panel-admin`.

Funcionalidades destacadas:
- **Validación de cédula colombiana** con la regla personalizada `CedulaColombiana`.
- **Validación de mesas únicas** en `store()` y `update()`: se comprueba que ninguna de las mesas asignadas ya esté en uso por otro delegado.
- **Endpoint AJAX `checkMesa()`**: devuelve JSON para la validación en tiempo real desde el formulario.

### 7.4 Regla personalizada `CedulaColombiana`

Hemos implementado una regla de validación de Laravel personalizada para verificar el formato correcto de la cédula colombiana: entre 5 y 12 dígitos numéricos, sin letras ni caracteres especiales.

```php
// app/Rules/CedulaColombiana.php
public function validate(string $attribute, mixed $value, Closure $fail): void
{
    if (!preg_match('/^\d{5,12}$/', (string)$value)) {
        $fail('La cédula debe contener entre 5 y 12 dígitos numéricos.');
    }
}
```

---

## 8. Seguridad y Control de Acceso

### 8.1 Capas de protección

El sistema implementa una defensa en profundidad con cuatro capas de seguridad independientes:

**Capa 1 — Middleware de autenticación (Laravel)**  
Todas las rutas sensibles están dentro del grupo `middleware('auth')`. Laravel rechaza automáticamente las peticiones de usuarios no autenticados y los redirige al login.

**Capa 2 — Gates globales (`AppServiceProvider`)**

```php
// acceso al panel de administración
Gate::define('acceder-panel-admin', fn(User $user) =>
    $user->isAdmin() && $user->activo
);

// permiso para registrar votos
Gate::define('registrar-votos', fn(User $user) =>
    $user->isDelegado() && $user->activo && $user->telefono_verificado
);
```

**Capa 3 — Policy de objetos (`TableResultPolicy`)**  
Controla quién puede crear, leer o modificar un registro de votos concreto. Un delegado solo puede editar sus propios registros.

| Acción | Admin | Delegado propio | Delegado ajeno |
|---|---|---|---|
| `viewAny` | ✅ | ✅ | ✅ (filtrado) |
| `view` | ✅ | ✅ | ❌ |
| `create` | ❌ | ✅ (activo+verificado) | ❌ |
| `update` | ❌ | ✅ (también post-envío) | ❌ |
| `delete` | ❌ | ❌ | ❌ |

**Capa 4 — Restricciones en base de datos**  
- `UNIQUE(user_id, candidate_id, mesa_numero)` en `table_results`: imposible duplicar votos.
- `UNIQUE(user_id, mesa_numero)` en `mesa_summaries`: un resumen por mesa.
- `UNSIGNED INT` en campos de votos: imposible valores negativos a nivel de BD.

### 8.2 Protección CSRF

Todos los formularios incluyen el token CSRF de Laravel (`@csrf`). Las peticiones AJAX a `checkMesa()` son GET y no modifican datos, por lo que no requieren token.

### 8.3 Validación y saneamiento de entradas

Todos los datos de usuario se validan antes de procesarse:
- Los controladores usan `$request->validate()` con reglas explícitas.
- Los componentes Livewire usan `$this->validate()` con `#[Validate]` o reglas en array.
- Se usa la regla `alpha_dash` para el campo `username` para prevenir inyección de caracteres especiales.
- Las contraseñas deben cumplir una política mínima: 8 caracteres, mayúsculas, minúsculas y números.

### 8.4 Hashing de contraseñas

Las contraseñas nunca se almacenan en texto plano. Se usa `Hash::make($password)` de Laravel, que aplica bcrypt con un coste adecuado por defecto.

---

## 9. Manual de Instalación y Puesta en Marcha

### 9.1 Requisitos previos

- PHP 8.2 o superior con las extensiones: `pdo`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`
- Composer 2.x
- Node.js LTS + npm

### 9.2 Instalación paso a paso

**Paso 1 — Clonar o descomprimir el proyecto**
```bash
# Opción A: desde Git
git clone <url-repositorio> escrutinio-asocolvas
cd escrutinio-asocolvas

# Opción B: descomprimir el ZIP del proyecto
cd c:\ruta\al\proyecto
```

**Paso 2 — Instalar dependencias PHP**
```bash
composer install
```

**Paso 3 — Instalar dependencias JavaScript**
```bash
npm install
```

**Paso 4 — Configurar el entorno**
```bash
# Copiar el fichero de configuración de ejemplo
copy .env.example .env     # Windows
cp .env.example .env       # Linux/Mac

# Generar la clave de aplicación
php artisan key:generate
```

Editar el fichero `.env` con los parámetros adecuados:
```env
APP_NAME="Escrutinio ASOCOLVAS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Para SQLite, el fichero se crea automáticamente en database/database.sqlite
```

**Paso 5 — Crear la base de datos SQLite**
```bash
# Solo necesario para SQLite:
type nul > database\database.sqlite    # Windows
touch database/database.sqlite         # Linux/Mac
```

**Paso 6 — Ejecutar las migraciones y los seeders**
```bash
php artisan migrate --seed
```

Esto crea todas las tablas y carga:
- La cuenta de administrador: `admin@escrutinio.local` / `Asocolvas12345`
- Los candidatos de ejemplo

**Paso 7 — Compilar los assets**
```bash
npm run build
# O en modo desarrollo (con recarga automática):
npm run dev
```

**Paso 8 — Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`.

### 9.3 Posibles errores durante la instalación

| Error | Causa probable | Solución |
|---|---|---|
| `could not find driver` | Extensión PDO SQLite no habilitada en PHP | Habilitar `extension=pdo_sqlite` en `php.ini` |
| `Key not found` | Fichero `.env` no creado | Ejecutar `copy .env.example .env` y `php artisan key:generate` |
| `Class not found` | Caché de Composer desactualizada | Ejecutar `composer dump-autoload` |
| Error 500 en browser | Permisos en `storage/` o `bootstrap/cache/` | `chmod -R 775 storage bootstrap/cache` (Linux) |

---

## 10. Manual de Usuario

### 10.1 Acceso al sistema

Desde cualquier navegador, acceder a la URL de la aplicación. La pantalla inicial es la página de bienvenida con el botón "Acceder".

El formulario de login adapta los campos según el rol seleccionado:
- **Administrador**: campos "Email" y "Contraseña".
- **Delegado/Testigo**: campos "Cédula" y "Contraseña".

### 10.2 Panel del Administrador

**Acceso:** `admin@escrutinio.local` / `Asocolvas12345` (cambiar en producción)

El panel de administración muestra:

1. **Resumen global**: Total de votos por cada candidato, barras de progreso relativo y número de mesas procesadas.

2. **Gráfico de resultados**: Gráfico de barras horizontal con los votos de cada candidato.

3. **Estado de las mesas**: Indicador de cuántas mesas han enviado su acta y cuántas están pendientes.

4. **Filtro por ciudad**: Permite ver solo las mesas de Bilbao o Madrid.

5. **Desglose por mesa**: Tabla con el detalle de votos de cada mesa individual.

**Gestión de testigos** (`/admin/usuarios`):

| Acción | Descripción |
|---|---|
| Crear testigo | Formulario con todos los datos del delegado. El username y la cédula deben ser únicos |
| Editar testigo | Modifica cualquier dato. La contraseña solo cambia si se rellena el campo |
| Activar/Desactivar | Toggle para habilitar o inhabilitar la cuenta sin eliminarla |
| Eliminar | Elimina la cuenta y todos sus datos de votos (irreversible) |

> **Importante sobre las mesas:** Al asignar mesas a un testigo, el sistema verifica en tiempo real si el número ya está asignado a otro. Un campo con una mesa ocupada se marca en naranja con el nombre del testigo que la tiene asignada.

### 10.3 Panel del Delegado / Testigo

**Acceso:** Con la cédula y la contraseña asignadas por el administrador.

Si es el primer acceso, se solicitará verificar el teléfono mediante un código OTP.

**Interfaz de conteo de votos:**

1. **Selector de mesas** (si tiene más de una): Pestañas con colores diferentes para cada mesa. Un indicador verde aparece en la pestaña cuando el acta de esa mesa ha sido enviada.

2. **Sección de candidatos**: Muestra cada candidato con su nombre, partido y votos actuales. Los botones `−` y `+` decrementan/incrementan de uno en uno. También se puede escribir el número directamente.

3. **Sección del acta**: Campos para votos en blanco, votos nulos y total de votos del acta física. Campo de notas para incidencias.

4. **Botón Guardar borrador**: Guarda los datos sin enviar. Se puede usar tantas veces como sea necesario.

5. **Botón Enviar todas las mesas**: Envía las actas de todas las mesas de una vez. Una vez enviado, los datos quedan marcados como definitivos pero pueden corregirse.

> **Nota sobre el cambio de mesa:** Al hacer clic en otra pestaña de mesa, los cambios no guardados no se pierden. Se mantienen en memoria hasta que el delegado los guarda explícitamente o cierra la sesión.

---

## 11. Pruebas Realizadas

### 11.1 Pruebas de validación de formularios

| Caso de prueba | Entrada | Resultado esperado | Resultado obtenido |
|---|---|---|---|
| Cédula con letras | `1234abc` | Error de validación | ✅ Correcto |
| Cédula con menos de 5 dígitos | `1234` | Error de validación | ✅ Correcto |
| Username con espacios | `juan perez` | Error de validación | ✅ Correcto |
| Contraseña sin mayúsculas | `password1` | Error de validación | ✅ Correcto |
| Mesa ya asignada | Número de mesa en uso | Advertencia en tiempo real + error al guardar | ✅ Correcto |
| Ciudad inválida | `barcelona` | Error de validación | ✅ Correcto |

### 11.2 Pruebas de flujo de negocio

| Escenario | Resultado |
|---|---|
| Delegado con una mesa entra, registra votos y envía el acta | ✅ Funciona correctamente |
| Delegado con 3 mesas cambia de pestaña sin guardar | ✅ Los votos se mantienen en memoria |
| Delegado envía todas las mesas con un botón | ✅ Todas las mesas quedan marcadas como enviadas |
| Delegado corrige un acta ya enviada | ✅ Corrección guardada + registrada en audit log |
| Admin crea un delegado con una mesa ya asignada | ✅ Error bloqueante en servidor |
| Admin filtra mesas por ciudad | ✅ Solo aparecen las mesas de esa ciudad |

### 11.3 Pruebas de seguridad

| Escenario | Resultado |
|---|---|
| Acceso a `/admin/dashboard` sin autenticación | ✅ Redirige a `/login` |
| Delegado intenta acceder a `/admin/dashboard` | ✅ Error 403 Forbidden |
| Delegado intenta modificar los votos de otro delegado | ✅ Rechazado por TableResultPolicy |
| Envío de formulario con token CSRF inválido | ✅ Error 419 Page Expired |

---

## 12. Conclusiones y Trabajo Futuro

### 12.1 Conclusiones

El desarrollo de este proyecto nos ha permitido aplicar de forma práctica los conceptos del módulo: arquitectura MVC, bases de datos relacionales, seguridad web y diseño de interfaces responsive.

Hemos aprendido a:
- Diseñar un esquema de base de datos pensando en la integridad y las consultas futuras.
- Implementar un sistema de autenticación multirrol con Laravel.
- Usar Livewire para crear interfaces reactivas sin necesidad de frameworks JavaScript.
- Aplicar el principio de defensa en profundidad en la seguridad de la aplicación.
- Resolver problemas de UX como la persistencia de datos al navegar entre pestañas.

El mayor desafío técnico fue la implementación de las mesas múltiples por delegado, especialmente la gestión del caché en memoria de Livewire para no perder datos al cambiar de pestaña, y las migraciones que cambiaron la clave única de `table_results` sin romper los datos existentes.

### 12.2 Trabajo futuro

Las mejoras que se podrían implementar en versiones futuras son:

- **Exportación de resultados**: Generar un PDF del acta oficial con los resultados de cada mesa.
- **Notificaciones en tiempo real**: Usar Laravel Echo + Pusher para que el admin vea actualizaciones instantáneas sin recargar.
- **Envío real de SMS**: Integrar un proveedor de SMS (Twilio, AWS SNS) para el envío del código OTP.
- **Fotografía del acta**: Permitir al delegado adjuntar una foto del acta física para su verificación.
- **Panel de auditoría**: Interfaz en el panel de admin para consultar el log de cambios por delegado y mesa.
- **Normalización de mesas**: Migrar el campo JSON `numero_mesa` de `users` a una tabla `mesas` con relación muchos-a-muchos para mayor flexibilidad.
- **Tests automatizados**: Completar la cobertura de tests con PHPUnit para controladores y componentes Livewire.

---

## 13. Glosario de Términos

| Término | Definición |
|---|---|
| **Acta** | Documento oficial que registra los resultados de una mesa electoral |
| **Candidato** | Persona que se postula a un cargo en la organización |
| **Cédula colombiana** | Documento de identidad de Colombia, con 5 a 12 dígitos numéricos |
| **Delegado / Testigo** | Usuario del sistema que representa a su organización en una mesa electoral y registra los votos |
| **ERD** | Entity-Relationship Diagram. Diagrama que muestra las entidades de la base de datos y sus relaciones |
| **Gate** | Mecanismo de autorización de Laravel para controlar acciones a nivel global |
| **Livewire** | Librería de Laravel para crear componentes reactivos de servidor sin JavaScript explícito |
| **Mesa electoral** | Punto físico donde se emiten y cuentan los votos |
| **Mesa caché** | Array en memoria del componente Livewire que almacena los datos de mesas no guardadas |
| **Migration** | Fichero PHP que describe la creación o modificación de una tabla en la base de datos |
| **MVC** | Modelo-Vista-Controlador. Patrón arquitectónico que separa la lógica de negocio, la presentación y el acceso a datos |
| **OTP** | One-Time Password. Código numérico de un solo uso enviado al teléfono del delegado para verificar su identidad |
| **Policy** | Clase Laravel que agrupa las reglas de autorización sobre un modelo concreto |
| **Seeder** | Fichero PHP que inserta datos iniciales en la base de datos (candidatos, admin, etc.) |
| **Tailwind CSS** | Framework CSS de tipo utility-first que proporciona clases de utilidad para diseñar directamente en HTML |
| **Votos en blanco** | Votos emitidos sin marcar ningún candidato, considerados válidos |
| **Votos nulos** | Votos con marcas incorrectas o que no permiten determinar la intención del elector |
| **vote_audit_log** | Tabla de auditoría que registra de forma inmutable todos los cambios sobre los datos de votos |
