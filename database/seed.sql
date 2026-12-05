-- Contenido inicial basado en el CV de Julio Jiménez.
-- Todo se puede editar o borrar desde el panel. Las imágenes "stock:..." son fotos de Unsplash
-- (licencia libre) que el servidor descarga y guarda en uploads/stock la primera vez.

INSERT INTO services (title, slug, icon, short, image, intro, why_title, why_text, bullets, features, stats_title, stats_text, stats, process, faqs, sort, active, created_at) VALUES
('Desarrollo web a medida', 'desarrollo-web-a-medida', 'code',
 'Sitios corporativos y plataformas web rápidas, seguras y fáciles de administrar.',
 'stock:1498050108023-c5249f4df085',
 'Desarrollo sitios corporativos, portales institucionales y plataformas web a la medida de tu negocio, con PHP, JavaScript, React y WordPress. Cada proyecto incluye un panel para que tu equipo actualice el contenido sin depender de nadie.

Trabajo el frontend y el backend de principio a fin: estructura, base de datos, integraciones con otros sistemas mediante APIs REST, publicación en el servidor y mantenimiento evolutivo para que la plataforma siga creciendo.',
 'Por qué elegir mi desarrollo web',
 'Más de 10 años desarrollando para los sectores hospitalario, corporativo y comercial me enseñaron que un sitio web es una herramienta de negocio: tiene que cargar rápido, ser seguro y estar disponible siempre.',
 'Frontend y backend con un solo responsable
Panel administrativo para tu contenido
Optimizado para velocidad y buscadores (SEO técnico)
Adaptado a celulares, tablets y escritorio',
 'Escalable|Arquitectura que crece sin rehacer el sitio
Segura|Buenas prácticas, SSL y respaldos
Mantenible|Código ordenado y documentado',
 'Velocidad y disponibilidad',
 'Mejoro la velocidad de carga, la seguridad y la arquitectura de cada portal para que tus visitantes encuentren lo que buscan sin esperar.',
 '10+|años desarrollando plataformas web
3|sectores: hospitalario, corporativo y comercial',
 'Análisis|Objetivos, usuarios, contenido y alcance del proyecto
Desarrollo|Construcción por etapas con avances que puedes revisar
Publicación y soporte|Puesta en línea, capacitación y mantenimiento evolutivo',
 '¿Cuánto tarda un sitio web corporativo?|Un sitio informativo suele tomar de 3 a 6 semanas; una plataforma con panel, usuarios o integraciones toma más. Te doy un calendario claro desde el inicio.
¿Podré actualizar el contenido yo mismo?|Sí. Todos los proyectos incluyen un panel sencillo para cambiar textos, imágenes y publicaciones.
¿Te encargas del hosting, el dominio y el SSL?|Sí. Administro servidores cPanel/WHM, DNS y certificados SSL, y puedo dejar todo configurado.
¿Qué pasa después de publicar?|Ofrezco mantenimiento evolutivo: mejoras, actualizaciones de seguridad y respaldos.',
 1, 1, '2026-12-05 15:00:00'),

('Aplicaciones móviles', 'aplicaciones-moviles', 'phone-app',
 'Apps híbridas para Android, iOS y web con un solo código, conectadas a tus sistemas.',
 'stock:1551650975-87deedd944c3',
 'Desarrollo aplicaciones móviles híbridas con Ionic: una sola base de código que funciona en Android, iOS y navegador. Así reduces costos y tiempos sin renunciar a una experiencia fluida.

He creado apps corporativas para optimizar procesos internos y una app en tiempo real para la comunicación entre pacientes ingresados y médicos tratantes, conectadas a APIs REST seguras.',
 'Por qué elegir mis apps',
 'Una app útil se integra con lo que ya usas. Diseño la conexión con tu backend, tus bases de datos y tus usuarios desde el primer día.',
 'Android, iOS y web con un solo código
Comunicación en tiempo real
Conexión segura mediante APIs REST
Publicación y mantenimiento',
 'Multiplataforma|Un proyecto, todas las tiendas
Tiempo real|Notificaciones y mensajes al instante
Datos protegidos|Integraciones seguras con tu backend',
 'Apps que la gente usa',
 'Flujos cortos y claros para que tu equipo o tus clientes resuelvan lo que necesitan en pocos toques.',
 'Ionic|framework para apps híbridas
REST|APIs seguras para conectar tus datos',
 'Definición|Usuarios, procesos y funciones esenciales
Desarrollo|App, API y pruebas en dispositivos reales
Lanzamiento|Publicación, seguimiento y mejoras',
 '¿Para qué plataformas desarrollas?|Android, iOS y web, a partir del mismo código con Ionic.
¿Puedo empezar con una versión pequeña?|Sí. Recomiendo lanzar una primera versión con lo esencial y crecer con datos reales.
¿La app se conecta a mis sistemas actuales?|Sí, mediante APIs REST seguras que diseño o integro según el caso.',
 2, 1, '2026-12-05 15:00:00'),

