<?php

return [
    'duplicate_invite' => 'Ya existe una invitación pendiente',
    'no_self_invite' => 'No puedes invitarte a ti mismo',
    'support' => [
        'ticket_closed' => 'El administrador ha cerrado este ticket de soporte. Puedes limpiar el chat para iniciar uno nuevo.',
    ],
    'squads' => [
        'invitation_sent' => 'Invitación enviada exitosamente.',
        'invitation_invalid' => 'La invitación es inválida o ya expiró.',
        'wrong_account' => 'Estás usando una cuenta diferente a la de la invitación. Cierra sesión e intenta de nuevo.',
        'login_required' => 'Debes iniciar sesión con el correo invitado.',
        'welcome' => '¡Bienvenido al equipo!',
        'logo_updated' => 'Logo del equipo actualizado correctamente.',
        'invitation_declined' => 'Has rechazado la invitación del squad',
        'updated' => 'Información del escuadrón actualizada correctamente.',
        'only_leader_manage' => 'Acceso denegado. Solo el líder puede administrar este equipo.',
        'portfolio_added'    => 'Proyecto agregado al portafolio correctamente.',
        'portfolio_deleted'  => 'Proyecto eliminado del portafolio.',
        'portfolio_limit_esencial' => 'El Plan Esencial permite cargar máximo 1 proyecto en el portafolio. Actualiza al Plan Pro para agregar proyectos ilimitados.',
    ],
    'ai' => [
        'errors' => [
            'pro_plan_required' => 'Esta función es exclusiva para clientes con Plan Pro. Actualiza tu suscripción para usar el Arquitecto IA.',
            'connection_failed' => 'Falló la conexión con el servicio de Inteligencia Artificial.',
            'invalid_json' => 'La IA no generó un formato de respuesta válido.',
        ],
        'notices' => [
            'basic_tier_limit' => 'Estás usando el Asistente IA Básico. Mejora al Plan Pro para desbloquear el desglose de Características Core, Stack Tecnológico y publicación técnica completa.',
        ],
    ],
    'admin' => [
        'errors' => [
            'cannot_delete_self' => 'No puedes eliminar tu propia cuenta.',
            'user_has_active_commitments' => 'No se puede eliminar el usuario porque tiene proyectos, contratos o pagos en curso.',
            'squad_has_active_commitments' => 'No se puede eliminar el escuadrón porque tiene proyectos o contratos activos en curso.',
        ],
        'success' => [
            'user_created' => 'Usuario creado correctamente.',
            'user_updated' => 'Usuario actualizado correctamente.',
            'user_deleted' => 'Usuario eliminado correctamente.',
            'squad_created' => 'Escuadrón creado correctamente.',
            'squad_updated' => 'Escuadrón actualizado correctamente.',
            'squad_deleted' => 'Escuadrón eliminado correctamente.',
        ],
    ],
    'auth' => [
        'no_role' => 'No tienes un rol asignado para acceder a la plataforma.',
    ],
    'match' => [
        'errors' => [
            'unauthorized' => 'Solo el dueño del proyecto puede aceptar esta propuesta.',
            'already_processed' => 'Esta propuesta ya fue procesada anteriormente y no está pendiente.',
            'internal_error' => 'Hubo un error interno al procesar el match. Intenta de nuevo.',
            'not_a_leader' => 'Solo el líder puede postular al equipo.',
            'already_applied' => 'El squad ya está postulado a este proyecto.',
            'proposal_already_sent_by_squad' => 'Este escuadrón ya envió una propuesta para este proyecto. Ve a tus notificaciones para revisarla y aceptarla.',
            'invitation_already_sent' => 'Ya has enviado una invitación a este escuadrón para este proyecto.',
            'already_linked' => 'Este escuadrón ya se encuentra vinculado a este proyecto.',
            'insufficient_capacity' => 'Capacidad insuficiente. Este proyecto requiere :required puntos y tu squad solo tiene :available disponibles.',
        ],
        'success' => [
            'accepted' => '¡Match exitoso!',
            'rejected' => 'Propuesta rechazada exitosamente.',
            'applied' => 'Postulación enviada, el cliente evaluará el perfil de tu equipo',
            'invited'  => 'Invitación enviada al escuadrón exitosamente.',
            'negotiation_started' => 'Negociación iniciada. Tiene 24 hrs para aceptar.',
        ],
    ],
    'membership' => [
        'success' => [
            'client_upgraded' => '¡Felicidades! Tu cuenta ha sido actualizada al Plan Pro. Ahora tienes acceso a proyectos con NDA, portafolios completos, chat directo y Escrow.',
            'squad_upgraded' => '¡Tu Squad ahora es PRO! Disfruta de posicionamiento prioritario en el catálogo y navegación 100% libre de anuncios.',
            'client_downgraded' => 'Tu suscripción ha vuelto al Plan Esencial.',
            'squad_downgraded' => 'La membresía del escuadrón ha regresado al Plan Esencial.',
            'client_restored'   => '¡Tu Plan Pro ha sido reactivado sin costo adicional! Tienes cobertura vigente hasta el :date.',
            'squad_restored'    => '¡El Plan Pro de tu escuadrón ha sido reactivado sin costo hasta el :date!',
        ],
        'errors' => [
            'incomplete_client_profile' => 'Debes completar los datos de tu perfil de cliente antes de activar el Plan Pro.',
            'client_already_pro' => 'Tu cuenta de cliente ya cuenta con el Plan Pro activo.',
            'client_already_essential' => 'Actualmente ya te encuentras en el Plan Esencial.',
            'only_leader_can_upgrade' => 'Solo el líder del escuadrón puede gestionar o mejorar la membresía del equipo.',
            'only_leader_can_downgrade' => 'Solo el líder del escuadrón puede cancelar la membresía del equipo.',
            'squad_already_pro' => 'Tu escuadrón ya cuenta con el Plan Pro activo.',
            'squad_already_essential' => 'Tu escuadrón ya se encuentra en el Plan Esencial.',
            'role_not_supported' => 'Tu rol de usuario no admite planes de membresía.',
            'chat_requires_pro' => 'La comunicación directa en tiempo real es un beneficio exclusivo del Plan Pro.',
            'escrow_requires_pro' => 'El sistema de pagos protegidos (Escrow) requiere tener activo el Plan Pro.',
        ],
    ],
    'escrow' => [
        'success' => [
            'milestone_funded' => 'El hito ha sido financiado en custodia exitosamente.',
            'paypal_completed' => '¡Pago procesado con éxito! Se han depositado $:amount USD en garantía para tu hito.',
        ],
        'errors' => [
            'already_funded' => 'Este hito ya fue financiado anteriormente y no requiere un nuevo pago.',
            'unauthorized' => 'No tienes permisos para gestionar el pago de este hito.',
            'wallet_not_found' => 'No se encontraron las billeteras asociadas para procesar la transacción.',
            'insufficient_funds'=> 'Fondos insuficientes en tu billetera disponible.',
            'processing_error' => 'Ocurrió un error al procesar los fondos en garantía.',
            'order_creation_failed' => 'No se pudo generar la orden de pago con PayPal.',
            'internal_error_after_payment' => 'El pago fue recibido, pero ocurrió un error al actualizar el registro. Contacta a soporte.',
            'payment_not_completed' => 'El pago en PayPal no pudo ser completado.',
            'payment_cancelled' => 'Has cancelado el proceso de pago en PayPal.',
        ],
    ],
    'project' => [
        'success' => [
            'created' => '¡Proyecto y tecnologías guardadas exitosamente en la base de datos!',
        ],
        'errors' => [
            'corrupt_client_profile' => 'Tu perfil de cliente está incompleto o corrupto. Contacta a soporte.',
        ],
        'fallbacks' => [
            'unspecified'        => 'No especificado',
            'no_objective'       => 'Sin objetivo definido',
            'no_requirements'    => 'Sin requisitos detallados',
            'to_be_agreed'       => 'A convenir',
            'independent_client' => 'Cliente independiente',
            'anonymous'          => 'Anónimo',
            'default_industry'   => 'Tecnología',
            'no_squad'           => 'Sin squad',
            'untitled_project'   => 'Proyecto sin título',
            'no_name'            => 'Sin nombre',
            'untitled_milestone' => 'Hito sin título',
            'no_description'     => 'Sin descripción registrada.',
            'tbd'                => 'Por definir',
            'unassigned_client'  => 'Cliente no asignado',
            'unassigned'         => 'Sin asignar',
            'unknown'            => 'Desconocido',
        ],
        'roles' => [
            'tech_leader' => 'LÍDER TÉCNICO',
            'member'      => 'MIEMBRO',
        ],

        'freemium' => [
            'protected_requirements' => 'Detalle técnico protegido. El cliente se encuentra en el Plan Esencial.',
        ],
    ],
    'pro_middleware' => [
        'api_forbidden' => 'Esta función es exclusiva del Plan Pro. ¡Actualiza tu cuenta para desbloquearla!',
        'web_forbidden' => 'Debes contar con el Plan Pro activo para acceder a esta función.',
    ],
    'notifications' => [
        'admin_pro_subscription' => [
            'title'   => 'Nueva Suscripción Plan Pro',
            'message' => ':entity ha actualizado su membresía al Plan Pro (Ref: :reference).',
        ],
        'admin_milestone_funded' => [
            'title'   => 'Fondos Depositados en Proyecto: :project',
            'message' => 'Se han retenido $:amount USD en garantía para el hito ":milestone" del proyecto ":project".',
        ],
        'admin_support_ticket' => [
            'title'   => 'Nuevo Ticket de Soporte',
            'message' => 'Se ha registrado el ticket #:ticket_id con el asunto ":subject".',
        ],
        'admin_support_ticket_pro' => [
            'title'   => 'Ticket Prioritario (Plan Pro)',
            'message' => 'Atención prioritaria 24/7 requerida en el ticket #:ticket_id: ":subject".',
        ],
        'all_read' => 'Todas las notificaciones han sido marcadas como leídas.',
        'squad_invitation' => [
            'title' => 'Invitación a Squad',
            'message' => ':inviter te ha invitado a unirte al squad ":squad".',
        ],
        'squad_invited' => [
            'title' => 'Invitación de Cliente',
            'message' => 'Un cliente ha invitado a tu escuadrón a participar en su proyecto ":project".'
        ],
        'invitation_accepted' => [
            'title' => 'Invitación Aceptada',
            'message' => 'El escuadrón :squad ha aceptado tu invitación para el proyecto.',
        ],
        'invitation_rejected' => [
            'title' => 'Invitación Rechazada',
            'message' => 'El escuadrón :squad ha declinado tu invitación para el proyecto.',
        ],
        
        'kyc_rejected' => [
            'title' => 'Verificación Rechazada',
            'message' => 'Tu proceso de KYC no fue aprobado. Motivo: :reason',
        ],
        'kyc_approved' => [
            'title' => '¡Identidad Verificada!',
            'message' => 'Tu proceso de KYC ha sido aprobado.',
        ],
        'project_apply' => [
            'title' => 'Nueva propuesta recibida',
            'message' => 'El escuadrón :squad ha mostrado interés en tu proyecto ":project".',
        ],
        'match_accepted' => [
            'title' => '¡Propuesta Aceptada!',
            'message' => 'El cliente :client ha aceptado la propuesta de :squad para el proyecto :project. ¡Entren a negociar los términos!',
        ],
        'match_rejected' => [
            'title' => 'Propuesta Rechazada',
            'message' => 'Tu Squad no fue seleccionado para el proyecto ":project".',
        ],
        'squad_invitation_rejected' => [
            'title' => 'Invitación Rechazada',
            'message' => 'El desarrollador :user ha rechazado tu invitación para unirse al squad ":squad".',
        ],
        'squad_member_expelled' => [
            'title' => 'Salida del Escuadrón',
            'message' => 'Has sido retirado del squad ":squad" por el líder del equipo.',
        ],
        
        'squad_invitation_accepted' => [
            'title' => 'Nuevo Miembro en el Equipo',
            'message' => 'El desarrollador :user ha aceptado tu invitación y ya forma parte de ":squad".',
        ],
    ],
    'negotiation' => [
        'errors' => [
            'invalid_role' => 'Rol inválido para la negociación. Se esperaba "client" o "squad".',
            'missing_terms' => 'No se puede aceptar el contrato. Aún no hay precio ni tiempo de entrega definidos.',
        ],
        'success' => [
            'step_approved' => 'Aprobación registrada. El contrato se sellará cuando ambas partes confirmen.',
        ],
        'milestones' => [
            'initial_deposit_title' => 'Anticipo Inicial (50%)',
        ],
        
    ],
    'milestones' => [
        'errors' => [
            'no_active_contract' => 'No existe un contrato firmado y activo para este proyecto.',
            'limit_exceeded' => 'Límite excedido. Solo puedes asignar hasta :available USD para los objetivos restantes.',
        ],
        'success' => [
            'created' => 'Objetivo creado exitosamente.',
        ],
    ],
    'chat' => [
        'new_message_in' => 'Nuevo mensaje en :context',
        'new_message_from' => 'Nuevo mensaje de :sender',
    ],
    'reviews' => [
        'created' => 'Reseña registrada correctamente.',
        'cannot_self'   => 'No puedes realizar una reseña de tu perfil.',
    ],
    'skills' => [
        'available' => 'Habilidad técnica disponible en el catálogo.',
    ],
    'project_skills' => [
        'attached'  => 'Habilidad asociada al proyecto correctamente.',
        'detached'  => 'Habilidad removida del proyecto correctamente.',
        'not_found' => 'La habilidad indicada no está asociada a este proyecto.',
    ],
    'profile' => [
        'active_commitments_error' => 'No puedes eliminar tu cuenta mientras tengas proyectos, contratos o pagos en curso.',
    ]
];