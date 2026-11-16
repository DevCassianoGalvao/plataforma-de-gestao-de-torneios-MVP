-- Partidas do mata-mata geradas sem publicacao ficavam escondidas na pagina Mata-mata do portal.
-- Publica as que nunca tiveram publicacao configurada (retirada manual do site e respeitada).
INSERT IGNORE INTO match_publications (match_id, status, published_at, published_by, created_at, updated_at)
SELECT m.id, 'published', NOW(), NULL, NOW(), NOW()
FROM matches m
INNER JOIN competition_phases p ON p.id = m.phase_id
WHERE p.phase_type = 'knockout' AND m.status <> 'cancelled';
