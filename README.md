# Sistema de Escrutinio Electoral Digital — ASOCOLVAS

Aplicación web desarrollada con **Laravel 11 + Livewire 3 + Tailwind CSS** para la gestión del escrutinio electoral de la organización ASOCOLVAS.

---

## ¿Qué hace esta aplicación?

- El **administrador** crea y gestiona las cuentas de los testigos electorales (delegados).
- Cada **delegado** accede con su cédula, verifica su identidad por OTP y registra los votos de su mesa.
- Un delegado puede tener **varias mesas asignadas**, con una pestaña independiente por cada una.
- El administrador visualiza los **totales consolidados** en tiempo real con gráficos y desglose por mesa.
- Todos los cambios quedan registrados en un **log de auditoría inmutable**.

---

## Instalación rápida

```bash
# 1. Instalar dependencias
composer install
npm install

# 2. Configurar entorno
copy .env.example .env
php artisan key:generate

# 3. Crear base de datos SQLite y ejecutar migraciones
echo "" > database\database.sqlite
php artisan migrate --seed

# 4. Iniciar servidor
php artisan serve
```

**Credenciales por defecto:**

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | `admin@escrutinio.local` | `Asocolvas12345` |

---

## Documentación

| Archivo | Contenido |
|---|---|
| [DOCUMENTACION.md](DOCUMENTACION.md) | Documentación técnica completa del proyecto |
| [MINI_GUIA.md](MINI_GUIA.md) | Referencia rápida: arquitectura, ERD, rutas, comandos |

---

## Stack tecnológico

| Tecnología | Versión | Rol |
|---|---|---|
| PHP | 8.2+ | Lenguaje base |
| Laravel | 11.x | Framework backend (MVC) |
| Livewire | 3.x | Componentes reactivos de servidor |
| Tailwind CSS | Play CDN | Estilos utility-first |
| SQLite | 3.x | Base de datos (dev) |
| Chart.js | 4.4.0 | Gráficos en el panel admin |

---

## Licencia

Proyecto académico — CFGS Desarrollo de Aplicaciones Web.
