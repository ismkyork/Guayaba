# AUDITORÍA TÉCNICA INTEGRAL Y HOJA DE RUTA DE PROCESOS - GUAYABA

**Fecha de Auditoría:** 25 de noviembre de 2026  
**Entorno de Evaluación:** Laravel 11.x, Inertia.js (Vue 3), PHP 8.2+, MySQL / SQLite  
**Objetivo:** Diagnóstico integral de flujos de negocio (Cliente, Squad, Desarrollador), verificación del sistema de match, detección de colisiones, errores fatales (crashes), vistas inexistentes y definición de la ruta de uso paso a paso de la plataforma.

---

## 1. RESUMEN EJECUTIVO Y DIAGNÓSTICO GENERAL

El proyecto **Guayaba** cuenta con una base sólida en cuanto a diseño visual, componentes reutilizables, integración preliminar con pasarelas (PayPal), inteligencia artificial (Gemini) y verificación de identidad (Didit).

Sin embargo, tras auditar minuciosamente cada ruta, controlador, migración, modelo y componente Vue, la conclusión técnica es determinante:

> [!CAUTION]
> **El ciclo de vida operativo de la plataforma está bloqueado en puntos intermedios críticos.**  
> Ningún usuario (sea Cliente, Líder de Squad o Desarrollador) puede completar el ciclo de negocio en el entorno actual. La aplicación sufre de **5 vistas Inertia inexistentes (Error 404)**, **2 errores fatales de PHP** en la negociación y contratos, **una condición de bloqueo infinito en la verificación KYC**, **cero interfaz para la distribución de pagos (Splits)** y **la ausencia total de endpoints para entrega y liberación de fondos en Escrow**.

---

## 2. RUTA DETALLADA DEL PROCESO DE USO (USER JOURNEY IDEAL)

A continuación se detalla la ruta cronológica y funcional según las reglas del negocio de Guayaba:

```mermaid
flowchart TD
    subgraph S1["1. ONBOARDING & IDENTIDAD"]
        A1["Registro de Usuario\n(Cliente o Squad Member)"] --> A2{"¿Rol?"}
        A2 -->|Cliente| A3["Perfil Cliente + Wallet creada\n(Free o Suscripción Pro)"]
        A2 -->|Programador| A4["Verificación KYC (Didit)\n(kyc_status = verified)"]
        A4 --> A5{"¿Lidera Squad o Miembro?"}
        A5 -->|Crea Squad| A6["Registro de Squad\nInvita miembros por email"]
        A5 -->|Miembro| A7["Acepta invitación a Squad"]
    end

    subgraph S2["2. PUBLICACIÓN & MATCHMAKING"]
        A3 --> B1["Cliente redacta idea de proyecto"]
        B1 --> B2["Arquitecto IA genera requerimientos,\ncomplejidad y presupuesto"]
        B2 --> B3["Publicación de Proyecto (open)"]
        B3 --> B4{"Canal de Match"}
        A6 --> B5["Squad explora Marketplace"]
        B5 -->|Postulación| B6["Squad aplica a Proyecto\n(status: pending)"]
        B4 -->|Invitación Directa| B7["Cliente invita a Squad desde catálogo\n(status: invited_by_client)"]
        B6 --> B8["Cliente acepta postulación"]
        B7 --> B9["Squad acepta invitación"]
    end

    subgraph S3["3. NEGOCIACIÓN & FIRMA LEGAL"]
        B8 & B9 --> C1["Inicio de Negociación\n(status: in_negotiation / 24h timer)"]
        C1 --> C2["Sala de Negociación (Chat en vivo Reverb)"]
        C2 --> C3["Pactar Términos Finales:\nPrecio Definitivo y Días de Entrega"]
        C2 --> C4["Líder distribuye Splits (100%)\nentre miembros del equipo"]
        C4 --> C5["Miembros del Squad aceptan su %"]
        C3 & C5 --> C6["Cliente y Squad aprueban términos"]
        C6 --> C7["Generación de Contrato Híbrido PDF\n(status: contract_signed)"]
    end

    subgraph S4["4. ESCROW, EJECUCIÓN & DISTRIBUCIÓN"]
        C7 --> D1["Creación automática de Hito Anticipo 50%"]
        D1 --> D2["Cliente paga Anticipo vía PayPal / Wallet"]
        D2 --> D3["Fondos bloqueados en Escrow (balance_held)\nProyecto pasa a 'in_progress'"]
        D3 --> D4["Definición de Hitos de entrega restantes"]
        D4 --> D5["Squad entrega trabajo de Hito\n(status: in_review)"]
        D5 --> D6["Cliente revisa y aprueba entrega"]
        D6 --> D7["Liberación de Fondos Escrow:\nbalance_held ➔ balance_available\nDispersión a billeteras de cada Dev según Split"]
        D7 --> D8["Fin del Proyecto ➔ Calificación de Reputación"]
    end
```

