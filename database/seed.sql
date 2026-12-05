-- Contenido inicial basado en el CV de Julio Jiménez.
-- Todo se puede editar o borrar desde el panel. Las imágenes "stock:..." son fotos de Unsplash
-- (licencia libre) que el servidor descarga y guarda en uploads/stock la primera vez.

INSERT INTO clients (name, logo, website, in_carousel, isotype, in_badge, sort, active, created_at) VALUES
('Industrias San Miguel del Caribe', NULL, NULL, 1, NULL, 1, 1, 1, '2026-12-05 18:00:00'),
('CEDIMAT', NULL, 'https://cedimat.com', 1, NULL, 1, 2, 1, '2026-12-05 18:00:00'),
('Gander Corporation', NULL, NULL, 1, NULL, 1, 3, 1, '2026-12-05 18:00:00'),
('Kola Real', NULL, NULL, 1, NULL, 0, 4, 1, '2026-12-05 18:00:00'),
('Orange Dominicana', NULL, NULL, 1, NULL, 1, 5, 1, '2026-12-05 18:00:00'),
('H&D Marketing', NULL, NULL, 0, NULL, 0, 6, 1, '2026-12-05 18:00:00'),
('Creativa', NULL, NULL, 0, NULL, 0, 7, 1, '2026-12-05 18:00:00');

INSERT INTO projects (title, slug, category, client_id, image, summary, body, project_url, sort, active, created_at) VALUES
('App de comunicación paciente–médico', 'app-comunicacion-paciente-medico', 'App móvil · Tiempo real', (SELECT id FROM clients WHERE name = 'CEDIMAT'), 'stock:1576091160550-2173dba999ef',
 'App interna en tiempo real para la comunicación entre pacientes ingresados y médicos tratantes.',
 'Creación e implementación de una aplicación interna en tiempo real que facilita la comunicación fluida entre pacientes ingresados y sus médicos tratantes.

## El reto
Agilizar la comunicación dentro del hospital protegiendo en todo momento los datos de los pacientes.

## La solución
- App en tiempo real para pacientes y médicos
- Integración mediante APIs REST seguras
- Gestión de conectividad para proteger la información clínica', NULL, 1, 1, '2026-12-05 15:00:00'),
('Portal web hospitalario', 'portal-web-hospitalario', 'Desarrollo web · Optimización', (SELECT id FROM clients WHERE name = 'CEDIMAT'), 'stock:1504639725590-34d0984388bd',
 'Mantenimiento evolutivo del portal institucional: velocidad, seguridad y arquitectura.',
 'Mantenimiento evolutivo del portal web institucional de un centro médico, con foco en velocidad de carga, seguridad y arquitectura de la información.

## Mejoras
- Optimización de velocidad de carga
- Refuerzo de seguridad y protocolos
- Mejor organización de las áreas médicas y servicios', NULL, 2, 1, '2026-12-05 15:00:00'),
('Apps corporativas con Ionic', 'apps-corporativas-ionic', 'App móvil · Procesos internos', (SELECT id FROM clients WHERE name = 'Industrias San Miguel del Caribe'), 'stock:1512941937669-90a1b58e7e9c',
 'Soluciones móviles corporativas para optimizar la gestión de procesos internos.',
 'Programación de soluciones móviles corporativas con el framework Ionic para optimizar la gestión de procesos internos, junto con herramientas web para las áreas comercial y operativa.

## Alcance
- Aplicaciones móviles híbridas con Ionic
- Plataformas web para el área comercial y operativa
- Soporte de redes e infraestructura para asegurar el rendimiento', NULL, 3, 1, '2026-12-05 15:00:00'),
('E-commerce y landing pages de alto rendimiento', 'ecommerce-y-landing-pages', 'E-commerce · SEO/SEM', (SELECT id FROM clients WHERE name = 'H&D Marketing'), 'stock:1460925895917-afdab827c52f',
 'Soluciones web, tiendas en línea y landing pages orientadas a conversión.',
 'Desarrollo y gestión de soluciones web, comercio electrónico y landing pages de alto rendimiento para campañas de marketing.

## Alcance
- Tiendas en línea y landing pages orientadas a conversión
- Administración de servidores cPanel/WHM, bases de datos MariaDB/MySQL y DNS
- Integración de campañas SEO/SEM con la infraestructura tecnológica', NULL, 4, 1, '2026-12-05 15:00:00'),
('Sitios corporativos responsive', 'sitios-corporativos-responsive', 'Desarrollo web · WordPress', (SELECT id FROM clients WHERE name = 'Creativa'), 'stock:1587620962725-abab7fe55159',
 'Desarrollo frontend y backend de sitios corporativos con HTML, CSS, PHP y WordPress.',
 'Desarrollo frontend y backend de sitios corporativos responsive con HTML, CSS, PHP y WordPress, adaptados a celulares, tablets y escritorio.', NULL, 5, 1, '2026-12-05 15:00:00');
