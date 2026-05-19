# Practica Laravel Completa

## Tecnologías utilizadas

- Laravel 12
- PHP 8
- MySQL
- Laravel Breeze
- TailwindCSS

---

# Funcionalidades

## Práctica 1 — Autenticación y Roles

- Registro e inicio de sesión
- Middleware de roles
- Restricción de acceso
- Usuario administrador
- Error 403 para usuarios no autorizados

---

## Práctica 2 — CRUD y Relaciones

- CRUD de Posts
- Relaciones Eloquent
- Policies
- Validaciones
- Categorías
- Tags
- Comentarios

---

## Práctica 3 — Gestión de Archivos

- Upload de imágenes
- Upload de PDF
- Validación de archivos
- Descarga de archivos
- Eliminación de archivos
- Storage de Laravel
- Attachments relacionados a Posts

---

## Práctica 4 — Factories y Seeders

- Factories
- Seeders
- Faker
- Generación automática de datos
- Posts automáticos
- Comentarios automáticos
- Categorías automáticas
- Tags automáticos
- Relaciones automáticas entre modelos

---

## Práctica 5 — Panel Administrativo y Auditoría

- Panel administrativo
- Dashboard de estadísticas
- Registro de auditorías
- Historial de cambios
- Logs automáticos
- Middleware admin
- Auditoría automática de Posts

---

# Instalación

```bash
composer install
npm install
php artisan migrate
php artisan storage:link
npm run dev
php artisan serve
```

---

# Ejecutar Seeders

```bash
php artisan migrate:fresh --seed
```

---

# Usuario Administrador

Correo:

```text
admin@gmail.com
```

Contraseña:

```text
12345678
```

---

# Rutas principales

```text
/posts
```

```text
/posts/create
```

```text
/admin
```

```text
/admin/audits
```

---

# GitHub

```bash
git add .
git commit -m "Proyecto Laravel completo"
git push
```

---

# Autor

Julian