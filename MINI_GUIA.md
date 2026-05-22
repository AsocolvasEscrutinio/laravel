# 🗳️ MINI-GUÍA DEL PROYECTO — Sistema de Escrutinio Electoral ASOCOLVAS

> **Stack:** Laravel 11 · Livewire 3 · Tailwind CSS (Play CDN) · PHP 8.2+ · SQLite  
> **Última actualización:** Mayo 2026 (rev. 2 — sin verificación OTP)

---

## 1. PROPÓSITO DEL SISTEMA

Aplicación web para el **escrutinio y control de votaciones** de ASOCOLVAS.  
Permite a los **delegados (testigos)** registrar los votos de sus mesas de forma digital, y al **administrador** ver los totales consolidados en tiempo real.

---

## 2. MAPA DE LA ARQUITECTURA

```
┌─────────────────────────────────────────────────────────────────┐
│                         NAVEGADOR                               │
└───────────────────────────┬─────────────────────────────────────┘
                            │ HTTP
┌───────────────────────────▼─────────────────────────────────────┐
│  Laravel 11 — routes/web.php                                    │
│                                                                 │
│  ┌──────────────┐  ┌────────────────────────────────────────┐   │
│  │ Guest routes │  │ Protected routes (auth middleware)     │   │
│  │  /login      │  │  /dashboard        ← Delegado         │   │
│  └──────────────┘  │  /admin/dashboard  ← Admin            │   │
│                    │  /admin/usuarios   ← CRUD delegados    │   │
│                    └────────────────────────────────────────┘   │
│                                                                 │
│  Livewire 3 Components (app/Livewire/)                          │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │  Auth/Login                                             │    │
│  │  Admin/Dashboard · Delegado/Dashboard                   │    │
│  └─────────────────────────────────────────────────────────┘    │
│                                                                 │
│  HTTP Controllers (app/Http/Controllers/)                       │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │  AuthController (logout)                                │    │
│  │  Admin/UserController (CRUD + checkMesa AJAX)           │    │
│  └─────────────────────────────────────────────────────────┘    │
│                                                                 │
│  Eloquent Models (app/Models/)                                  │
│  User · Candidate · TableResult · MesaSummary · VoteAuditLog   │
│                                                                 │
│  Seguridad                                                      │
│  TableResultPolicy · Gate:acceder-panel-admin                   │
│  Gate:registrar-votos · Rules/CedulaColombiana                  │
└─────────────────────────────────────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────────┐
│  BASE DE DATOS (SQLite en dev / MySQL en producción)            │
│                                                                 │
│  users · candidates · table_results · mesa_summaries           │
│  vote_audit_logs · sessions · cache · jobs                     │
└─────────────────────────────────────────────────────────────────┘
```

---

## 3. ESQUEMA DE LA BASE DE DATOS

### 3.1 Diagrama Entidad-Relación (actualizado)

