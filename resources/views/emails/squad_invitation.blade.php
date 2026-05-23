<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Invitación a Guayaba</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; max-width: 600px; margin: 0 auto;">
        <h2 style="color: #333;">¡Hola!</h2>
        <p>Has sido invitado para unirte al equipo <strong>{{ $squad->name }}</strong> en Guayaba.</p>
        
        <p>Para aceptar la invitación y comenzar a colaborar, haz clic en el siguiente enlace para registrarte o iniciar sesión:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/register?token=' . $token) }}" style="background-color: #10b981; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Aceptar Invitación
            </a>
        </div>

        <p>Si no esperabas esta invitación, puedes ignorar este correo.</p>
        <p>Atentamente,<br>El equipo de Guayaba</p>
    </div>
</body>
</html>