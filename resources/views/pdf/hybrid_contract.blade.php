<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; line-height: 1.6; text-align: justify; color: #333; }
        h1 { text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        h2 { text-align: center; font-size: 12px; font-weight: normal; margin-bottom: 20px; }
        h3 { font-size: 12px; font-weight: bold; margin-top: 20px; text-decoration: underline; }
        .bold { font-weight: bold; }
        .markdown-content { background: #f9f9f9; padding: 10px; border: 1px solid #ccc; font-size: 10px; }
    </style>
</head>
<body>
    <h1>CONTRATO DE CONFIDENCIALIDAD Y NO DIVULGACIÓN</h1>
    <h2>(NON-DISCLOSURE AGREEMENT - NDA) Y PRESTACIÓN DE SERVICIOS</h2>

    <p>Conste por el presente instrumento el Contrato de Confidencialidad y No Divulgación que se celebra de buena fe, bajo los principios de autonomía de la voluntad y rigurosa reserva legal, de conformidad con el ordenamiento jurídico de la República Bolivariana de Venezuela, entre las partes que se identifican a continuación:</p>

    <p>Por una parte, <span class="bold">{{ $CLIENT_NAME }}</span>, de nacionalidad {{ $CLIENT_NATIONALITY }}, mayor de edad, domiciliado en {{ $CLIENT_ADDRESS }}, y portador del documento de identidad/RIF Nro. {{ $CLIENT_ID_DOC }}, en adelante denominado "EL CLIENTE" o "PARTE REVELADORA".</p>

    <p>Y por la otra parte, el equipo de desarrollo operando bajo la denominación comercial "<span class="bold">{{ $SQUAD_NAME }}</span>", representado formalmente en este acto por su líder y responsable personal y solidario <span class="bold">{{ $SQUAD_LEADER_NAME }}</span>, de nacionalidad {{ $SQUAD_LEADER_NATIONALITY }}, mayor de edad, domiciliado en {{ $SQUAD_LEADER_ADDRESS }}, y portador del documento de identidad/RIF Nro. {{ $SQUAD_LEADER_ID_DOC }}, en adelante denominado "EL SQUAD" o "PARTE RECEPTORA".</p>

    <p>Ambas partes, reconociéndose de manera recíproca la capacidad legal suficiente y la legitimidad para obligarse mediante el presente instrumento, acuerdan sujetarse estrictamente a las cláusulas que se detallan a continuación:</p>

    <h3>PRIMERA: OBJETO DEL CONTRATO</h3>
    <p>El presente contrato tiene por objeto establecer los términos, condiciones, penalidades y límites legales bajo los cuales EL SQUAD tendrá acceso a información confidencial, técnica, comercial, operativa, estratégica y financiera perteneciente a EL CLIENTE, con el único, restrictivo y exclusivo propósito de ejecutar el desarrollo, programación, diseño y soporte del proyecto tecnológico denominado "<span class="bold">{{ $PROJECT_TITLE }}</span>".</p>

    <h3>SEGUNDA: PRESTACIÓN DE SERVICIO Y ALCANCE (HÍBRIDO)</h3>
    <p>EL SQUAD se compromete a desarrollar y entregar a EL CLIENTE el proyecto tecnológico bajo los requerimientos, funcionalidades y características técnicas acordadas. El alcance técnico estricto a desarrollar es el siguiente:</p>
    <div class="markdown-content">
        {!! nl2br(e($PROJECT_SCOPE_MARKDOWN)) !!}
    </div>

    <h3>TERCERA: CONTRAPRESTACIÓN ECONÓMICA Y SISTEMA ESCROW (HÍBRIDO)</h3>
    <p>Como contraprestación por el desarrollo íntegro del proyecto, EL CLIENTE se obliga a pagar la cantidad total, fija y definitiva de <span class="bold">{{ $AGREED_AMOUNT }} USD</span>. Las partes acuerdan expresa e irrevocablemente que los pagos se realizarán de manera exclusiva mediante el sistema de hitos (Milestones) y retención de fondos (Escrow) de la plataforma Guayaba.</p>

    <h3>CUARTA: DEFINICIÓN DE INFORMACIÓN CONFIDENCIAL Y PROPIEDAD INTELECTUAL</h3>
    <p>Para los efectos y alcances de este contrato, se considera Información Confidencial y Propiedad Intelectual exclusiva, inalienable e intransferible de EL CLIENTE, todo dato, conocimiento, software, secreto comercial o industrial, infraestructura de datos y cualquier información revelada de forma verbal, escrita, visual o digital, incluyendo de manera enunciativa pero no limitativa lo siguiente:</p>
    <p class="bold">{{ $AI_PROJECT_IP_CLAUSE }}</p>

    <h3>QUINTA: EXCEPCIONES A LA CONFIDENCIALIDAD</h3>
    <p>Las severas obligaciones de confidencialidad descritas en este instrumento legal no aplicarán única y exclusivamente sobre aquella información que: 1. Sea o llegue a ser de dominio público de forma general sin que medie un hecho, omisión, dolo o incumplimiento directo o indirecto. 2. Estuviera demostrablemente en posesión legítima de EL SQUAD antes de ser revelada por EL CLIENTE. 3. Sea requerida de forma obligatoria por orden judicial firme u oficio formal emanado de una autoridad pública o tribunal competente en el territorio de la República Bolivariana de Venezuela.</p>

    <h3>SEXTA: OBLIGACIONES DE LA PARTE RECEPTORA</h3>
    <p>EL SQUAD, asumiendo su líder la responsabilidad civil, administrativa y penal de forma personal y solidaria por sus propios actos y en representación de todos los integrantes actuales y futuros de su equipo de trabajo, se obliga expresamente a: 1. Mantener en el más estricto secreto la Información Confidencial. 2. No divulgar, copiar, reproducir, transmitir, publicar, comercializar ni compartir con terceros sin el consentimiento previo de EL CLIENTE. 3. Utilizar la Información Confidencial ÚNICAMENTE para la ejecución del proyecto asignado formalmente a través de la plataforma Guayaba.</p>

    <h3>SÉPTIMA: VIGENCIA Y JURISDICCIÓN</h3>
    <p>Las obligaciones de confidencialidad, reserva y no divulgación tendrán una vigencia obligatoria de cinco (5) años. Para todos los efectos, interpretaciones y consecuencias jurídicas derivadas de la ejecución o eventual incumplimiento del presente contrato, las partes eligen como domicilio especial, único, exclusivo y excluyente a la ciudad de Caracas, Distrito Capital, República Bolivariana de Venezuela.</p>

    <p>Ambas partes reconocen y otorgan plena validez, eficacia jurídica, autenticidad y fuerza probatoria a la firma, consentimiento y aceptación digital plasmada a través de los mecanismos tecnológicos de la plataforma Guayaba.</p>

    <p>Leído el presente instrumento en su totalidad y manifestando conformidad absoluta con cada una de sus estipulaciones, las partes lo suscriben de manera digital en la plataforma Guayaba, el día <span class="bold">{{ $CURRENT_DATE }}</span>.</p>

    <table style="width: 100%; margin-top: 40px; text-align: center;">
        <tr>
            <td style="width: 50%; vertical-align: bottom; padding: 0 15px;">
                <p style="font-family: 'Times New Roman', serif; font-style: italic; font-size: 18px; color: #1b4332; margin: 0 0 4px 0;">
                    {{ $CLIENT_NAME }}
                </p>
                <p style="font-size: 9px; color: #2d6a4f; margin: 0 0 6px 0;">
                    Firmado digitalmente vía Guayaba — {{ $CURRENT_DATE }}
                </p>
                <p style="margin: 0;">___________________________________</p>
                <p class="bold" style="margin: 6px 0 2px 0;">Por EL CLIENTE</p>
                <p style="margin: 2px 0;">{{ $CLIENT_NAME }} — Parte Reveladora</p>
                <p style="margin: 2px 0;">Doc. Identidad / RIF: {{ $CLIENT_ID_DOC }}</p>
            </td>
            <td style="width: 50%; vertical-align: bottom; padding: 0 15px;">
                <p style="font-family: 'Times New Roman', serif; font-style: italic; font-size: 18px; color: #1b4332; margin: 0 0 4px 0;">
                    {{ $SQUAD_LEADER_NAME }}
                </p>
                <p style="font-size: 9px; color: #2d6a4f; margin: 0 0 6px 0;">
                    Firmado digitalmente vía Guayaba — {{ $CURRENT_DATE }}
                </p>
                <p style="margin: 0;">___________________________________</p>
                <p class="bold" style="margin: 6px 0 2px 0;">Por EL SQUAD</p>
                <p style="margin: 2px 0;">{{ $SQUAD_LEADER_NAME }} (Líder / Responsable Solidario)</p>
                <p style="margin: 2px 0;">Doc. Identidad / RIF: {{ $SQUAD_LEADER_ID_DOC }}</p>
            </td>
        </tr>
    </table>
</body>
</html>