---

## 3. EVALUACIÓN RIGUROSA DEL FLUJO DEL CLIENTE

### ¿El flujo del Cliente está correcto y puede hacer Match?
**Respuesta:** **NO.** Puede registrarse y publicar el proyecto con IA, pero queda completamente bloqueado al intentar negociar, ver los detalles de sus proyectos o pagar los hitos.

### Paso a paso del Cliente y puntos de quiebre:

| Paso | Acción del Cliente | Estado Técnico | Detalle del Problema |
| :--- | :--- | :--- | :--- |
| **1. Registro** | Se registra como Cliente en `/register` | ✅ Funciona | Crea registro `users`, `clients` y `wallets` con saldo en 0. |
| **2. Perfil** | Ingresa a `/client/profile` para completar datos | 💥 **CRASHEA (404)** | `ClientController@edit` solicita la vista `Client/Profile.vue`, la cual **NO existe**. |
| **3. Crear Proyecto** | Usa el generador IA en `/client/projects/create` | ⚠️ Inconsistencia | La IA y la vista funcionan. Sin embargo, si guarda como `'draft'`, falla si la migración de ENUM no ha corrido en base de datos. |
| **4. Ver Detalle** | Entra al proyecto desde su lista o dashboard | 💥 **CRASHEA (404)** | `ProjectController@show` renderiza `Developer/ProjectDetail.vue` (la cual **NO existe**). Además en `ProjectCard.vue` el botón "Ver detalles →" es estático y no tiene enlace. |
| **5. Invitar Squad** | Busca en `/client/marketplace` y pulsa "Contratar" | ✅ Funciona | Crea el match con estado `invited_by_client` y emite notificación. |
| **6. Aceptar Squad** | Ve la postulación de un squad en `/notifications` y pulsa "Aceptar Propuesta" | ✅ Funciona en Backend | `ProjectMatchController@accept` pasa el estado a `in_negotiation` y el proyecto a `matched`. |
| **7. Negociar Términos** | Hace clic en "Ir a la Negociación →" | 💥 **CRASHEA (404)** | La ruta `/matches/{match}/chat` apunta a `Inertia::render('Negotiation/Chat')`, archivo que **NO existe en el frontend**. |
| **8. Ajustar Precio/Tiempo** | Desea contraofertar o acordar precio final | ❌ Inexistente | No existe ruta, controlador ni formulario para `proposed_price` ni `proposed_duration_days`. `NegotiationService@proposeTerms` está huérfano. |
| **9. Firmar Contrato** | Intenta aprobar la negociación | 💥 **CRASHEA (Fatal Error)** | `NegotiationService@approveStep` arroja error porque faltan términos, faltan los splits y la propiedad `$this->rejectOrphanMatchesAction` es nula. |
| **10. Pago Escrow** | Requiere pagar el anticipo del 50% | ❌ Desconectado / Bloqueado | No existe botón en el dashboard hacia `/milestones/{milestone}/checkout`. Además, la ruta exige middleware `pro`, impidiendo pagar a clientes esenciales. |
| **11. Aprobar Entrega** | Recibe el trabajo final y quiere liberar el dinero | ❌ Inexistente | No hay botones, rutas ni controladores para aprobar hitos o liberar fondos retenidos en Escrow. |

---

## 4. EVALUACIÓN RIGUROSA DEL FLUJO DEL SQUAD Y DEL PROGRAMADOR (DEV)

### ¿El Squad y el Desarrollador tienen todos sus procesos correctos?
**Respuesta:** **NO.** El squad puede crearse y postular, pero los desarrolladores invitados caen en un bucle de KYC, los splits de ganancias son inejecutables y los programadores individuales (solos) no tienen ningún flujo para trabajar.