```
╔══════════════════════════════════════════════════════════════╗
║                         users                               ║
╠══════════════════════════════════════════════════════════════╣
║ PK  id                  BIGINT AUTO                          ║
║     cedula              VARCHAR(12)  UNIQUE NULL             ║
║     name                VARCHAR                              ║
║     apellidos           VARCHAR      NULL                    ║
║     username            VARCHAR(50)  UNIQUE NULL             ║
║     email               VARCHAR      UNIQUE NULL             ║
║     telefono            VARCHAR(15)  NULL                    ║
║     ciudad              VARCHAR(100) NULL  (bilbao|madrid)   ║
║     fecha_nacimiento    DATE         NULL                    ║
║     role                ENUM('admin','delegado')             ║
║     numero_mesa         JSON         NULL  → ["1","2","3"]   ║
║     password            VARCHAR      (bcrypt)                ║
║     otp_code            VARCHAR(6)   NULL  ← campo legacy     ║
║     otp_expires_at      TIMESTAMP    NULL  ← campo legacy     ║
║     telefono_verificado BOOLEAN      DEFAULT false ← legacy   ║
║     activo              BOOLEAN      DEFAULT false            ║
║     created_at / updated_at                                  ║
╚════════════╤═════════════════════════════╤════════════════════╝
             │ 1                           │ 1
             │ N                           │ N
             ▼                             ▼
╔════════════════════════════╗  ╔══════════════════════════════════════╗
║     mesa_summaries         ║  ║         table_results                ║
╠════════════════════════════╣  ╠══════════════════════════════════════╣
║ PK  id                     ║  ║ PK  id                               ║
║ FK  user_id   → users      ║  ║ FK  user_id      → users            ║
║     mesa_numero VARCHAR    ║  ║ FK  candidate_id → candidates        ║
║     nombre_responsable     ║  ║     votos        UINT DEFAULT 0     ║
║     ubicacion_mesa         ║  ║     mesa_numero  VARCHAR(20)        ║
║     votos_blanco  UINT     ║  ║     enviado      BOOLEAN DEFAULT f  ║
║     votos_nulos   UINT     ║  ║     enviado_at   TIMESTAMP NULL     ║
║     votos_totales UINT     ║  ║     ip_envio     VARCHAR NULL       ║
║     notas         TEXT     ║  ║ UNIQUE(user_id,candidate_id,        ║
║ UNIQUE(user_id,            ║  ║        mesa_numero)                  ║
║        mesa_numero)        ║  ╚══════════════════╤═══════════════════╝
╚════════════════════════════╝                     │ N
                                                   │ 1
                                      ╔════════════▼═══════════╗
                                      ║      candidates        ║
                                      ╠════════════════════════╣
                                      ║ PK  id                 ║
                                      ║     nombre             ║
                                      ║     partido            ║
                                      ║     numero_lista NULL  ║
                                      ║     foto_path NULL     ║
                                      ║     color_partido      ║
                                      ║     activo BOOLEAN     ║
                                      ║     orden  INT         ║
                                      ╚════════════════════════╝

╔══════════════════════════════════════════════════════════════════════╗
║                        vote_audit_logs                              ║
╠══════════════════════════════════════════════════════════════════════╣
║ PK  id                                                              ║
║ FK  user_id          → users       (delegado propietario)           ║
║ FK  modified_by      → users       (quien ejecutó la acción)        ║
║ FK  table_result_id  → table_results   NULL (SET NULL si se borra)  ║
║ FK  candidate_id     → candidates      NULL (SET NULL si se borra)  ║
║     campo_modificado   VARCHAR(50)                                  ║
║     valor_anterior     UINT DEFAULT 0                               ║
║     valor_nuevo        UINT DEFAULT 0                               ║
║     accion             ENUM('guardar_borrador' |                    ║
║                              'enviar_acta'     |                    ║
║                              'correccion_post_envio')               ║
║     numero_mesa        VARCHAR NULL   (desnormalizado)              ║
║     ip_address         VARCHAR(45) NULL                             ║
║     user_agent         TEXT NULL                                    ║
║     motivo             TEXT NULL                                    ║
║     created_at         TIMESTAMP  ← INMUTABLE, sin updated_at      ║
╚══════════════════════════════════════════════════════════════════════╝
```

### 3.2 Resumen de migraciones ejecutadas

| # | Archivo de migración | Acción | Estado |
|---|---|---|---|
| 1 | `000001_create_users_table` | Crea `users`, `sessions`, `password_reset_tokens` | ✅ |
| 2 | `000002_create_candidates_table` | Crea `candidates` | ✅ |
| 3 | `000003_create_table_results_table` | Crea `table_results` | ✅ |
| 4 | `000004_create_mesa_summaries_table` | Crea `mesa_summaries` | ✅ |
| 5 | `000005_add_missing_fields_to_users` | Añade `apellidos`, `username`, `ciudad` | ✅ |
| 6 | `000006_add_responsable_to_mesa_summaries` | Añade `nombre_responsable`, `ubicacion_mesa` | ✅ |
| 7 | `000007_create_vote_audit_logs_table` | Crea `vote_audit_logs` | ✅ |
| 8 | `000008_add_notas_to_mesa_summaries` | Añade `notas` | ✅ |
| 9 | `000009_add_mesa_numero_to_table_results` | Añade `mesa_numero`, cambia UNIQUE | ✅ |
| 10 | `000010_add_mesa_numero_to_mesa_summaries` | Añade `mesa_numero`, cambia UNIQUE | ✅ |

### 3.3 Diccionario de datos — tablas principales

