# 🍋 Guayaba - IT Talent Marketplace

Guayaba es una plataforma web tipo Marketplace diseñada para conectar empresas (Clientes) con equipos de desarrollo de software (Squads) o freelancers individuales. El sistema facilita el descubrimiento, la postulación a proyectos y la gestión de talento tecnológico bajo un entorno seguro y validado (KYC).

## Instalación Local (Para el Equipo de Desarrollo)

Sigue estos pasos para levantar el proyecto en tu máquina y evitar errores de base de datos.

1. **Clonar e Instalar Dependencias**
   bash
   git clone <url-del-repositorio>
   cd guayaba
   composer install
   npm install

**Para iniciar deben encender LARAGON y NPM** ESTANDO EN CMD LARAGON/WWW/GUAYABA
Para NPM -> npm run dev

**Para migrar y rellenar la Base de Datos usando "Migrate y Seeders"**
Colocar el siguiente comando en el CMD
php artisan migrate:fresh --seed
