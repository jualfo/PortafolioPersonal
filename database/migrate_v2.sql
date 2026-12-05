-- Versión 2: reemplaza el contenido de ejemplo inicial por contenido orientado a desarrollo.
-- Solo toca filas creadas por el primer contenido de ejemplo (marcadas con su fecha de creación).

DELETE FROM projects WHERE created_at = '2026-12-05 12:00:00';
DELETE FROM services WHERE created_at = '2026-12-05 12:00:00';
DELETE FROM posts WHERE created_at = '2026-12-05 12:00:00';
DELETE FROM clients WHERE created_at = '2026-12-05 12:00:00';
UPDATE projects SET client_id = NULL WHERE client_id IS NOT NULL AND client_id NOT IN (SELECT id FROM clients);
UPDATE testimonials SET active = 0 WHERE created_at = '2026-12-05 12:00:00';