('Sistemas CRM a medida', 'sistemas-crm', 'users',
 'Gestiona clientes, ventas y seguimiento en un sistema hecho para tu forma de trabajar.',
 'stock:1551288049-bebda4e38f71',
 'Un CRM a medida centraliza tus clientes, oportunidades, cotizaciones y seguimiento en un solo lugar. A diferencia de las soluciones genéricas, se adapta a tu proceso comercial y no al revés.

Desarrollo CRM web con usuarios y permisos, tableros de indicadores, historial de cada cliente e integración con tu web, tu correo o WhatsApp.',
 'Por qué un CRM a medida',
 'Pagas por lo que usas, controlas tus datos y el sistema evoluciona con tu empresa, sin licencias por usuario.',
 'Ficha completa de cada cliente
Embudo de ventas y seguimiento
Usuarios, roles y permisos
Reportes e indicadores en tiempo real',
 'Tus datos|Alojados en tu servidor
Tu proceso|Etapas y campos a tu medida
Integrado|Web, correo y otros sistemas',
 'Decisiones con datos',
 'Tableros claros para saber qué vende, quién da seguimiento y dónde se pierden oportunidades.',
 '1|lugar para toda la información de clientes
24/7|acceso web desde cualquier dispositivo',
 'Levantamiento|Proceso comercial, roles y reportes necesarios
Desarrollo|Módulos por etapas, probados con tu equipo
Implementación|Migración de datos, capacitación y soporte',
 '¿Puedo migrar mis clientes desde Excel?|Sí, importo tus datos actuales al nuevo sistema.
¿Funciona en el celular?|Sí, es una aplicación web adaptable a cualquier pantalla.
¿Se puede conectar con mi web?|Sí, los formularios de tu web pueden crear prospectos automáticamente.',
 3, 1, '2026-12-05 15:00:00'),

('Sistemas ERP y de gestión', 'sistemas-erp', 'layers',
 'Inventario, facturación, compras y operaciones conectados en una sola plataforma.',
 'stock:1460925895917-afdab827c52f',
 'Desarrollo sistemas de gestión empresarial (ERP) por módulos: inventario, facturación, compras, cuentas por cobrar, recursos humanos y reportes. Empiezas con lo que más necesitas y agregas módulos cuando lo requieras.

También integro sistemas existentes con tu web o tu tienda en línea para que la información fluya sin digitar dos veces.',
 'Por qué un ERP a medida',
 'Cada empresa opera distinto. Un sistema propio elimina hojas de cálculo sueltas y procesos manuales que generan errores.',
 'Módulos según tus necesidades
Inventario y facturación conectados
Integración con otros sistemas vía API
Base de datos MariaDB/MySQL',
 'Modular|Crece por etapas
Integrado|Conecta tus áreas
Confiable|Respaldos y control de accesos',
 'Operación ordenada',
 'Información en un solo lugar para que cada área trabaje con los mismos datos actualizados.',
 'API|integraciones con sistemas existentes
SQL|bases de datos MariaDB/MySQL optimizadas',
 'Diagnóstico|Procesos actuales y prioridades
Construcción|Módulos por etapas con pruebas reales
Puesta en marcha|Migración, capacitación y acompañamiento',
 '¿Puedo empezar solo con inventario?|Sí. El sistema es modular y crece contigo.
¿Dónde se guardan los datos?|En tu servidor o en uno que configuro para ti, con respaldos.
¿Se integra con la DGII y la facturación electrónica?|Puedo integrar los procesos que necesites; lo evaluamos según tu caso.',
 4, 1, '2026-12-05 15:00:00'),