#### `users`
| Campo | Tipo | Descripción |
|---|---|---|
| `cedula` | VARCHAR(12) UNIQUE NULL | Cédula colombiana (5-12 dígitos). NULL para el admin |
| `name` | VARCHAR | Nombre(s) |
| `apellidos` | VARCHAR NULL | Apellidos separados |
| `username` | VARCHAR(50) UNIQUE NULL | Login asignado por el admin |
| `ciudad` | VARCHAR(100) NULL | Zona: `madrid` o `bilbao` |
| `role` | ENUM | `admin` o `delegado` |
| `numero_mesa` | JSON NULL | Array de mesas: `["1","2","3"]` |
| `otp_code` | VARCHAR(6) NULL | **Legacy** — no se usa en el flujo actual |
| `telefono_verificado` | BOOLEAN | **Legacy** — no se verifica; todos los delegados activos tienen acceso directo |
| `activo` | BOOLEAN | Cuenta habilitada |

#### `table_results`
| Campo | Tipo | Descripción |
|---|---|---|
| `user_id` | FK → users | Delegado propietario |
| `candidate_id` | FK → candidates | Candidato votado |
| `votos` | UINT | Votos registrados (nunca negativo) |
| `mesa_numero` | VARCHAR(20) | Número de mesa (clave de unicidad) |
| `enviado` | BOOLEAN | `true` = acta cerrada |
| `enviado_at` | TIMESTAMP | Momento del cierre |
| `ip_envio` | VARCHAR | IP del envío |
| **UNIQUE** | `(user_id, candidate_id, mesa_numero)` | Garantía de integridad |

#### `mesa_summaries`
| Campo | Tipo | Descripción |
|---|---|---|
| `user_id` | FK → users | Delegado propietario |
| `mesa_numero` | VARCHAR(20) | Número de mesa |
| `nombre_responsable` | VARCHAR NULL | Jurado físico en la mesa |
| `ubicacion_mesa` | VARCHAR NULL | Nombre del colegio/puesto |
| `votos_blanco` | UINT | Votos en blanco |
| `votos_nulos` | UINT | Votos nulos |
| `votos_totales` | UINT | Total del acta física |
| `notas` | TEXT NULL | Observaciones e incidencias |

#### `vote_audit_logs` — Solo INSERT, nunca UPDATE ni DELETE
| Campo | Descripción |
|---|---|
| `user_id` | Delegado dueño de los votos |
| `modified_by` | Quien ejecutó la acción (puede ser el mismo u otro) |
| `accion` | `guardar_borrador`, `enviar_acta`, `correccion_post_envio` |
| `valor_anterior` / `valor_nuevo` | Trazabilidad del cambio |
| `created_at` | Sin `updated_at`: registro inmutable |

---

## 4. FLUJO DE NEGOCIO COMPLETO

### 4.1 Flujo del Administrador

```
[1] Admin inicia sesión (email + password)
         │
         ▼
[2] Panel Admin (/admin/dashboard)
         ├── Ver totales por candidato (suma de todas las mesas)
         ├── Filtrar por ciudad (Bilbao / Madrid)
         ├── Ver desglose por mesa individual
         └── Gestionar delegados (/admin/usuarios)
                  ├── Crear delegado
                  │     └── Validación de mesa única (AJAX + servidor)
                  ├── Editar delegado
                  ├── Activar / Desactivar cuenta
                  └── Eliminar delegado
```

### 4.2 Flujo del Delegado

```
[1] Delegado inicia sesión (cédula + password)
         │
         ▼
[2] Dashboard (/dashboard)
         │
         ├── Selecciona mesa (si tiene varias pestañas)
         │     └── Cambio de mesa sin perder datos
         │         (caché en memoria del componente Livewire)
         │
         ├── Incrementa/decrementa votos por candidato
         ├── Registra votos blanco / nulos / totales del acta
         ├── [GUARDAR BORRADOR] → BD, enviado=false
         └── [ENVIAR TODAS LAS MESAS]
                   └── enviado=true en todas las mesas
                       + marca de tiempo e IP
                       + registro en vote_audit_logs
```

> **Nota:** La verificación por SMS/OTP fue eliminada del flujo. El acceso al
> panel sólo requiere cédula + contraseña y que la cuenta esté `activo = true`.

### 4.3 Flujo de corrección post-envío

```
Acta ya enviada → delegado puede seguir modificando valores
         │
         ▼
[GUARDAR CORRECCIÓN]
         ├── Actualiza votos en table_results
         └── INSERT en vote_audit_logs
               accion = 'correccion_post_envio'
               valor_anterior, valor_nuevo, ip_address
```

---

## 5. SEGURIDAD — Capas de Protección

### Capas implementadas

