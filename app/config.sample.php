<?php
/**
 * Copia este archivo como app/config.php y completa tus datos.
 * app/config.php NO se sube a GitHub (está en .gitignore).
 */
return [
    // Base de datos MySQL (la creas en cPanel > Bases de datos MySQL)
    'db' => [
        'driver'   => 'mysql',
        'host'     => 'localhost',
        'name'     => 'cpanelusuario_web',
        'user'     => 'cpanelusuario_web',
        'pass'     => 'CAMBIA_ESTA_CLAVE',
        'charset'  => 'utf8mb4',
    ],

    // Ruta secreta del panel admin. La web nunca la enlaza.
    // Usa algo largo y difícil de adivinar (letras, números y guiones).
    // Ejemplo: tudominio.com/gestion-7k2q9x4m
    'admin_slug' => 'gestion-CAMBIA-ESTO',

    // Los datos del sitio (nombre, contacto, redes, textos y foto) se editan en el panel › Ajustes.

    // Correo al que llegan los avisos del formulario de contacto (vacío = no enviar correo,
    // los mensajes igual se guardan en el panel).
    'notify_email' => '',

    // true solo mientras pruebas; muestra errores en pantalla
    'debug' => false,
];
