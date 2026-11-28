# ESTADO TÉCNICO FINAL Y AUDITORÍA COMPARATIVA — GUAYABA

**Fecha de Evaluación:** 26 de noviembre de 2026  
**Modalidad:** Modo Estricto de Solo Lectura (Inspección estática y dinámica sin alteración de código)  
**Referencia Base:** `AUDITORIA_Y_HOJA_DE_RUTA.md` (25 de noviembre de 2026)  
**Entorno de Ejecución Verificado:** Laravel 11.x, Inertia.js (Vue 3), PHP 8.3+, Vite 8, SQLite / MySQL  

---

## 1. LO QUE YA ESTÁ LISTO

A continuación se detalla cada fallo, vista faltante, error fatal, servicio y circuito financiero que fue corregido y verificado en el código actual:

### 1.1. Sala de Negociación y Chat Integral (`Negotiation/Chat.vue`)
- **Estado Anterior:** Inexistente. Provocaba un Error 404 al intentar entrar a `/matches/{match}/chat`. Bloqueaba el 100% de las negociaciones de contratos.
- **Estado Actual (Listo):** Se creó e integró completamente el componente [resources/js/Pages/Negotiation/Chat.vue](file:///C:/laragon/www/guayaba/resources/js/Pages/Negotiation/Chat.vue) (372 líneas):
  - **Chat bidireccional:** Conectado a los endpoints `/api/matches/{match}/messages` con refresco automático (polling cada 4 segundos) mediante Axios y auto-scroll inteligente.
  - **Formulario de Términos:** Permite a Cliente y Líder de Squad pactar o contraofertar el `proposed_price` y los `proposed_duration_days`, enviando a `route('matches.proposeTerms', match.id)`.
  - **Distribución de Splits en Tiempo Real:** Interfaz reactiva donde el Líder del Squad asigna el porcentaje a cada miembro, con validación estricta de que la sumatoria sea exactamente 100%, conectado a `route('projects.splits.store', project.id)`.
  - **Firma Digital de Contrato:** Panel de estado de aceptación (Cliente y Líder) con botón de firma que invoca a `route('matches.approve', match.id)`.
  - **Banner de Cierre y Enlace Escrow:** Al firmar ambas partes (`status === 'contract_signed'`), se despliega de inmediato el banner con:
    1. Enlace directo para previsualizar/descargar el contrato PDF generado (`/storage/contratos/match_{id}_contrato.pdf`).
    2. Botón de acción para el Cliente: **"Depositar Anticipo 50% (Escrow) →"**, enlazado directamente a `route('milestones.checkout', initialMilestoneId)`.

### 1.2. Reparación Crítica de Errores Fatales en `NegotiationService.php`
- **Estado Anterior:** Faltaban las sentencias `use` para `BusinessLogicException` y `ProjectSplit`. Llamaba a `$this->rejectOrphanMatchesAction` sin inyección en constructor (causaba `Attempt to read property on null`). Leía atributos inexistentes en `User` (`nationality`, `address`, `id_document`) provocando excepciones fatales al generar el contrato.
- **Estado Actual (Listo):** En [app/Services/NegotiationService.php](file:///C:/laragon/www/guayaba/app/Services/NegotiationService.php):
  - Se importaron `App\Actions\RejectOrphanMatchesAction`, `App\Exceptions\BusinessLogicException`, `App\Models\ProjectSplit` y `App\Models\Milestone`.
  - Se inyectó `RejectOrphanMatchesAction` en el constructor de la clase (`public function __construct(protected RejectOrphanMatchesAction $rejectOrphanMatchesAction) {}`).
  - En `generateHybridContract`, los datos legales del líder técnico ahora se resuelven de forma segura mediante `$leaderKyc = $leader->kycProfile;`, con fallbacks por defecto (`Venezolana`, `Domicilio no especificado`, `No especificado`), eliminando los crashes de propiedades inexistentes.
  - El método `approveStep` ahora valida formalmente los términos, la suma y aceptación del 100% de los splits, la capacidad del escuadrón, descarta la competencia huérfana, genera el hito del 50% de anticipo (`Milestone::create`) y compila el contrato PDF sin errores.

### 1.3. Corrección de Permisos y Crash 403 en `ProjectSplitController.php`
- **Estado Anterior:** El controlador evaluaba `if ($project->squad_id !== $squad->id) abort(403);`. Dado que la columna `squad_id` no existe en la tabla `projects`, arrojaba siempre un error 403 Forbidden.
- **Estado Actual (Listo):** En [app/Http/Controllers/ProjectSplitController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/ProjectSplitController.php):
  - Se reemplazó la validación defectuosa por la relación real:  
    `$hasMatch = $squad && $project->matches()->where('squad_id', $squad->id)->exists();`
  - Se implementó la auto-aceptación del split para el propio líder (`status = 'accepted'` si `user_id === auth()->id()`).
  - Se añadió el método `acceptSplit` (`POST /projects/{project}/splits/accept`) para que los demás desarrolladores confirmen su participación.

### 1.4. Ruptura del Bucle Infinito en la Verificación KYC
- **Estado Anterior:** El webhook de Didit (`DiditController@webhook`) guardaba `$user->kyc_verified = true`, pero dejaba `$user->kyc_status = 'none'`. Dado que `SquadMemberController@accept` requería estrictamente `$user->kyc_status === 'verified'`, los desarrolladores quedaban en un bucle eterno.
- **Estado Actual (Listo):** En [app/Http/Controllers/DiditController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/DiditController.php) (líneas 92-94):
  - Se actualizan atómicamente ambos campos:
    ```php
    $user->kyc_verified = true;
    $user->kyc_status   = 'verified';
    $user->save();
    ```
  - Al completar la verificación Didit, el usuario es reconocido como verificado en todas las políticas y controladores del sistema.

### 1.5. Desbloqueo del Circuito Financiero de Escrow (Anticipo 50%)
- **Estado Anterior:** Las rutas `/milestones/{milestone}/checkout` y `/milestones/{milestone}/pay` tenían forzado el `middleware('pro')`, impidiendo que los clientes con plan esencial pagaran el anticipo obligatorio. Además, no existía enlace en la interfaz hacia el checkout.
- **Estado Actual (Listo):**
  - En [routes/web.php](file:///C:/laragon/www/guayaba/routes/web.php), se removió el middleware restrictivo `pro` de las rutas de pago y checkout de hitos.
  - [app/Policies/MilestonePolicy.php](file:///C:/laragon/www/guayaba/app/Policies/MilestonePolicy.php) solo valida que el usuario autenticado sea el cliente propietario del proyecto.
  - El checkout en [resources/js/Pages/Client/Checkout.vue](file:///C:/laragon/www/guayaba/resources/js/Pages/Client/Checkout.vue) está conectado con [app/Http/Controllers/EscrowController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/EscrowController.php), permitiendo crear la orden de PayPal (`payWithPayPal`), capturar el pago (`capturePayPalPayment`), cambiar el hito a `STATUS_FUNDED`, acreditar en custodia (`balance_held`) y avanzar el proyecto a `in_progress`.

### 1.6. Ciclo de Vida Completo de Hitos: Entrega y Dispersión de Fondos
- **Estado Anterior:** Ausencia total de endpoints para entregar trabajo, aprobar hitos y liberar fondos de Escrow.
- **Estado Actual (Listo):** En [app/Http/Controllers/MilestoneController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/MilestoneController.php) y [routes/web.php](file:///C:/laragon/www/guayaba/routes/web.php):
  - **Entrega de Hito:** Se implementó `POST /milestones/{milestone}/submit` (`MilestoneController@submit`), validando que el líder del squad entregue notas y URL del trabajo, pasando el hito a estado `in_review`.
  - **Aprobación y Dispersión Financiera:** Se implementó `POST /milestones/{milestone}/approve` (`MilestoneController@approve`), el cual descuenta el monto de `balance_held` de la billetera del Squad, distribuye atómicamente el dinero a `balance_available` de las billeteras individuales de cada desarrollador según su porcentaje en `ProjectSplit` (o 100% al líder si no hay splits), y marca el hito como `STATUS_COMPLETED`.

### 1.7. Soporte para Desarrolladores Independientes (Freelance sin Squad)
- **Estado Anterior:** Si un desarrollador independiente sin squad intentaba postular a un proyecto, recibía un error 403 (*"Solo el líder puede postular al equipo"*).
- **Estado Actual (Listo):** En [app/Http/Controllers/ProjectMatchController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/ProjectMatchController.php) (`apply`):
  - Si el usuario tiene KYC verificado y no pertenece a ningún squad, el sistema crea automáticamente un escuadrón unipersonal independiente (`$user->name . ' (Independiente)'`), asignándolo como líder, vinculando su billetera y permitiéndole postular al marketplace sin fricción ni errores 403.

### 1.8. Corrección de Migraciones y Suite de Pruebas Automatizadas
- **Estado Anterior:** 27 pruebas fallaban en `php artisan test` debido a la instrucción no compatible con SQLite `ALTER TABLE projects MODIFY COLUMN status ENUM(...)`.
- **Estado Actual (Listo):**
  - Se condicionó el driver en [database/migrations/2026_11_08_152941_update_projects_status_enum.php](file:///C:/laragon/www/guayaba/database/migrations/2026_11_08_152941_update_projects_status_enum.php) con `if (DB::getDriverName() === 'mysql')`.
  - Se protegió [database/migrations/2026_11_20_224840_create_kyc_profiles_table.php](file:///C:/laragon/www/guayaba/database/migrations/2026_11_20_224840_create_kyc_profiles_table.php) con `if (!Schema::hasTable('kyc_profiles'))`.
  - **Resultado actual de tests:** **28 de 28 pruebas pasadas (69 aserciones, 100% PASS, 0 fallos)** en SQLite en memoria.
  - **Build de frontend:** `npm run build` ejecutado exitosamente sin errores de compilación con Vite.

### 1.9. Limpieza del Repositorio
- Los 4 archivos residuales de consola en la raíz (`bcrypt('password')])`, `first()`, `getContent()`, `ledSquad'`) fueron eliminados del repositorio.

---

## 2. LO QUE TODAVÍA FALTA O SIGUE ROTO

A pesar de los grandes avances en el núcleo del negocio y la sala de negociación, se detectaron los siguientes puntos técnicos pendientes, vistas inexistentes y cables desconectados:

### 2.1. Vista Inexistente: `resources/js/Pages/Developer/ProjectDetail.vue` (Error 404 Activo)
- **Diagnóstico:** En [app/Http/Controllers/ProjectController.php](file:///C:/laragon/www/guayaba/app/Http/Controllers/ProjectController.php#L307), el método `show(Request $request, Project $project)` ejecuta:
  ```php
  return Inertia::render('Developer/ProjectDetail', [ ... ]);
  ```
  El archivo `resources/js/Pages/Developer/ProjectDetail.vue` **NO EXISTE** en el sistema de archivos.
- **Impacto:** En [resources/js/Components/Dashboards/ProjectCard.vue](file:///C:/laragon/www/guayaba/resources/js/Components/Dashboards/ProjectCard.vue#L38-L43), el botón `"Ver detalles →"` ahora tiene el enlace `<Link :href="route('projects.show', project.id)">`. Por lo tanto, cada vez que un Cliente desde su panel de proyectos ([Client/Projects.vue](file:///C:/laragon/www/guayaba/resources/js/Pages/Client/Projects.vue)) hace clic en "Ver detalles →", el navegador recibe un **Error 404 de Inertia** (`Page [Developer/ProjectDetail] not found`).

### 2.2. Vistas de Perfil de Cliente Inexistente y Datos Legales Faltantes
- **Diagnóstico:**
  - El archivo `resources/js/Pages/Client/Profile.vue` **NO EXISTE**.
  - En [routes/web.php](file:///C:/laragon/www/guayaba/routes/web.php), se configuró una redirección provisional:
    `Route::get('/client/profile', fn () => redirect()->route('profile.edit', ['tab' => 'info']))`.
  - Sin embargo, en [resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.vue](file:///C:/laragon/www/guayaba/resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.vue), **SOLO existen inputs para:** `name`, `last_name`, `email` y `profile_photo`.
  - **No existen campos para los datos de la tabla `clients`:** `company_name`, `industry`, `nationality`, `address`, `id_document`.
- **Impacto:** El cliente no tiene ninguna pantalla para guardar su razón social, documento de identidad (RIF/Cédula/NIF) ni dirección fiscal. Como consecuencia, al compilar el contrato PDF legal (`NegotiationService@generateHybridContract`), las cláusulas legales del cliente se llenan forzosamente con valores de relleno ("Domicilio no especificado", "No especificado"). Además, `ClientController@store` queda huérfano.

### 2.3. Ruta Rota en el Perfil Profesional del Desarrollador (`profile.update.stack`)
- **Diagnóstico:** En [resources/js/Pages/Profile/Partials/UpdateStackForm.vue](file:///C:/laragon/www/guayaba/resources/js/Pages/Profile/Partials/UpdateStackForm.vue#L19):
  ```javascript
  form.patch(route('profile.update.stack'), { ... });
  ```
  La ruta `profile.update.stack` **NO EXISTE** en `routes/web.php` (el backend centraliza estas actualizaciones en `profile.update`).
- **Impacto:** Si un desarrollador entra a su configuración de perfil profesional para editar su Biografía, Rol Principal o enlaces de GitHub/LinkedIn y pulsa guardar, la llamada falla en el navegador con un error de Ziggy (`Route [profile.update.stack] not found`).

### 2.4. Vistas Mockeadas y Huérfanas en el Frontend
- **`Client/ReviewContract.vue`:** Sigue presente como archivo muerto de 74 líneas con datos simulados de "Empresa Polar" y "DevBackend Team", no conectado a ningún controlador ni ruta.
- **`Client/Chat.vue` y `Developer/Chat.vue`:** Vistas estáticas con títulos de Admin y 3 mensajes de ejemplo cableados en código (`HOY 09:30`). No están conectadas a Reverb ni a los mensajes de la base de datos. Si un usuario entra a `/messages` sin tener ningún match activo, la redirección lo envía a estas pantallas estáticas sin utilidad real.

### 2.5. Interfaz Visual de Billetera y Solicitud de Retiros
- **Diagnóstico:** Si bien `MilestoneController@approve` dispersa los fondos de Escrow a la tabla `wallets` en la base de datos, **no existe en el frontend ninguna vista de Billetera (`Wallet/Index.vue`)** donde los miembros del squad o el cliente puedan consultar su saldo disponible (`balance_available`), saldo en custodia (`balance_held`), historial de transacciones o solicitar una transferencia/retiro a su cuenta bancaria o PayPal.

### 2.6. Servicio MySQL Local y Migraciones Físicas
- **Diagnóstico:** En el entorno local de Laragon, el servicio de base de datos MySQL se encuentra actualmente detenido (puerto 3306 cerrado).
- **Impacto:** La suite de pruebas corre exitosamente en SQLite en memoria, pero para que el entorno local de desarrollo levante contra MySQL, se debe encender el servicio MySQL en Laragon y asegurar que las últimas 5 migraciones (`match_messages`, `projects_status_enum`, `pro_ends_at`, `kyc_profiles`, `legal_fields_to_clients`) se encuentren ejecutadas en dicha base de datos.

### 2.7. Duplicidad de Dependencias Tailwind en `package.json`
- Coexisten `"@tailwindcss/vite": "^4.0.0"` y `"tailwindcss": "^3.2.1"`. Aunque el build pasa a través de PostCSS, esta mezcla debe limpiarse para evitar colisiones futuras en el bundle.

---

## 3. VERIFICACIÓN DEL FLUJO COMPLETO (DEMO)

### ¿Puede hoy mismo un Cliente y un Squad/Dev completar el ciclo de punta a punta?
> **RESPUESTA TÉCNICA:** **SÍ, ES TOTALMENTE VIABLE COMPLETAR LA DEMO DE PUNTA A PUNTA**, con una única advertencia operativa: **NO hacer clic en el botón "Ver detalles →" de la tarjeta de proyecto** para evitar el error 404 de `Developer/ProjectDetail.vue`.

A continuación, la evaluación paso a paso del User Journey en el código actual:

```mermaid
flowchart TD
    P1["1. Registro & KYC\n(Cliente & Squad/Dev)"] -->|✅ Funciona| P2["2. Publicación de Proyecto\n(Cliente vía IA en /client/projects/create)"]
    P2 -->|✅ Funciona| P3["3. Matchmaking\n(Postulación o Invitación en Marketplace)"]
    P3 -->|✅ Funciona| P4["4. Sala de Negociación\n(/matches/{match}/chat)\nPactar Precio, Plazo y Splits 100%"]
    P4 -->|✅ Funciona| P5["5. Firma Digital & PDF\n(Cliente y Líder firman -> Genera Contrato Legal)"]
    P5 -->|✅ Funciona| P6["6. Pago Anticipo Escrow 50%\n(Cliente paga vía PayPal en /milestones/{id}/checkout)"]
    P6 -->|✅ Funciona| P7["7. Entrega de Hito\n(Squad envía entregable -> status: in_review)"]
    P7 -->|✅ Funciona| P8["8. Aprobación y Dispersión\n(Cliente aprueba -> Escrow libera a billeteras de los Devs)"]
    
    style P1 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P2 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P3 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P4 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P5 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P6 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P7 fill:#d1fae5,stroke:#059669,stroke-width:2px;
    style P8 fill:#d1fae5,stroke:#059669,stroke-width:2px;
```

### Recorrido Paso a Paso del Ciclo Demo:

| Paso | Acción del Usuario | Estado | Comportamiento en el Código Actual |
| :--- | :--- | :---: | :--- |
| **1. Registro e Identidad** | Cliente y Dev se registran en `/register`. Dev pasa KYC. | **EXITOSO** | El webhook de Didit ahora actualiza `kyc_status = 'verified'` y `kyc_verified = true`. No hay bucle infinito. El desarrollador puede unirse a un squad o actuar como independiente. |
| **2. Creación de Proyecto** | Cliente publica requerimientos con IA en `/client/projects/create`. | **EXITOSO** | `ProjectController@store` crea el proyecto con estado `'open'`. La migración con soporte MySQL/SQLite evita cualquier incompatibilidad de ENUM. |
| **3. Matchmaking** | Squad postula desde `/developer/marketplace` o Cliente invita desde `/client/marketplace`. | **EXITOSO** | Si postula un dev solo con KYC, el backend le genera automáticamente su squad individual sin arrojar 403. Al aceptar la postulación/invitación en `/notifications`, se inicia la negociación y redirige de inmediato a `route('chat.view', $match->id)`. *(Nota: Evitar pulsar "Ver detalles →" en las tarjetas de proyecto para no activar el 404 de `Developer/ProjectDetail`).* |
| **4. Negociación y Splits** | Ambas partes interactúan en `/matches/{match}/chat`. | **EXITOSO** | La vista `Negotiation/Chat.vue` renderiza el chat en tiempo real. Proponen precio y días mediante `proposeTerms`. El líder asigna el 100% de los splits a su equipo mediante `saveSplits`. |
| **5. Firma de Contrato** | Cliente y Líder pulsan "Aceptar Términos y Firmar Contrato". | **EXITOSO** | `NegotiationService@approveStep` procesa la firma, valida splits, rechaza competidores huérfanos sin errores de null, genera el hito de anticipo del 50% y compila el PDF legal en `storage/app/public/contratos/`. En la pantalla se activa de inmediato el banner de Contrato Firmado con el botón hacia Escrow. |
| **6. Pago Anticipo Escrow** | Cliente pulsa "Depositar Anticipo 50% (Escrow) →". | **EXITOSO** | Se abre `/milestones/{milestone}/checkout` sin bloqueo del middleware Pro. El cliente procesa el pago vía PayPal (`payWithPayPal`), regresa a `paypal-success`, el dinero entra en custodia (`balance_held`) del squad y el proyecto pasa automáticamente a `in_progress`. |
| **7. Entrega de Hito** | Squad envía el entregable terminado. | **EXITOSO** | El endpoint `POST /milestones/{milestone}/submit` recibe la URL y notas de entrega, validando que el hito esté financiado y actualizándolo a `in_review`. |
| **8. Aprobación y Dispersión** | Cliente revisa y aprueba el hito. | **EXITOSO** | El endpoint `POST /milestones/{milestone}/approve` descuenta de `balance_held` del Squad, dispersa el dinero hacia el `balance_available` de cada programador según su porcentaje en `ProjectSplit` y marca el hito como `completed`. |

---

## 4. CUADRO RESUMEN DE ESTADO POR FASES DE LA HOJA DE RUTA

| Fase | Tarea de la Hoja de Ruta | Estado Actual | Observación Técnica |
| :---: | :--- | :---: | :--- |
| **1.1** | Corregir `NegotiationService.php` | **100% LISTO** | Inyección de dependencias, imports y datos KYC corregidos. |
| **1.2** | Corregir `ProjectSplitController.php` | **100% LISTO** | Consulta por relación `matches()` corregida; auto-aceptación del líder lista. |
| **1.3** | Unificar lógica KYC (`DiditController`) | **100% LISTO** | `kyc_status = 'verified'` sincronizado en webhook. |
| **1.4** | Compatibilidad migraciones y tests | **100% LISTO** | 28 tests pasando (100% verde) con driver condicional. |
| **1.5** | Limpieza de archivos basura en raíz | **100% LISTO** | Archivos accidentales eliminados. |
| **2.1** | Crear `Negotiation/Chat.vue` | **100% LISTO** | Chat, splits, propuesta de términos, firma y botón Escrow implementados. |
| **2.2** | Crear `Developer/ProjectDetail.vue` | ❌ **PENDIENTE** | Sigue faltando; provoca 404 al pulsar "Ver detalles →". |
| **2.3** | Crear `Client/Profile.vue` | ⚠️ **PARCIAL** | Redirige a `profile.edit`, pero no tiene campos para datos de empresa/fiscales. |
| **2.4** | Resolver `Membership/Index.vue` | **100% LISTO** | Redirige limpiamente a `client.pricing`. |
| **3.1** | Enlazar Checkout de Anticipo | **100% LISTO** | Botón directo visible en banner de contrato firmado en `Negotiation/Chat.vue`. |
| **3.2** | Ajustar regla Freemium en Escrow | **100% LISTO** | Removido `middleware('pro')` de checkout y pago de anticipo. |
| **3.3** | Ciclo de vida de Hitos (Submit/Approve) | **100% LISTO** | Endpoints creados y validados en `MilestoneController`. |
| **3.4** | Liberación y Dispersión de Fondos | **100% LISTO** | Transacción atómica de dispersión por splits completada en backend. |
| **4.1** | Soporte para Desarrollador Solo | **100% LISTO** | Generación automática de squad unipersonal en `ProjectMatchController@apply`. |
| **4.2** | Perfil Profesional Desarrollador | ⚠️ **PARCIAL** | Formulario existe en Vue pero llama a ruta inexistente `profile.update.stack`. |
| **5.1** | Conectar botón "Ver detalles →" | ⚠️ **PARCIAL** | Conectado con `<Link>`, pero la vista destino (`ProjectDetail.vue`) no existe. |
| **5.2** | Limpieza de `Client/ReviewContract.vue` | ❌ **PENDIENTE** | Archivo estático sin uso aún presente. |
| **5.3** | Unificar Tailwind en `package.json` | ❌ **PENDIENTE** | Coexisten v3 y v4; requiere consolidación. |
| **5.4** | Suite completa de pruebas en verde | **100% LISTO** | 28/28 tests pasando satisfactoriamente. |

---
*Informe técnico generado en C:/laragon/www/guayaba/ESTADO_FINAL_GUAYABA.md bajo Modo Estricto de Solo Lectura.*