| Capa | Mecanismo | Descripción |
|---|---|---|
| **1 — Middleware** | `auth` | Bloquea acceso sin autenticar |
| **2 — Gate admin** | `acceder-panel-admin` | Solo admins activos |
| **2 — Gate delegado** | `registrar-votos` | Solo delegados activos |
| **3 — Policy** | `TableResultPolicy` | Delegado solo edita sus propios votos |
| **4 — BD Unique** | `(user_id, candidate_id, mesa_numero)` | Imposible duplicar votos |
| **4 — BD Unsigned** | Campos de votos | Imposible valores negativos |
| **CSRF** | `@csrf` en formularios | Protección anti-CSRF |
| **Hash** | `Hash::make()` | Contraseñas con bcrypt |

### Validación de mesas únicas (doble nivel)

```
NIVEL 1 — Tiempo real (JavaScript):
   onblur en campo de mesa
   → fetch() GET /admin/usuarios/check-mesa?mesa=X[&exclude=userId]
   → Si ocupada: borde naranja + "Mesa X ya asignada a Juan García"

NIVEL 2 — Al guardar (PHP/servidor):
   store() / update() del UserController
   → Compara mesas nuevas vs todas las asignadas en BD
   → Si hay duplicado: error de validación en formulario
```

### Gates globales

```php
// AppServiceProvider.php
Gate::define('acceder-panel-admin', fn(User $user) =>
    $user->isAdmin() && $user->activo
);

Gate::define('registrar-votos', fn(User $user) =>
    $user->isDelegado() && $user->activo
);
// Nota: $user->telefono_verificado ya no es requisito.
```

### TableResultPolicy — Permisos por acción

| Acción | Admin | Delegado propio | Delegado ajeno |
|---|---|---|---|
| `viewAny` | ✅ | ✅ | ✅ (filtrado) |
| `view` | ✅ | ✅ | ❌ |
| `create` | ❌ | ✅ (activo) | ❌ |
| `update` | ❌ | ✅ (también post-envío) | ❌ |
| `delete` | ❌ | ❌ | ❌ |

---

## 6. COMPONENTES LIVEWIRE — REFERENCIA RÁPIDA

### `Delegado/Dashboard.php` — Propiedades

| Propiedad | Tipo | Descripción |
|---|---|---|
| `$votos[]` | array | `[candidateId => count]` mesa activa |
| `$votoBlanco` | int | Votos en blanco mesa activa |
| `$votosNulos` | int | Votos nulos |
| `$votosTotales` | int | Total acta física |
| `$notas` | string | Observaciones |
| `$enviado` | bool | Acta de la mesa activa enviada |
| `$mesaActiva` | string | Mesa actualmente visible |
| `$mesaCache[]` | array | Caché: `[mesaNum => [votos,blanco,nulos,...]]` |

### `Delegado/Dashboard.php` — Métodos

| Método | Acción |
|---|---|
| `mount()` | Inicializa, carga primera mesa |
| `seleccionarMesa($mesa)` | Guarda caché → cambia mesa activa |
| `guardarEnCache($mesa)` | Serializa estado → `$mesaCache[$mesa]` |
| `cargarDesdeCache($mesa)` | Restaura desde `$mesaCache[$mesa]` |
| `cargarDatosMesa()` | Lee desde BD → rellena estado |
| `guardar()` | INSERT/UPDATE en BD |
| `enviarTodo()` | Envía TODAS las mesas del delegado |

### `Admin/Dashboard.php`

| Propiedad | Tipo | Descripción |
|---|---|---|
| `$filtroDesde` | string | Fecha mínima (YYYY-MM-DD), vacío = sin filtro |
| `$filtroHasta` | string | Fecha máxima (YYYY-MM-DD), vacío = sin filtro |
| `$filtroCiudad` | string | `bilbao` / `madrid` / vacío = todas |

**Datos calculados en `render()`:**
- `$candidates` — candidatos con `sum(votos)` agregado
- `$mesas` — delegados filtrados (ciudad + fechas)
- `$totalMesas` / `$mesasEnviadas` — derivados de la misma colección para garantizar consistencia
- `$resumenCiudad` — agrupa por ciudad; incluye `descuadre` (diferencia entre acta física y formulario)

**Características UI:**
- `wire:poll.60s` — refresco automático cada 60 s
- Botón **"Actualizar"** manual (`wire:click="$refresh"`)
- Filtros posicionados encima de la sección "Recuento por mesa"
- **Sin gráficas** (Chart.js eliminado)
- Cabecera de cada delegado: avatar con iniciales, mesas asignadas con estado, votos totales
- Tabla de candidatos por mesa: columnas Lista / Candidato / Votos / %
- Tarjeta **"Desfase de votos"** por ciudad: badge verde (cuadra) o rojo (discrepancia)

