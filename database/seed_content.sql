-- Servicios y artículos iniciales (orientados a desarrollo). Se editan desde el panel.
-- Las imágenes "stock:..." son fotos de Unsplash (licencia libre) que el servidor guarda en uploads/stock.

INSERT INTO services (title, slug, icon, short, image, intro, why_title, why_text, bullets, features, stats_title, stats_text, stats, process, faqs, sort, active, created_at) VALUES
('Desarrollo web a medida', 'desarrollo-web-a-medida', 'code',
 'Sitios corporativos y plataformas web rápidas, seguras y fáciles de administrar.',
 'stock:1498050108023-c5249f4df085',
 'Desarrollo sitios corporativos, portales y plataformas web a la medida de tu negocio, con PHP, JavaScript, React y WordPress. Cada proyecto incluye un panel para que tu equipo actualice el contenido sin depender de nadie.

Trabajo el frontend y el backend de principio a fin: estructura, base de datos, integraciones con otros sistemas mediante APIs REST, publicación en el servidor y mantenimiento evolutivo para que la plataforma siga creciendo.',
 'Por qué elegir mi desarrollo web',
 'Más de 10 años desarrollando para empresas corporativas y comerciales me enseñaron que un sitio web es una herramienta de negocio: tiene que cargar rápido, ser seguro y estar disponible siempre.',
 'Frontend y backend con un solo responsable
Panel administrativo para tu contenido
Optimizado para velocidad y buscadores (SEO técnico)
Adaptado a celulares, tablets y escritorio',
 'Escalable|Arquitectura que crece sin rehacer el sitio
Segura|Buenas prácticas, SSL y respaldos
Mantenible|Código ordenado y documentado',
 'Velocidad y disponibilidad',
 'Mejoro la velocidad de carga, la seguridad y la arquitectura de cada sitio para que tus visitantes encuentren lo que buscan sin esperar.',
 '10+|años desarrollando plataformas web
100%|responsive: celular, tablet y escritorio',
 'Análisis|Objetivos, usuarios, contenido y alcance del proyecto
Desarrollo|Construcción por etapas con avances que puedes revisar
Publicación y soporte|Puesta en línea, capacitación y mantenimiento evolutivo',
 '¿Cuánto tarda un sitio web corporativo?|Un sitio informativo suele tomar de 3 a 6 semanas; una plataforma con panel, usuarios o integraciones toma más. Te doy un calendario claro desde el inicio.
¿Podré actualizar el contenido yo mismo?|Sí. Todos los proyectos incluyen un panel sencillo para cambiar textos, imágenes y publicaciones.
¿Te encargas del hosting, el dominio y el SSL?|Sí. Administro servidores cPanel/WHM, DNS y certificados SSL, y puedo dejar todo configurado.
¿Qué pasa después de publicar?|Ofrezco mantenimiento evolutivo: mejoras, actualizaciones de seguridad y respaldos.',
 1, 1, '2026-12-05 16:00:00'),

('Aplicaciones móviles', 'aplicaciones-moviles', 'phone-app',
 'Apps para Android e iOS con un solo código, conectadas a tus sistemas.',
 'stock:1551650975-87deedd944c3',
 'Desarrollo aplicaciones móviles multiplataforma con tecnologías como Flutter: una sola base de código que funciona en Android e iOS. Así reduces costos y tiempos sin renunciar a una experiencia rápida y fluida.

He creado apps corporativas para optimizar procesos internos y apps con comunicación en tiempo real, conectadas a APIs REST seguras y a los sistemas que tu empresa ya utiliza.',
 'Por qué elegir mis apps',
 'Una app útil se integra con lo que ya usas. Diseño la conexión con tu backend, tus bases de datos y tus usuarios desde el primer día.',
 'Android e iOS con un solo código
Notificaciones y tiempo real
Conexión segura mediante APIs REST
Publicación en tiendas y mantenimiento',
 'Multiplataforma|Un proyecto, todas las tiendas
Tiempo real|Notificaciones y mensajes al instante
Datos protegidos|Integraciones seguras con tu backend',
 'Apps que la gente usa',
 'Flujos cortos y claros para que tu equipo o tus clientes resuelvan lo que necesitan en pocos toques.',
 '1|código para Android e iOS
REST|APIs seguras para conectar tus datos',
 'Definición|Usuarios, procesos y funciones esenciales
Desarrollo|App, API y pruebas en dispositivos reales
Lanzamiento|Publicación, seguimiento y mejoras',
 '¿Para qué plataformas desarrollas?|Android e iOS a partir del mismo código, y también versión web cuando el proyecto lo necesita.
¿Qué tecnología usas?|Tecnologías multiplataforma como Flutter o Ionic. Elijo la que mejor se adapte a tu proyecto y a tu equipo.
¿Puedo empezar con una versión pequeña?|Sí. Recomiendo lanzar una primera versión con lo esencial y crecer con datos reales.
¿La app se conecta a mis sistemas actuales?|Sí, mediante APIs REST seguras que diseño o integro según el caso.',
 2, 1, '2026-12-05 16:00:00'),

