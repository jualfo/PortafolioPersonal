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

    // Datos del sitio que aparecen en la web
    'site' => [
        'name'        => 'Julio Jiménez',
        'logo_text'   => 'Julio',
        'role'        => 'Desarrollador web y diseñador de producto',
        // Frase grande de la portada, después de "Soy Julio,"
        'headline'    => 'desarrollador web en República Dominicana',
        'email'       => 'hola@tudominio.com',
        'phone'       => '+1 (809) 000-0000',
        'address'     => 'Santo Domingo, República Dominicana',
        'years'       => '12+',
        'cv_url'      => '#',
        'social' => [
            'instagram' => '#',
            'facebook'  => '#',
            'linkedin'  => '#',
            'github'    => '#',
        ],
    ],

    // Correo al que llegan los avisos del formulario de contacto (vacío = no enviar correo,
    // los mensajes igual se guardan en el panel).
    'notify_email' => '',

    // true solo mientras pruebas; muestra errores en pantalla
    'debug' => false,
];