---

## 7. RUTAS — REFERENCIA COMPLETA

```
GET  /                                   Bienvenida
GET  /login                              Login (Livewire, solo guest)
POST /logout                             Cerrar sesión

GET  /dashboard                          Panel delegado (auth)
GET  /admin/dashboard                    Panel admin (auth + gate)

GET    /admin/usuarios                   Listado delegados
GET    /admin/usuarios/crear             Formulario creación
GET    /admin/usuarios/check-mesa        AJAX: ¿mesa disponible? → JSON
POST   /admin/usuarios                   Guardar nuevo delegado
GET    /admin/usuarios/{user}/editar     Formulario edición
PUT    /admin/usuarios/{user}            Actualizar delegado
PATCH  /admin/usuarios/{user}/toggle     Activar/desactivar cuenta
DELETE /admin/usuarios/{user}            Eliminar delegado
```

> **Nota:** La ruta `/check-mesa` debe estar ANTES de `/{user}` en el fichero de rutas para evitar que Laravel trate "check-mesa" como un ID de usuario.

---

## 8. INSTALACIÓN RÁPIDA

```bash
# 1. Dependencias
composer install
npm install

# 2. Entorno
copy .env.example .env       # Windows
php artisan key:generate

# 3. Base de datos SQLite
echo "" > database\database.sqlite
php artisan migrate --seed

# 4. Servidor de desarrollo
php artisan serve
```

**Credenciales por defecto:**

| Rol | Email / Cédula | Contraseña |
|---|---|---|
| Administrador | `admin@escrutinio.local` | `Asocolvas12345` |

> ⚠️ Cambiar la contraseña del admin antes de usar en producción.

---

## 9. DISEÑO VISUAL — COLORES Y PALETAS

### Colores corporativos ASOCOLVAS

| Token Tailwind | Hex | Uso |
|---|---|---|
| `aso-blue` | `#003087` | Cabecera, botones principales |
| `aso-yellow` | `#FCD116` | Badges, acentos |
| `aso-red` | `#CE1126` | Alertas, énfasis |

### Paleta de pestañas de mesas (6 colores cíclicos)

| Índice | Color |
|---|---|
| 0 | `blue-600` |
| 1 | `rose-600` |
| 2 | `emerald-600` |
| 3 | `violet-600` |
| 4 | `amber-600` |
| 5 | `cyan-600` |

---

## 10. RELACIONES ELOQUENT

```php
// User
$user->tableResults()     // HasMany  → TableResult
$user->mesaSummaries()    // HasMany  → MesaSummary

// Candidate
$candidate->tableResults()   // HasMany → TableResult

// TableResult
$result->user()           // BelongsTo → User
$result->candidate()      // BelongsTo → Candidate

// MesaSummary
$summary->user()          // BelongsTo → User

// VoteAuditLog
$log->user()              // BelongsTo → User (dueño de la mesa)
$log->modificadoPor()     // BelongsTo → User (quien hizo el cambio)
$log->tableResult()       // BelongsTo → TableResult
$log->candidate()         // BelongsTo → Candidate
```

---

## 11. REGLAS DE CODIFICACIÓN DEL PROYECTO

| Regla | Detalle |
|---|---|
| Blade con acentos | Usar entidades HTML: `&oacute;` `&aacute;` `&iacute;` `&uacute;` `&ntilde;` `&Uacute;` `&mdash;` |
| Archivos PHP | UTF-8 puro sin restricciones |
| PowerShell (escritura) | Usar `[System.IO.File]::WriteAllText` para evitar BOM |
| Tailwind dinámico | Usar clases completas en strings, no interpoladas parcialmente |
| Rutas fijas vs parámetros | Definir rutas fijas (`/check-mesa`) ANTES de las que usan `{user}` |

---

## 12. COMANDOS ARTISAN ÚTILES

```bash
# Migraciones
php artisan migrate                  # Nuevas migraciones
php artisan migrate:fresh --seed     # Reiniciar BD completa (¡borra datos!)
php artisan migrate:status           # Ver estado de cada migración

# Rutas
php artisan route:list               # Ver todas las rutas
php artisan route:list --path=admin  # Filtrar por path

# Caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Storage
php artisan storage:link             # Crear enlace simbólico public/storage
```
