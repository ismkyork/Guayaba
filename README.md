# 🍋 Guayaba - IT Talent Marketplace

Guayaba es una plataforma web tipo Marketplace diseñada para conectar empresas (Clientes) con equipos de desarrollo de software (Squads) y desarrolladores independientes. El sistema facilita la publicación de proyectos, la postulación y contratación de equipos, la negociación de alcances y la gestión de pagos por hitos bajo un entorno validado (KYC) y con custodia segura (Escrow).

---

## 🛠️ Stack Tecnológico

* **Backend:** Laravel 13 (PHP 8.2+), Eloquent ORM, Policies y Form Requests.
* **Frontend:** Vue 3 (`<script setup>`), Inertia.js, Tailwind CSS y Vite.
* **Base de Datos:** MySQL.
* **Integraciones:** PayPal (Suscripciones Pro y pagos en Escrow), Didit (Verificación KYC) y generación asistida por IA.
* **Entorno Local Recomendado:** Laragon (Windows).

---

## ✨ Módulos Principales

* **Gestión por Roles:** Paneles y rutas protegidas mediante middlewares para **Administrador** (`admin`), **Cliente** (`client`) y **Desarrollador / Miembro de Squad** (`squad_member`).
* **Modelo Freemium (Esencial y Pro):** Restricciones y beneficios diferenciados por plan (visibilidad prioritaria, acceso a pasarela Escrow, portafolio completo y gestión de membresías con reactivación vigente).
* **Marketplace Dual:**
  * *Clientes:* Exploración de Squads con métricas reales y envío de invitaciones a proyectos abiertos.
  * *Desarrolladores:* Búsqueda y filtrado de proyectos por texto, complejidad y rango presupuestario.
* **Escrow y Hitos (Milestones):** Flujo de financiamiento de hitos con PayPal y billetera interna, protegido con `MilestonePolicy`, middleware `pro` y transacciones atómicas (`lockForUpdate`) contra cobros duplicados.
* **Gestión de Squads:** Creación de escuadrones (requiere KYC verificado), edición de biografía y logo, invitación/expulsión de miembros y soporte multi-squad en la vista de proyectos.
* **Notificaciones y Soporte:** Sistema de notificaciones en base de datos con acciones rápidas y módulo de tickets de soporte.

---

## 📋 Requisitos Previos

* [Laragon](https://laragon.org/) (o entorno equivalente con PHP 8.2+, Apache/Nginx y MySQL).
* [Composer](https://getcomposer.org/).
* [Node.js y NPM](https://nodejs.org/).

---

## 🚀 Instalación Local (Equipo de Desarrollo)

Ejecuta estos pasos desde la terminal (CMD o terminal de Laragon) dentro de tu carpeta `www` (por ejemplo, `C:\laragon\www`):

### 1. Clonar el repositorio e instalar dependencias
```bash
git clone <url-del-repositorio>
cd Guayaba
composer install
npm install
```

### 2. Configurar variables de entorno
Copia el archivo de ejemplo y genera la clave de la aplicación:
```bash
cp .env.example .env
php artisan key:generate
```

Abre el archivo `.env` y ajusta tus credenciales locales (como mínimo la base de datos y las claves de integraciones si vas a probar PayPal o Didit):
```env
APP_URL=[http://guayaba.test](http://guayaba.test)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=guayaba
DB_USERNAME=root
DB_PASSWORD=
```

> **Importante:** Nunca subir el archivo `.env` al repositorio.

### 3. Crear base de datos, migrar y poblar con datos de prueba
1. Inicia **Laragon** (Apache/Nginx y MySQL).
2. Crea una base de datos vacía llamada `guayaba` en phpMyAdmin o HeidiSQL.
3. Ejecuta las migraciones y los seeders:
```bash
php artisan migrate:fresh --seed
```

### 4. Enlazar el almacenamiento público (Logos de Squads)
Necesario para que las imágenes subidas por los equipos se muestren correctamente:
```bash
php artisan storage:link
```

### 5. Levantar el entorno de desarrollo
Con **Laragon encendido**, ejecuta Vite desde la raíz del proyecto (`C:\laragon\www\Guayaba`):
```bash
npm run dev
```
Si solo deseas compilar los archivos de frontend sin dejar Vite abierto:
```bash
npm run build
```

Luego accede en tu navegador a **`http://guayaba.test`** (o a la URL virtual que te asigne Laragon).

---

## 🧹 Comandos Útiles

Si tras hacer `git pull` notas rutas desactualizadas o errores de caché, ejecuta:
```bash
php artisan optimize:clear
```