### Análisis del Squad (Equipo y Líder):

| Proceso | Estado | Descripción del Fallo / Conflicto |
| :--- | :--- | :--- |
| **Crear Squad** | ⚠️ Condicionado | Requiere `$user->kyc_verified == true`. Si el líder pasó Didit, funciona. |
| **Invitar Desarrolladores** | 💥 **Bucle Infinito KYC** | El líder invita a un dev por correo. Cuando el dev intenta unirse (`SquadMemberController@accept`), el sistema evalúa `if ($user->kyc_status !== 'verified')`. Sin embargo, el webhook de Didit (`DiditController@webhook`) guarda `kyc_verified = true`, pero **deja `kyc_status = 'none'`**. El desarrollador queda atrapado para siempre en la pantalla de verificación. |
| **Postulación en Marketplace** | ✅ Funciona | El líder puede postular su squad a proyectos abiertos desde `/developer/marketplace` si tiene capacidad disponible. |
| **Aceptar Invitación de Cliente** | 💥 **CRASHEA (404)** | Al aceptar la invitación del cliente, redirige a `route('chat.view', $match->id)`, el cual intenta cargar `Negotiation/Chat.vue` (inexistente). |
| **Distribución de Ganancias (Splits)** | 💥 **Error 403 Forbidden** | `ProjectSplitController@proposeSplits` valida: `if ($project->squad_id !== $squad->id) abort(403);`. La columna `squad_id` **NO existe en la tabla `projects`** (es `null`), arrojando siempre un 403. Además, **no existe ninguna vista ni componente en Vue** que invoque esta función. |
| **Firma de Contrato** | 💥 **Error Fatal PHP** | Al aprobar el contrato, `NegotiationService` intenta ejecutar `$this->rejectOrphanMatchesAction->execute()`, arrojando `Error: Attempt to read property on null`. |
| **Cobro y Retiro de Billetera** | ❌ Incompleto | Cuando entra dinero por PayPal, se acredita a `balance_held` de la billetera del squad. Nunca existe la transferencia a `balance_available`, ni la dispersión a las billeteras de los miembros, ni método de retiro bancario. |

### Análisis del Desarrollador Solo (Freelance independiente sin Squad):

> [!WARNING]
> **El Desarrollador Independiente está completamente marginado del sistema.**  
> - Si un desarrollador sin squad va a `/developer/marketplace` y pulsa "Postular", el sistema ejecuta:  
>   `$squad = $request->user()->ledSquad; if (!$squad) abort(403);`  
>   Arrojando un error 403: *"Solo el líder puede postular al equipo"*.  
> - No existe ninguna modalidad para que un cliente contrate a un desarrollador individual, ni para que un desarrollador individual postule sin crear un Squad de 1 persona.  
> - La tabla `developer_profiles` (bio, portfolio, github, linkedin) no tiene ninguna vista de edición en el frontend.

---

## 5. LISTA NEGRA: PROCESOS QUE CRASHEAN, CHOCAN O ESTÁN ROTOS

### A. Vistas Inertia Faltantes (Crashes Inmediatos 404 en el Navegador)
1. **`resources/js/Pages/Negotiation/Chat.vue`**: Invocado en `ProjectMatchController@viewChat` (`/matches/{match}/chat`). Bloquea el 100% de las negociaciones de contratos entre clientes y squads.
2. **`resources/js/Pages/Developer/ProjectDetail.vue`**: Invocado en `ProjectController@show` (`/projects/{project}`). Bloquea la visualización de detalles de cualquier proyecto.
3. **`resources/js/Pages/Client/Profile.vue`**: Invocado en `ClientController@edit` (`/client/profile`). Bloquea la edición de perfil del cliente.
4. **`resources/js/Pages/Membership/Index.vue`**: Invocado en `MembershipController@index` (`/membership`). Bloquea la administración de membresías.
5. **`resources/js/Pages/Messages/Index.vue`**: Invocado en `MessagesController@index`.

---

