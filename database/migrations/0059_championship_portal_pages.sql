-- Paginas opcionais do portal publico, ligadas/desligadas por campeonato.
ALTER TABLE championships
    ADD COLUMN portal_news_enabled TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN portal_transfers_enabled TINYINT(1) NOT NULL DEFAULT 1;

-- Na Copa Brasil de Talentos 2026, Noticias e Vai e Vem comecam ocultas.
UPDATE championships SET portal_news_enabled = 0, portal_transfers_enabled = 0 WHERE name = 'Copa Brasil de Talentos 2026';
