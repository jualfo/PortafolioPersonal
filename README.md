# Web de Julio Jiménez

Portafolio personal en PHP + MySQL, listo para subir a un hosting con cPanel.
El diseño sigue la maqueta aprobada: tonos verde petróleo y degradado menta→lima,
con versiones para escritorio, tablet y celular.

## Qué incluye

- **Web pública**: inicio, servicios (cada uno con su propia página), portafolio con
  detalle por proyecto, blog con artículos, testimonios, carrusel de logos de clientes
  y formulario de contacto.
- **Panel admin** en una dirección secreta que solo tú conoces (no aparece enlazada en
  ninguna parte de la web y está marcada para que Google no la indexe). Desde ahí
  agregas, editas y borras:
  proyectos · testimonios · clientes y sus logos · artículos del blog · servicios ·
  mensajes del formulario.

## Requisitos

- PHP 8.1 o superior (con PDO MySQL y fileinfo, que vienen activos en cPanel)
- MySQL o MariaDB
- Apache con `mod_rewrite` (normal en cPanel)

## Instalación en cPanel

1. **Base de datos.** En cPanel › *Bases de datos MySQL*, crea una base de datos y un
   usuario, y dale al usuario *todos los privilegios* sobre esa base.
2. **Tablas.** Abre phpMyAdmin, entra en la base nueva y usa *Importar* con
   `database/schema.sql`. Si quieres el contenido de ejemplo, importa también
   `database/seed.sql`.
3. **Archivos.** Sube todo el contenido del repositorio a `public_html` (o a la carpeta
   del dominio). También funciona en un subdirectorio.
4. **Configuración.** Copia `app/config.sample.php` como `app/config.php` y completa:
   - los datos de la base de datos,
   - `admin_slug`: la dirección secreta del panel (por ejemplo `gestion-7k2q9x4m`),
   - tus datos de contacto, redes y textos.
5. **Permisos.** La carpeta `uploads/` debe tener permisos 755 para poder subir imágenes.
6. **Tu cuenta.** Entra a `https://tudominio.com/TU-ADMIN-SLUG/setup` y crea tu usuario.
   Esa pantalla solo funciona una vez: cuando ya existe un usuario, desaparece.
7. **Tu foto.** Sube tu foto como `assets/img/perfil.jpg` (vertical, unos 800 × 1100 px)
   y aparecerá en la portada y en "Sobre mí".

A partir de ahí entras siempre por `https://tudominio.com/TU-ADMIN-SLUG`.

## Cómo escribir textos largos en el panel

En descripciones de proyectos, artículos y servicios:

- Deja una línea en blanco entre párrafos.
- `## Título` crea un subtítulo.
- Líneas que empiezan con `- ` forman una lista.
- `**texto**` pone el texto en negrita.

En los campos de servicios que piden "Título | texto", escribe una línea por elemento
separando las dos partes con una barra vertical `|`.

## Seguridad

- Contraseñas guardadas con `password_hash`; mínimo 10 caracteres.
- Tras 5 intentos fallidos de entrar, esa IP espera 15 minutos.
- Todos los formularios llevan token CSRF.
- Las imágenes se validan por contenido (JPG, PNG, WEBP, GIF y SVG sin scripts, máx. 5 MB),
  se renombran al azar y la carpeta `uploads/` no ejecuta código.
- `app/` y `database/` no son accesibles desde el navegador.
- `app/config.php` no se sube a GitHub.

## Estructura

```
index.php            Router: todas las direcciones pasan por aquí
app/                 Código PHP (bloqueado al público)
  admin.php          Panel: secciones, formularios y acciones
  site.php           Páginas públicas
  views/             Plantillas HTML
assets/              CSS, JS e imágenes del diseño
database/            schema.sql y seed.sql
uploads/             Imágenes subidas desde el panel
```

## Pendiente para las próximas etapas

- Formación, experiencia, herramientas y cifras de la portada todavía están en
  `app/views/home.php`; se pueden pasar al panel más adelante.
- El enlace "Descargar CV" usa `cv_url` de la configuración.