('Tiendas en línea (E-commerce)', 'tiendas-en-linea', 'cart',
 'Vende por internet con una tienda rápida, segura y fácil de administrar.',
 'stock:1563013544-824ae1b704d3',
 'Desarrollo tiendas en línea y landing pages de alto rendimiento orientadas a conversión, con catálogo, carrito, pagos y panel de pedidos.

Mi experiencia integrando campañas SEO/SEM con la infraestructura tecnológica me permite construir tiendas pensadas para atraer visitas y convertirlas en ventas.',
 'Por qué elegir mi e-commerce',
 'Una tienda no es solo un catálogo: debe cargar rápido, inspirar confianza y estar optimizada para buscadores y campañas.',
 'Catálogo, carrito y pagos en línea
Panel de pedidos e inventario
SEO técnico y medición
Landing pages para campañas',
 'Rápida|Carga ágil en el celular
Segura|SSL y pagos protegidos
Medible|Analítica y conversiones',
 'Pensada para vender',
 'Cada página guía al visitante hacia la compra, con información clara y un proceso de pago sencillo.',
 'SEO|técnico desde el primer día
SEM|integrado con tus campañas',
 'Planificación|Catálogo, pagos y envíos
Desarrollo|Tienda, panel y pruebas de compra
Lanzamiento|Publicación, medición y mejoras',
 '¿Qué métodos de pago puedo aceptar?|Tarjetas mediante pasarelas como Azul, CardNet o PayPal, transferencias y pago contra entrega.
¿Puedo administrar productos yo mismo?|Sí, desde un panel sencillo.
¿Se conecta con mi inventario?|Sí, puedo integrarla con tu sistema de inventario o ERP.',
 5, 1, '2026-12-05 15:00:00'),

('Servidores, hosting y soporte IT', 'servidores-y-soporte-it', 'server',
 'Administración de servidores cPanel/WHM, DNS, SSL, bases de datos y redes.',
 'stock:1558494949-ef010cbdcc31',
 'Administro servidores y la infraestructura que mantiene tus plataformas en línea: cPanel/WHM, VPS, bases de datos MariaDB/MySQL, configuración DNS, certificados SSL y correo.

Con formación en soporte técnico y redes (LAN/WAN, TCP/IP), diagnostico problemas de conectividad y aseguro el rendimiento continuo de tus sistemas.',
 'Por qué confiar tu infraestructura',
 'Desarrollo y servidor bajo una misma mirada: menos intermediarios, diagnósticos más rápidos y plataformas disponibles.',
 'Servidores cPanel/WHM y VPS
DNS, SSL y correo corporativo
Respaldos y monitoreo
Redes LAN/WAN y soporte técnico',
 'Disponibilidad|Plataformas siempre en línea
Seguridad|SSL, accesos y actualizaciones
Respaldo|Copias periódicas de tus datos',
 'Infraestructura estable',
 'Configuro y mantengo el entorno donde viven tus aplicaciones para que funcionen rápido y sin interrupciones.',
 'DNS & SSL|configurados correctamente
TCP/IP|diagnóstico de redes y conectividad',
 'Revisión|Estado actual del servidor y la red
Configuración|Seguridad, DNS, SSL y respaldos
Seguimiento|Monitoreo y soporte continuo',
 '¿Puedes migrar mi web a otro servidor?|Sí, con respaldo previo y mínimo tiempo fuera de línea.
¿Ofreces soporte mensual?|Sí, con planes de mantenimiento y atención de incidencias.
¿Trabajas con VPS además de cPanel?|Sí, también con paneles como CyberPanel.',
 6, 1, '2026-12-05 15:00:00');

