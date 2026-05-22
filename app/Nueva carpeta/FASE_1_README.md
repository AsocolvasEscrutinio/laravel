# 🗳️ Sistema de Escrutinio Electoral — Colombia
### Construido con Laravel 11 + Livewire 3 + Tailwind CSS

---

## FASE 1: Arquitectura, Base de Datos y Modelos ✅

Esta fase establece los cimientos del sistema: migraciones, modelos, seeders y seguridad.

---

## 📁 Estructura de archivos de esta fase

```
app/
├── Models/
│   ├── User.php              ← Delegados y Administrador
│   ├── Candidate.php         ← Candidatos con foto y color
│   └── TableResult.php       ← Registro de votos (usuario + candidato)
├── Policies/
│   └── TableResultPolicy.php ← SEGURIDAD: delegado solo ve/edita su mesa
├── Providers/
│   └── AppServiceProvider.php← Gates globales de acceso
└── Rules/
    └── CedulaColombiana.php  ← Validación formato cédula

database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_candidates_table.php
│   └── ..._create_table_results_table.php
└── seeders/
    ├── DatabaseSeeder.php    ← Orquestador principal
    ├── AdminUserSeeder.php   ← Admin: Responsable / Asocolvas12345
    └── CandidateSeeder.php   ← Candidatos y votos especiales de ejemplo
```

---

## 🚀 Instalación paso a paso

### 1. Instalar Laravel 11 (si no existe el proyecto)
```bash
composer create-project laravel/laravel escrutinio-electoral
cd escrutinio-electoral
```

### 2. Instalar Livewire 3 y Tailwind CSS
```bash
composer require livewire/livewire
npm install -D tailwindcss @tailwindcss/forms autoprefixer
npx tailwindcss init -p
```

### 3. Copiar los archivos de esta Fase 1
Copia cada archivo a su ruta correspondiente dentro del proyecto Laravel.

### 4. Configurar `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=escrutinio_electoral
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

### 5. Ejecutar migraciones y seeders
```bash
php artisan migrate:fresh --seed
```

Deberías ver:
```
🗳️  Sistema de Escrutinio Electoral — Inicializando base de datos...
✅ Candidatos creados: 8
✅ Usuario Administrador creado:
┌─────────────┬──────────────────────────────────────────────┐
│ Campo       │ Valor                                        │
├─────────────┼──────────────────────────────────────────────┤
│ Email       │ admin@escrutinio.local                       │
│ Nombre      │ Responsable                                  │
│ Contraseña  │ Asocolvas12345  ← ¡Cámbiala en producción! │
│ Rol         │ admin                                        │
└─────────────┴──────────────────────────────────────────────┘
⚠️  Recuerda cambiar la contraseña del admin antes de ir a producción.
```

---

## 🔐 Arquitectura de seguridad

### Capas de protección implementadas:

| Capa | Mecanismo | Descripción |
|------|-----------|-------------|
| **BD** | `UNIQUE(user_id, candidate_id)` | Imposible tener 2 registros del mismo candidato por mesa |
| **BD** | `unsignedInteger` en votos | Los votos nunca pueden ser negativos a nivel de BD |
| **Policy** | `TableResultPolicy` | Un delegado solo puede ver/editar SUS propios resultados |
| **Gate** | `registrar-votos` | Solo delegados activos y verificados acceden al conteo |
| **Gate** | `acceder-panel-admin` | Solo admins activos acceden al dashboard |
| **Modelo** | `mesaEnviada()` | Una vez enviada, el acta no puede modificarse |
| **Auditoría** | `ip_envio`, `enviado_at` | Trazabilidad completa del envío final |

### Cómo usar la Policy en un componente Livewire:
```php
// En el componente Livewire de conteo (Fase 3):
public function actualizarVotos(int $candidateId, int $votos): void
{
    $result = TableResult::where('user_id', auth()->id())
                         ->where('candidate_id', $candidateId)
                         ->firstOrFail();

    // Autoriza automáticamente con TableResultPolicy@update
    $this->authorize('update', $result);

    $result->update(['votos' => max(0, $votos)]);
}
```

### Cómo usar los Gates en Blade:
```blade
@can('acceder-panel-admin')
    <a href="/admin/dashboard">Panel de Administración</a>
@endcan

@can('registrar-votos')
    <a href="/delegado/conteo">Mi Mesa de Votación</a>
@endcan
```

---

## 📊 Diseño de la base de datos

```
users
├── id (PK)
├── cedula          ← Cédula colombiana (5-10 dígitos), UNIQUE
├── name
├── email           ← Solo admin usa email
├── fecha_nacimiento
├── telefono        ← +57XXXXXXXXXX
├── role            ← 'admin' | 'delegado'
├── numero_mesa     ← Ej: "Mesa 01 - Colegio Simón Bolívar"
├── otp_code        ← 6 dígitos, para verificación por SMS
├── otp_expires_at  ← Expira en 10 minutos
├── telefono_verificado
└── activo

candidates
├── id (PK)
├── nombre
├── partido
├── numero_lista    ← Número en el tarjetón
├── foto_path       ← Ruta en storage/app/public/
├── color_partido   ← HEX (#RRGGBB) para la UI
├── activo
└── orden

table_results
├── id (PK)
├── user_id (FK → users)
├── candidate_id (FK → candidates)
├── votos           ← UNSIGNED (nunca negativo)
├── numero_mesa     ← Copia desnormalizada para consultas rápidas
├── enviado         ← false = borrador, true = acta cerrada
├── enviado_at      ← Timestamp de cierre
├── ip_envio        ← IP de auditoría
└── UNIQUE(user_id, candidate_id)
```

---

## ⏭️ Siguiente fase

Cuando el equipo confirme que la Fase 1 está instalada correctamente, solicitar:

> **"Ahora genera la Fase 2: El sistema de Registro y Login. Incluye la lógica del controlador para simular el envío del código OTP y la validación de la Cédula Colombiana."**