('Sistemas CRM y ERP a medida', 'sistemas-crm-erp', 'layers',
 'Clientes, ventas, inventario y facturación en un sistema hecho para tu empresa.',
 'stock:1551288049-bebda4e38f71',
 'Desarrollo sistemas de gestión a la medida de tu operación. Según lo que necesites, el sistema puede enfocarse en tus clientes y ventas (CRM), en tus operaciones internas (ERP) o combinar ambos en una sola plataforma.

Un **CRM** gestiona la relación con tus clientes: contactos, oportunidades, cotizaciones, seguimiento comercial y servicio posventa. Un **ERP** ordena la operación: inventario, compras, facturación, cuentas por cobrar y por pagar, y recursos humanos. El primero te ayuda a vender más y atender mejor; el segundo, a operar con orden y sin errores.

Muchas empresas empiezan por uno y luego necesitan el otro. Por eso los desarrollo de forma modular, y los datos de clientes del CRM alimentan la facturación del ERP sin digitar dos veces. Así se adapta el sistema a tu empresa:

- Empiezas con los módulos que más necesitas y agregas los demás cuando quieras.
- Los campos, etapas, permisos y reportes se ajustan a tu forma de trabajar.
- Se integra con tu web, tu tienda en línea, tu correo o WhatsApp mediante APIs.
- Sin licencias por usuario: el sistema es tuyo y tus datos viven en tu servidor.

Si quieres profundizar, lee la guía [CRM o ERP: qué sistema necesita tu empresa](/blog/crm-o-erp).',
 'Por qué un sistema a medida',
 'Los sistemas genéricos obligan a cambiar tus procesos y cobran por cada usuario. Uno propio elimina hojas de cálculo sueltas, reduce errores y crece contigo.',
 'Módulos de CRM y ERP según tus necesidades
Usuarios, roles y permisos
Reportes e indicadores en tiempo real
Integración con otros sistemas vía API',
 'Modular|Empieza pequeño y crece por etapas
Integrado|Ventas y operaciones conectadas
Tuyo|Sin licencias por usuario, datos en tu servidor',
 'Decisiones con datos',
 'Tableros claros para saber qué se vende, cuánto inventario tienes y dónde se pierden oportunidades.',
 '1|plataforma para ventas y operaciones
24/7|acceso web desde cualquier dispositivo',
 'Diagnóstico|Procesos actuales, áreas involucradas y prioridades
Desarrollo por módulos|Cada módulo probado con tu equipo antes de avanzar
Implementación|Migración de datos, capacitación y acompañamiento',
 '¿Necesito un CRM, un ERP o ambos?|Depende de dónde está el problema: si pierdes ventas o seguimiento, empieza por el CRM; si el desorden está en inventario o facturación, por el ERP. En el diagnóstico lo definimos juntos.
¿Puedo migrar mis datos desde Excel u otro sistema?|Sí, importo tus clientes, productos e historial al nuevo sistema.
¿Funciona en el celular?|Sí, es una aplicación web adaptable a cualquier pantalla.
¿Se integra con la facturación electrónica de la DGII?|Puedo integrar los procesos que necesites; lo evaluamos según tu caso.',
 3, 1, '2026-12-05 16:00:00'),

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
 '¿Qué métodos de pago puedo aceptar?|Tarjetas mediante pasarelas de pago locales o internacionales, transferencias y pago contra entrega.
¿Puedo administrar productos yo mismo?|Sí, desde un panel sencillo.
¿Se conecta con mi inventario?|Sí, puedo integrarla con tu sistema de inventario o ERP.',
 4, 1, '2026-12-05 16:00:00'),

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
 5, 1, '2026-12-05 16:00:00'),

('Consultoría y asesoría tecnológica', 'consultoria-tecnologica', 'pulse',
 'Te ayudo a decidir qué tecnología usar, qué desarrollar primero y cómo invertir mejor.',
 'stock:1517245386807-bb43f82c33c4',
 'Antes de invertir en un sitio, una app o un sistema, conviene tener claro qué necesitas, en qué orden y con qué tecnología. Te acompaño en esas decisiones con una mirada técnica y de negocio.

Reviso tu situación actual (sitio web, sistemas, servidores y procesos), detecto lo que te está frenando y te entrego un plan concreto y priorizado. Puedes ejecutarlo conmigo o con tu propio equipo.',
 'Por qué una asesoría profesional',
 'Una buena decisión al inicio ahorra meses de trabajo y dinero. Combino experiencia en desarrollo, infraestructura y marketing digital para darte recomendaciones realistas.',
 'Auditoría de tu web, sistemas y servidores
Elección de tecnologías y proveedores
Plan de proyecto con prioridades y presupuesto
Acompañamiento en la ejecución',
 'Visión clara|Un plan que todo tu equipo entiende
Decisiones con datos|Prioridades según impacto y esfuerzo
Independiente|Recomendaciones según tu caso, no según una marca',
 'Estrategia que se ejecuta',
 'Recomendaciones concretas, con tiempos y prioridades, para que el plan no se quede en papel.',
 '10+|años de experiencia en tecnología
1|plan claro y priorizado',
 'Diagnóstico|Reunión inicial y revisión de tu situación actual
Recomendaciones|Informe con hallazgos, opciones y prioridades
Acompañamiento|Seguimiento durante la ejecución',
 '¿Cómo es la primera sesión?|Una reunión para entender tu negocio, tus objetivos y la tecnología que usas hoy.
¿Qué recibo al final?|Un informe con hallazgos y un plan de acción priorizado, con estimados de tiempo y costo.
¿Puedo contratar solo la asesoría?|Sí. Puedes ejecutar el plan con tu equipo o con otro proveedor; también puedo acompañarte en la ejecución.',
 6, 1, '2026-12-05 16:00:00');
