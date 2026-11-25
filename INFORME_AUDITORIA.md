# INFORME DE AUDITORÍA TÉCNICA - PROYECTO GUAYABA
**Fecha:** 23 de noviembre de 2026  
**Rama evaluada:** `Maykel` (Head: commit `5e50834` - *Merge pull request #82 from ismkyork/luna*)  
**Objetivo:** Comparativa de estado entre la auditoría previa y los últimos commits del equipo (`109cbaf`, `2b8db14`, `ab57626`, `74e7869`, `bfb61ff`, `5e50834`).

---

## Matriz Resumen de Prioridades

| Nivel | Componente / Archivo | Problema | Estado |
| :--- | :--- | :--- | :--- |
| **P1 - Crítica** | `app/Services/NegotiationService.php` | Clases no importadas y propiedad `$rejectOrphanMatchesAction` sin inyectar (Fatal Error al ejecutar). | ❌ Pendiente (Roto) |
| **P1 - Crítica** | `routes/web.php` & `ProjectController.php` | `Route::resource('projects')` apunta a métodos inexistentes (`create`, `edit`, `update`, `destroy`). | ⚠️ Nuevo error |
| **P2 - Alta** | Base de Datos (Migraciones) | 5 migraciones en estado `Pending` (`kyc_profiles`, campos legales en `clients`, enums). | ⚠️ Incompleto (No ejecutado) |
| **P2 - Alta** | Controladores (`ClientDashboard`, `DevDashboard`, `Project`) | Reintroducción de consultas SQL con el estado legacy `'accepted'`. | ⚠️ Nuevo error / Regresión |
| **P3 - Media** | Raíz del proyecto | 4 archivos basura generados por consola trackeados en Git (`bcrypt...`, `first()`, etc.). | ❌ Pendiente |
| **P3 - Media** | `package.json` & `resources/css/app.css` | Conflicto Tailwind v3 (`tailwindcss`) vs v4 (`@tailwindcss/vite`) y directivas CSS duplicadas. | ❌ Pendiente |
| **P3 - Media** | `app/Http/Controllers/ProjectController.php` | `show()` bloquea y redirige a los clientes fuera de sus propios proyectos. Formato erróneo `Project$project`. | ⚠️ Nuevo error |
| **P3 - Media** | `app/Models/Client.php` & Flujo de Registro | Clientes sin registro en la tabla `wallets`; error 422 al intentar pagar hitos vía Escrow interno. | ❌ Pendiente |
| **P4 - Baja** | `resources/js/Pages/Admin/Dashboard.vue` | Vistas con 100% de métricas, proyectos e historial simulados (sin props en `AdminDashboardController`). | ❌ Pendiente |

---

## 1. Problemas de la auditoría anterior que YA fueron resueltos

### 1.1. Unificación de `STATUS_CONTRACT_SIGNED` en modelos clave
- **Archivos:** `app/Models/Project.php`, `app/Models/Squad.php`, `app/Models/User.php`.
- **Estado:** ✅ Resuelto en commit `109cbaf`.
- **Detalle:** Las relaciones Eloquent `squad()`, `projects()` y los métodos `hasActiveCommitments()` fueron corregidos para filtrar estrictamente mediante `ProjectMatch::STATUS_CONTRACT_SIGNED`, eliminando el uso ambiguo de la cadena `'accepted'`.

### 1.2. Relación `wallet` y campos legales en `Client`
- **Archivos:** `app/Models/Client.php` y migración `database/migrations/2026_11_23_003700_add_legal_fields_to_clients_table.php`.
- **Estado:** ✅ Resuelto en commit `109cbaf`.
- **Detalle:** Se implementó la relación polimórfica `wallet(): MorphOne` en `Client.php`. Además, se agregaron los campos `nationality`, `address` e `id_document` tanto al modelo como a una nueva migración dedicada para soportar la generación de contratos PDF.

### 1.3. Creación de la migración para `kyc_profiles`
- **Archivos:** `database/migrations/2026_11_20_224840_create_kyc_profiles_table.php` y `app/Models/KycProfile.php`.
- **Estado:** ✅ Resuelto en commit `2b8db14`.
- **Detalle:** Se redactó la migración faltante estableciendo la clave foránea `user_id` con borrado en cascada, unicidad por usuario e índices correspondientes. En el modelo se configuró la relación inversa `user(): BelongsTo` y los casts de fechas.

### 1.4. Desacoplamiento de `DashboardController`
- **Archivos:** `app/Http/Controllers/DashboardController.php`, `AdminDashboardController.php`, `ClientDashboardController.php`, `DeveloperDashboardController.php`.
- **Estado:** ✅ Resuelto en commit `2b8db14`.
- **Detalle:** Se eliminó el monolito de más de 500 líneas en `DashboardController`. La lógica fue distribuida en tres controladores separados según el rol, dejando `DashboardController::index()` exclusivamente como un enrutador por rol.

### 1.5. Blindaje de seguridad y concurrencia en `EscrowController`
- **Archivos:** `app/Http/Controllers/EscrowController.php`.
- **Estado:** ✅ Resuelto en commits `109cbaf` y `2b8db14`.
- **Detalle:** Se implementó bloqueo pesimista (`lockForUpdate()`), validación de propiedad del proyecto mediante políticas de acceso, validación de membresía Pro y verificación estricta de estado `isPending()` para impedir la sobrefacturación o doble captura en hitos.

### 1.6. Limpieza de configuración en `config/services.php`
- **Archivos:** `config/services.php`.
- **Estado:** ✅ Resuelto en commit `109cbaf`.
- **Detalle:** Se removió la configuración huérfana de PayPal que causaba solapamientos con `config/paypal.php`.

---

## 2. Problemas de la auditoría anterior que SIGUEN pendientes o incompletos

### 2.1. Errores críticos en `NegotiationService.php` (Código inejecutable)
- **Archivo:** `app/Services/NegotiationService.php`
- **Severidad:** 🔴 Crítica
- **Problemas detectados:**
  1. **Clases no importadas:**
     - `BusinessLogicException` se invoca en las líneas 62, 66 y 107 sin estar declarada en los `use`. Al lanzarse, PHP intentará buscar `App\Services\BusinessLogicException`, arrojando un error fatal `Class not found`.
     - `ProjectSplit` se utiliza en las líneas 76 y 83 sin `use App\Models\ProjectSplit;`.
  2. **Inyección de dependencias inexistente:**
     - En la línea 114 se ejecuta:
       ```php
       $this->rejectOrphanMatchesAction->execute($match);
       ```
       La clase `NegotiationService` **no tiene constructor ni propiedad `$rejectOrphanMatchesAction`**, lo que disparará `Error: Attempt to read property "rejectOrphanMatchesAction" on null`.
  3. **Servicio huérfano:**
     - Ningún controlador, ruta o comando invoca a `NegotiationService`, permaneciendo como código muerto con fallos de compilación.

### 2.2. Migraciones pendientes en Base de Datos local
- **Severidad:** 🔴 Alta
- **Problema:** Al ejecutar `php artisan migrate:status`, se constata que **5 migraciones siguen sin ejecutarse**:
  - `2026_06_23_045719_create_match_messages_table`
  - `2026_11_08_152941_update_projects_status_enum`
  - `2026_11_12_160413_add_pro_ends_at_to_clients_and_squads_tables`
  - `2026_11_20_224840_create_kyc_profiles_table`
  - `2026_11_23_003700_add_legal_fields_to_clients_table`
- **Impacto:** Si la aplicación se corre sin migrar, cualquier consulta sobre KYC o sobre datos legales del cliente fallará con `Base table or view not found` o `Unknown column`.

### 2.3. Archivos basura versionados en la raíz del proyecto
- **Severidad:** 🟠 Media
- **Archivos:**
  - `bcrypt('password')])` (0 bytes)
  - `first()` (0 bytes)
  - `getContent()` (0 bytes)
  - `ledSquad'` (1,012 bytes - volcado accidental de consola)
- **Problema:** Están bajo seguimiento en Git (`git ls-files`). Deben removerse con `git rm` para limpiar el árbol del repositorio.

### 2.4. Conflicto de dependencias Tailwind CSS v3 vs v4 y CSS duplicado
- **Archivos:** `package.json`, `vite.config.js`, `resources/css/app.css`.
- **Severidad:** 🟠 Media
- **Problemas detectados:**
  1. En `package.json` coexisten `"@tailwindcss/vite": "^4.0.0"` y `"tailwindcss": "^3.2.1"`.
  2. `vite.config.js` no usa el plugin de v4; el proyecto está configurado para v3 mediante `postcss.config.js` y `tailwind.config.js`.
  3. En `resources/css/app.css` (líneas 1 a 6) se encuentran duplicadas exactamente las mismas directivas:
     ```css
     @tailwind base;
     @tailwind components;
     @tailwind utilities;
     @tailwind base;
     @tailwind components;
     @tailwind utilities;
     ```

### 2.5. Ausencia de inicialización automática de Wallet en Clientes
- **Archivos:** `app/Http/Controllers/Auth/RegisteredUserController.php`, `app/Http/Controllers/ClientController.php`, `database/seeders/DatabaseSeeder.php`.
- **Severidad:** 🟠 Media
- **Problema:** La relación `Client::wallet()` existe, pero nunca se crea el registro correspondiente en la tabla `wallets` cuando un cliente se registra o se crea en seeders. Al llamar a `EscrowController::fundMilestone()`, la validación falla con código HTTP 422: `wallet_not_found`.

### 2.6. Datos hardcodeados en Dashboards (Frontend & Backend)
- **Archivos:** `resources/js/Pages/Admin/Dashboard.vue`, `app/Http/Controllers/AdminDashboardController.php`, `resources/js/Pages/Developer/Dashboard.vue`.
- **Severidad:** 🟡 Baja
- **Problema:**
  - `AdminDashboardController::index()` devuelve `Inertia::render('Admin/Dashboard')` sin parámetros. El archivo `Admin/Dashboard.vue` muestra 100% datos ficticios estáticos.
  - `Developer/Dashboard.vue` mantiene las tareas (`tasks`) y métricas de ganancias (`stats`) fijas en el código de Vue sin conectar con datos reales.

---

## 3. Nuevos errores o inconsistencias introducidos en los últimos cambios

### 3.1. Rutas fantasma y métodos inexistentes en `ProjectController`
- **Archivo:** `routes/web.php` (Línea 114)
- **Severidad:** 🔴 Crítica
- **Problema:**
  ```php
  Route::resource('projects', ProjectController::class)->except(['show']);
  ```
  Esto expone automáticamente:
  1. `GET /projects/create` ➔ Apunta a `ProjectController@create`, el cual **no existe**. Lanza `BadMethodCallException`. Entra además en conflicto con `GET /client/projects/create`.
  2. `GET /projects/{project}/edit`, `PUT /projects/{project}`, `DELETE /projects/{project}` ➔ Apuntan a `edit`, `update`, `destroy`, métodos que **tampoco existen en el controlador**.
  3. `GET /projects` ➔ Apunta a `ProjectController@index`, el cual renderiza `Developer/MarketPlace` (pantalla pensada para programadores buscando trabajo, asignada aquí a la sesión de clientes).

### 3.2. Regresión: Reaparición del estado `'accepted'` en nuevos controladores
- **Archivos:**
  - `app/Http/Controllers/ClientDashboardController.php` (Línea 216)
  - `app/Http/Controllers/DeveloperDashboardController.php` (Línea 64)
  - `app/Http/Controllers/ProjectController.php` (Líneas 170 y 178)
- **Severidad:** 🔴 Alta
- **Problema:** En los commits recientes (`2b8db14`, `ab57626` y `bfb61ff`), se volvieron a incorporar filtros que buscan el estado `'accepted'`:
  ```php
  whereIn('status', [ProjectMatch::STATUS_CONTRACT_SIGNED, 'accepted'])
  ```
  Esto contradice la unificación realizada en los modelos (`Project`, `Squad`, `User`), reintroduciendo cadenas manuales no contempladas en las constantes oficiales de `ProjectMatch`.

### 3.3. Bloqueo al Cliente para ver sus propios proyectos en `ProjectController@show`
- **Archivo:** `app/Http/Controllers/ProjectController.php` (Líneas 291-303)
- **Severidad:** 🟠 Media
- **Problema:**
  ```php
  public function show(Request $request, Project$project): Response|RedirectResponse
  {
      $user =$request->user();

      if ($user->role?->name === 'client') {
          return redirect()->route('client.projects');
      }
  ...
  ```
  - Si el cliente dueño del proyecto visita `/projects/{id}`, es forzado a salir de la pantalla de detalle hacia la lista general.
  - Si un Administrador entra a `/projects/{id}`, se le muestra la vista `Developer/ProjectDetail`.
  - Existen faltas de formato de código en la firma: `Project$project` (sin espacio entre tipo y variable).

---

## 4. Plan de Acción Recomendado para el Equipo

1. **Reparar `routes/web.php` y `ProjectController.php`:**
   - Cambiar `Route::resource('projects', ...)` por la ruta puntual necesaria: `Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');`.
   - Limpiar la firma y la redirección en `ProjectController@show`.
2. **Reparar `NegotiationService.php`:**
   - Agregar `use App\Exceptions\BusinessLogicException;` y `use App\Models\ProjectSplit;`.
   - Inyectar `RejectOrphanMatchesAction` en el constructor de la clase.
3. **Ejecutar migraciones pendientes:**
   - Correr `php artisan migrate` en los entornos de staging/local.
4. **Remover archivos basura de la raíz:**
   - Ejecutar:
     ```bash
     git rm "bcrypt('password')])" "first()" "getContent()" "ledSquad'"
     git commit -m "chore: eliminar archivos basura en la raiz"
     ```
5. **Limpieza de dependencias Frontend:**
   - Desinstalar `@tailwindcss/vite` de `package.json`.
   - Eliminar las directivas duplicadas en `resources/css/app.css`.
6. **Unificar filtros de Match:**
   - Reemplazar `'accepted'` en `ClientDashboardController`, `DeveloperDashboardController` y `ProjectController` por la constante `ProjectMatch::STATUS_CONTRACT_SIGNED`.
7. **Creación de Wallet en Clientes:**
   - Asegurar que al momento del registro o creación de perfil de cliente se ejecute `$client->wallet()->create();`.