### B. Errores Fatales de PHP y Excepciones de Backend
1. **Fatal Error en `app/Services/NegotiationService.php`**:
   - `BusinessLogicException` y `ProjectSplit` no están importados con `use`.
   - La propiedad `$rejectOrphanMatchesAction` se llama en la línea 114 pero la clase no tiene constructor ni inyección de dependencias. Al firmar un contrato, PHP detiene la ejecución con error crítico.
2. **Crash 403 en `app/Http/Controllers/ProjectSplitController.php` (Línea 26)**:
   - `$project->squad_id` es referenciado directamente. La columna `squad_id` no existe en la tabla `projects` (la relación se da a través de `project_matches`). Ningún líder de equipo puede configurar la división de pagos.
3. **Propiedades inexistentes de `User` en `NegotiationService@generateHybridContract`**:
   - Se intenta leer `$match->squad->leader->nationality`, `address`, `id_document`. Dichas columnas no existen en la tabla `users` ni en `developer_profiles` (solo están en `clients` y `kyc_profiles`).
4. **Desconexión entre `DiditController` y `SquadMemberController` (Bucle KYC)**:
   - `DiditController@webhook` actualiza únicamente `kyc_verified = true`, pero deja `kyc_status = 'none'`.
   - `SquadMemberController@accept` verifica estrictamente `if ($user->kyc_status !== 'verified')`. Los usuarios verificados no pueden aceptar invitaciones.

---

### C. Incompatibilidad de Base de Datos y Suite de Pruebas
1. **Fallo en 27 pruebas automáticas (`php artisan test`)**:
   - La migración `database/migrations/2026_11_08_152941_update_projects_status_enum.php` ejecuta código SQL crudo para MySQL:  
     `ALTER TABLE projects MODIFY COLUMN status ENUM(...);`
   - SQLite (usado en tests en memoria) no soporta la cláusula `MODIFY COLUMN`, haciendo que toda la suite de pruebas falle al levantar las migraciones.
2. **5 Migraciones pendientes en base de datos local**:
   - `2026_06_23_045719_create_match_messages_table`
   - `2026_11_08_152941_update_projects_status_enum`
   - `2026_11_12_160413_add_pro_ends_at_to_clients_and_squads_tables`
   - `2026_11_20_224840_create_kyc_profiles_table`
   - `2026_11_23_003700_add_legal_fields_to_clients_table`

---

### D. Componentes Huérfanos, Mocks y Cables Desconectados en Frontend
1. **`Client/ReviewContract.vue`**: Archivo con datos simulados y estáticos de "Empresa Polar" y "DevBackend Team". No está conectado a ningún controlador ni ruta.
2. **`Client/Chat.vue` y `Developer/Chat.vue`**: Vistas estáticas con títulos de "Admin" y mensajes simulados (`HOY 09:30`). No se conectan a `MatchChatController`, Reverb ni WebSockets.
3. **`ProjectCard.vue` (Botón Huérfano)**: El botón "Ver detalles →" es una etiqueta `<button>` sin directiva `@click` ni componente `<Link>`.
4. **Checkout de Escrow sin acceso**: `/milestones/{milestone}/checkout` no tiene ningún botón que conduzca hacia él en el flujo de usuario.
5. **Membresía Pro bloqueante para Escrow básico**: Si un cliente Essential tiene un proyecto matched, no puede pagar el anticipo inicial obligatorio de 50% porque la ruta tiene `middleware('pro')`.

---

### E. Archivos Basura en el Repositorio
Se encuentran 4 archivos accidentales generados por consola en la raíz del proyecto:
- `bcrypt('password')])`
- `first()`
- `getContent()`
- `ledSquad'`

---

## 6. HOJA DE RUTA Y PLAN DE ACCIÓN PARA RESOLVER EL PROYECTO

Para llevar la plataforma a un estado 100% funcional y operable, se recomienda ejecutar el trabajo en las siguientes 5 fases estrictas:

### FASE 1: Desbloqueo Crítico y Reparación de Errores Fatales
- [ ] **1.1.** Corregir `NegotiationService.php`:
  - Importar `BusinessLogicException` y `ProjectSplit`.
  - Inyectar `RejectOrphanMatchesAction` en el constructor.
  - Mapear los datos del líder del squad desde su perfil KYC en lugar de propiedades directas de `User`.
