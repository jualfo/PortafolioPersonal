-- Versión 6: logos e isotipos de clientes; nueva lista del carrusel.

UPDATE clients SET name = 'Industrias San Miguel del Caribe', sort = 1, in_carousel = 1, in_badge = 1 WHERE name = 'Grupo ISM · Kola Real';
UPDATE clients SET sort = 2, in_carousel = 1, in_badge = 1 WHERE name = 'CEDIMAT';
UPDATE clients SET in_carousel = 0, sort = 6 WHERE name = 'H&D Marketing' AND created_at = '2026-12-05 15:00:00';
UPDATE clients SET in_carousel = 0, sort = 7 WHERE name = 'Creativa' AND created_at = '2026-12-05 15:00:00';
DELETE FROM clients WHERE name IN ('Grupo Saavedra', 'J2 Group') AND created_at = '2026-12-05 15:00:00' AND id NOT IN (SELECT client_id FROM projects WHERE client_id IS NOT NULL);
INSERT INTO clients (name, logo, website, in_carousel, isotype, in_badge, sort, active, created_at) VALUES
('Gander Corporation', NULL, NULL, 1, NULL, 1, 3, 1, '2026-12-05 18:00:00'),
('Kola Real', NULL, NULL, 1, NULL, 0, 4, 1, '2026-12-05 18:00:00'),
('Orange Dominicana', NULL, NULL, 1, NULL, 1, 5, 1, '2026-12-05 18:00:00');
