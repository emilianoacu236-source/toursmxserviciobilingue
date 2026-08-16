<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = filter_var(trim($_POST['name'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone   = filter_var(trim($_POST['phone'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $mensaje = filter_var(trim($_POST['message'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!$nombre || !$email || !$mensaje) {
        echo json_encode(['status' => 'error', 'message' => 'Por favor completa todos los campos requeridos.']);
        exit;
    }

    $to      = 'cdmxcitytour@gmail.com';
    $subject = 'Nueva consulta desde Tours MX de: ' . $nombre;
    
    $body = "Has recibido un nuevo mensaje:\n\n";
    $body .= "Nombre: $nombre\n";
    $body .= "Correo: $email\n";
    $body .= "Teléfono: $phone\n\n";
    $body .= "Mensaje:\n$mensaje\n";

    $headers = "From: webmaster@webprofesional.mx\r\n";
    $headers .= "Reply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        echo json_encode(['status' => 'success', 'message' => '¡Mensaje enviado con éxito! Nos pondremos en contacto pronto.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error en el servidor al enviar el correo.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
}
?>