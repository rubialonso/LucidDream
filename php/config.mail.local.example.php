<?php
// Copia este archivo como php/config.mail.local.php y escribe tus datos SMTP.
// NUNCA subas el archivo .local.php a GitHub.
return [
    'host' => 'sandbox.smtp.mailtrap.io',  // o el SMTP de tu proveedor
    'port' => 587,                         // 587 STARTTLS, 465 SMTPS
    'encryption' => 'tls',                  // 'tls' o 'ssl'
    'username' => 'TU_USUARIO_SMTP',
    'password' => 'TU_CONTRASENA_SMTP',
    'from_email' => 'pedidos@ejemplo.com', // remitente autorizado por tu proveedor
    'from_name' => 'LucidDream',
];