- [ ] **1.2.** Corregir `ProjectSplitController.php`:
  - Validar la relación a través de `project->matches()->where('squad_id', $squad->id)`.
- [ ] **1.3.** Unificar la lógica de KYC:
  - En `DiditController@webhook`, actualizar tanto `kyc_verified = true` como `kyc_status = 'verified'`.
- [ ] **1.4.** Compatibilidad de Migraciones y Tests:
  - Modificar la migración del ENUM de proyectos para que valide el driver (`if (DB::getDriverName() === 'mysql')`) y no rompa SQLite.
  - Ejecutar `php artisan migrate`.
- [ ] **1.5.** Limpieza de repositorio:
  - Eliminar los archivos basura de consola (`git rm`).

---

### FASE 2: Creación de Vistas Faltantes y Sala de Negociación
- [ ] **2.1. Crear `resources/js/Pages/Negotiation/Chat.vue`**:
  - Chat en tiempo real conectado con Reverb (`MatchChatController`).
  - Panel lateral con los términos del contrato: Precio Acordado y Días de Entrega.
  - Formulario para que el cliente o squad propongan términos (`proposeTerms`).
  - Modal o tabla para que el Squad distribuya los Splits del equipo (100%).
  - Botón de aprobación y firma digital para ambas partes.
- [ ] **2.2. Crear `resources/js/Pages/Developer/ProjectDetail.vue`**:
  - Vista completa con requisitos del proyecto, tecnologías requeridas y botón de postulación.
- [ ] **2.3. Crear `resources/js/Pages/Client/Profile.vue`**:
  - Formulario para editar datos de empresa, nacionalidad, dirección y documento de identidad (necesarios para el contrato).
- [ ] **2.4. Resolver `Membership/Index.vue`**:
  - Redirigir la ruta `/membership` a `client.pricing` o crear la vista unificada.

---

### FASE 3: Circuito Financiero Completo de Escrow e Hitos
- [ ] **3.1. Enlazar el Checkout de Anticipo**:
  - Tras firmarse el contrato, mostrar un banner o botón visible en el dashboard y proyecto del cliente: *"Pagar Anticipo del 50% ($XXX USD)"* que dirija a `/milestones/{milestone}/checkout`.
- [ ] **3.2. Ajustar regla Freemium en Escrow**:
  - Permitir el pago del anticipo inicial del contrato sin forzar Plan Pro, o definir claramente el upsell en la firma.
- [ ] **3.3. Ciclo de Vida del Hito**:
  - Crear endpoint y botón para el Squad: `POST /milestones/{milestone}/submit` (Cambia hito a `in_review` y adjunta entregable/enlace).
  - Crear endpoint y botón para el Cliente: `POST /milestones/{milestone}/approve` (Cambia hito a `completed`).
- [ ] **3.4. Liberación y Dispersión de Fondos**:
  - Al aprobar el hito: descontar de `balance_held` del Squad, transferir a `balance_available` y acreditar a cada programador según su porcentaje en `ProjectSplit`.

---

### FASE 4: Flujo del Programador Individual y Perfil Profesional
- [ ] **4.1. Definir la regla de negocio para Desarrolladores Solos**:
  - *Opción A:* Permitir que un desarrollador postule individualmente creando un squad unipersonal automático tras verificar KYC.
  - *Opción B:* Permitir postulaciones de desarrolladores sin squad en proyectos de complejidad baja.
- [ ] **4.2. Vista de Portafolio del Desarrollador**:
  - Conectar la tabla `developer_profiles` a una pantalla de configuración donde el programador cargue sus repositorios, bio y enlaces.

---

### FASE 5: Pulido de Interfaz y Validación Integral
- [ ] **5.1.** Conectar el botón "Ver detalles →" en `ProjectCard.vue`.
- [ ] **5.2.** Eliminar el archivo huérfano `Client/ReviewContract.vue` o integrarlo como visor del PDF generado.
- [ ] **5.3.** Resolver el conflicto de `@tailwindcss/vite` v4 vs `tailwindcss` v3 en `package.json` y remover las directivas duplicadas en `app.css`.
- [ ] **5.4.** Ejecutar la suite completa de pruebas unitarias y de integración (`php artisan test`) garantizando 100% de aserciones en verde.

---
*Fin del informe de auditoría.*