INSERT INTO clients (name, logo, website, in_carousel, sort, active, created_at) VALUES
('CEDIMAT', NULL, 'https://cedimat.com', 1, 1, 1, '2026-12-05 15:00:00'),
('Grupo ISM · Kola Real', NULL, NULL, 1, 2, 1, '2026-12-05 15:00:00'),
('H&D Marketing', NULL, NULL, 1, 3, 1, '2026-12-05 15:00:00'),
('Grupo Saavedra', NULL, NULL, 1, 4, 1, '2026-12-05 15:00:00'),
('Creativa', NULL, NULL, 1, 5, 1, '2026-12-05 15:00:00'),
('J2 Group', NULL, NULL, 1, 6, 1, '2026-12-05 15:00:00');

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
('Apps corporativas con Ionic', 'apps-corporativas-ionic', 'App móvil · Procesos internos', (SELECT id FROM clients WHERE name = 'Grupo ISM · Kola Real'), 'stock:1512941937669-90a1b58e7e9c',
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

INSERT INTO posts (title, slug, image, excerpt, body, published_at, active, created_at) VALUES
('Web a medida o WordPress: cómo elegir para tu empresa', 'web-a-medida-o-wordpress', 'stock:1461749280684-dccba630e2f6',
 'Ventajas, costos y límites de cada opción para que elijas la plataforma correcta.',
 'Una de las preguntas que más recibo es si conviene un sitio en WordPress o un desarrollo a medida. Las dos opciones son buenas; la clave está en qué necesita tu negocio hoy y hacia dónde quiere crecer.

## Cuándo WordPress es la mejor opción
- Sitios informativos, blogs y portales con mucho contenido
- Presupuestos ajustados y tiempos cortos
- Equipos que quieren publicar sin conocimientos técnicos

WordPress tiene un ecosistema enorme de temas y plugins. Bien configurado, con un hosting adecuado, SSL y actualizaciones al día, es rápido y seguro.

## Cuándo conviene un desarrollo a medida
- Procesos propios: reservas, cotizaciones, portales de clientes
- Integraciones con un ERP, un CRM o sistemas internos
- Requisitos altos de rendimiento o seguridad

Un desarrollo a medida evita cargar plugins que no necesitas y te da control total sobre el código y los datos.

## Mi recomendación
Empieza por el objetivo del sitio, no por la herramienta. Si el contenido es el centro, WordPress suele ganar. Si el centro es un proceso de tu empresa, un desarrollo a medida te dará más valor a largo plazo.',
 '2026-12-01', 1, '2026-12-05 15:00:00'),
('Qué es un CRM y cuándo lo necesita tu empresa', 'que-es-un-crm', 'stock:1551288049-bebda4e38f71',
 'Señales de que tu equipo comercial ya necesita un sistema para gestionar clientes.',
 'Un CRM (Customer Relationship Management) es un sistema para gestionar la relación con tus clientes: contactos, oportunidades de venta, seguimiento y resultados, todo en un mismo lugar.

## Señales de que ya lo necesitas
- La información de clientes vive en hojas de cálculo y chats sueltos
- Se pierden oportunidades por falta de seguimiento
- No sabes con certeza cuánto vendes ni de dónde vienen tus clientes

## Genérico o a medida
Los CRM genéricos sirven para empezar, pero cobran por usuario y obligan a adaptar tu proceso al software. Un CRM a medida se ajusta a tu forma de vender, guarda los datos en tu servidor y se integra con tu web y tus otros sistemas.

## Por dónde empezar
Define las etapas de tu proceso comercial y los reportes que necesitas cada semana. Con eso se diseña una primera versión simple que tu equipo realmente use.',
 '2026-11-20', 1, '2026-12-05 15:00:00'),
('Apps híbridas con Ionic: una app para Android, iOS y web', 'apps-hibridas-con-ionic', 'stock:1607706189992-eae578626c86',
 'Por qué una sola base de código puede ahorrar tiempo y dinero a tu empresa.',
 'Las aplicaciones híbridas se construyen con tecnologías web (HTML, CSS y JavaScript) y se publican como apps nativas en Android e iOS, además de funcionar en el navegador.

## Ventajas para una empresa
- **Un solo código** para todas las plataformas
- Menor costo de desarrollo y mantenimiento
- Actualizaciones más rápidas
- Acceso a funciones del teléfono: cámara, notificaciones, ubicación

## Cuándo elegir una app híbrida
Para apps corporativas, de gestión interna, de servicio al cliente o de comunicación en tiempo real, Ionic ofrece un rendimiento excelente. He usado este enfoque en apps para procesos internos y en una app hospitalaria de comunicación entre pacientes y médicos.

## La parte invisible: la API
Toda app útil depende de un backend seguro. Diseñar bien las APIs REST desde el inicio es lo que permite que la app crezca sin problemas.',
 '2026-11-10', 1, '2026-12-05 15:00:00');
