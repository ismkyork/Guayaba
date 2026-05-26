<!DOCTYPE html>
<html>
<body>
    <h1>¡Hola!</h1>
    <p>Has sido invitado para unirte al equipo <strong>{{ $squad->squad_name }}</strong> en Guayaba.</p>
    <p>Para aceptar la invitación y comenzar a colaborar, haz clic en el siguiente enlace:</p>
    
    <a href="{{ route('squads.invitation.accept', ['token' => $token]) }}" 
       style="background-color: #10B981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
       Aceptar Invitación
    </a>

    <p>Si no esperabas esta invitación, puedes ignorar este correo.</p>
    <p>Atentamente,<br>El equipo de Guayaba</p>
</body>
</html>