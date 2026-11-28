-- Partidas do mata-mata apareciam no portal como "6ª rodada", "7ª rodada".
-- Passam a mostrar a fase: Quartas de final, Semifinal, Final.
UPDATE competition_rounds r
INNER JOIN matches m ON m.round_id = r.id
INNER JOIN knockout_ties kt ON kt.match_id = m.id
INNER JOIN knockout_rounds kr ON kr.id = kt.knockout_round_id
SET r.round_label = CASE kr.stage
        WHEN 'quarterfinals' THEN 'Quartas de final'
        WHEN 'semifinals' THEN 'Semifinal'
        WHEN 'final' THEN 'Final'
        ELSE r.round_label
    END,
    r.updated_at = NOW();
