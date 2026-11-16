<?php
$e = static fn (mixed $value): string => App\Core\View::e($value);
$base = App\Core\Config::url('/campeonatos/' . $championship['slug']);
$initials = static function (string $name): string { $parts = preg_split('/\s+/', trim($name)) ?: []; $value = ''; foreach (array_slice($parts, 0, 2) as $part) $value .= strtoupper(substr($part, 0, 1)); return $value ?: 'AT'; };
$fmtDate = static fn (?string $value): string => $value ? date('d/m/Y', strtotime($value)) : 'A definir';
$fixtureCard = static function (array $m) use ($e, $base, $fmtDate): string {
    $shield = static function (string $side) use ($m, $e, $base): string {
        $slug = (string) ($m[$side . '_team_slug'] ?? '');
        if (!empty($m[$side . '_shield_path']) && $slug !== '') return '<img class="portal-fixture-shield" src="' . $e($base . '/equipes/' . rawurlencode($slug) . '/escudo') . '" alt="">';
        return '<span class="portal-fixture-shield" data-icon="shield" aria-hidden="true"></span>';
    };
    $meta = trim($fmtDate($m['match_date'] ?? null) . ' · ' . substr((string) ($m['match_time'] ?? ''), 0, 5), ' ·');
    if (!empty($m['group_name'])) $meta .= ' · ' . $m['group_name'];
    if (!empty($m['venue_name'])) $meta .= ' · ' . $m['venue_name'];
    return '<a class="portal-fixture" href="' . $e($base . '/partidas/' . $m['id']) . '"><p class="portal-fixture-meta">' . $e($meta) . '</p><div class="portal-fixture-teams"><span class="portal-fixture-team portal-fixture-team--home"><span class="portal-fixture-name">' . $e($m['home_team_name']) . '</span>' . $shield('home') . '</span><span class="portal-fixture-vs">×</span><span class="portal-fixture-team portal-fixture-team--away">' . $shield('away') . '<span class="portal-fixture-name">' . $e($m['away_team_name']) . '</span></span></div></a>';
};
$stageLabels = ['quarterfinals' => 'Quartas de final', 'semifinals' => 'Semifinais', 'final' => 'Final'];
$featureSlides = []; foreach (($carouselSlides ?? []) as $slide) $featureSlides[] = ['image' => $base . '/carrossel/' . $slide['id'] . '/imagem', 'title' => $slide['title'], 'url' => $slide['link_url']]; if (!$featureSlides) foreach ($news as $featureNews) { if (!empty($featureNews['cover_image_path'])) $featureSlides[] = ['image' => $base . '/noticias/' . rawurlencode($featureNews['slug']) . '/capa', 'title' => $featureNews['title'], 'url' => $base . '/noticias/' . rawurlencode($featureNews['slug'])]; } if (!$featureSlides && !empty($championship['banner_path'])) $featureSlides[] = ['image' => $base . '/assets/banner', 'title' => $championship['name'], 'url' => null];
?>
<section class="portal-home-feature"><div class="portal-home-feature-copy"><p class="eyebrow"><?= $e($championship['category_name']) ?> · <?= $e($championship['season_name']) ?></p><h1><?= $e($championship['name']) ?></h1><p><?= $e($championship['description'] ?: 'Portal oficial do campeonato.') ?></p><?php if ($currentPhase): ?><span class="portal-badge">Fase atual: <?= $e($currentPhase['name']) ?></span><?php endif; ?></div><div class="portal-feature-carousel" aria-label="Destaques do campeonato"><?php foreach ($featureSlides as $index => $slide): ?><article class="portal-feature-slide <?= $index === 0 ? 'is-active' : '' ?>" style="background-image:url('<?= $e($slide['image']) ?>')"><div class="portal-feature-slide-content"><strong><?= $e($slide['title']) ?></strong><?php if (!empty($slide['url'])): ?><a class="portal-feature-action" href="<?= $e($slide['url']) ?>">Saiba mais</a><?php endif; ?></div></article><?php endforeach; ?><?php if (!$featureSlides): ?><div class="portal-feature-slide is-active"><strong>Conteúdos do campeonato</strong><span>Os destaques aparecerão aqui quando forem publicados.</span></div><?php endif; ?><div class="portal-feature-dots"><?php foreach ($featureSlides as $index => $slide): ?><button type="button" class="<?= $index === 0 ? 'is-active' : '' ?>" aria-label="Ir para destaque <?= $index + 1 ?>"></button><?php endforeach; ?></div></div></section>
<section class="portal-hero" <?php if (!empty($championship['banner_path'])): ?>style="background-image: linear-gradient(90deg, rgba(10,35,27,.88), rgba(10,35,27,.48)), url('<?= $e($base . '/assets/banner') ?>')"<?php endif; ?>><div><p class="eyebrow"><?= $e($championship['category_name']) ?> · <?= $e($championship['season_name']) ?></p><h1><?= $e($championship['name']) ?></h1><p><?= $e($championship['description'] ?: 'Portal oficial do campeonato.') ?></p><?php if ($currentPhase): ?><span class="portal-badge">Fase atual: <?= $e($currentPhase['name']) ?></span><?php endif; ?></div></section>

<?php
$roundFixtures = [];
$roundTitle = '';
if ($nextMatches) {
    $first = $nextMatches[0];
    $roundKey = ($first['phase_name'] ?? '') . '|' . ($first['round_label'] ?? $first['round_number'] ?? '');
    foreach ($nextMatches as $m) {
        if ((($m['phase_name'] ?? '') . '|' . ($m['round_label'] ?? $m['round_number'] ?? '')) === $roundKey) $roundFixtures[] = $m;
    }
    $roundTitle = (string) ($first['round_label'] ?: (!empty($first['round_number']) ? 'Rodada ' . (int) $first['round_number'] : $first['phase_name'] ?? ''));
    if ($roundFixtures && !empty($roundFixtures[0]['match_date'])) $roundTitle = trim($roundTitle . ' · ' . $fmtDate($roundFixtures[0]['match_date']), ' ·');
}
$leftHasContent = $roundFixtures || $results || $news;
?>
<div class="portal-grid portal-grid-main portal-home-body<?= $leftHasContent ? '' : ' portal-home-body--single' ?>">
    <?php if ($leftHasContent): ?>
    <div class="portal-col">
        <?php if ($roundFixtures): ?>
        <section><div class="section-heading"><div><p class="eyebrow">Agenda</p><h2>Próximos confrontos</h2></div><a href="<?= $e($base . '/proximos-jogos') ?>">Ver agenda</a></div><?php if ($roundTitle !== ''): ?><p class="portal-round-tag"><?= $e($roundTitle) ?></p><?php endif; ?><div class="portal-fixture-list"><?php foreach ($roundFixtures as $match) echo $fixtureCard($match); ?></div></section>
        <?php endif; ?>
        <?php if ($results): ?>
        <section><div class="section-heading"><h2>Últimos resultados</h2><a href="<?= $e($base . '/resultados') ?>">Ver todos</a></div><div class="result-list"><?php foreach ($results as $match): ?><a href="<?= $e($base . '/partidas/' . $match['id']) ?>"><span><?= $e($match['home_team_short_name']) ?></span><strong><?= (int) $match['home_score'] ?> <i>×</i> <?= (int) $match['away_score'] ?></strong><span><?= $e($match['away_team_short_name']) ?></span></a><?php endforeach; ?></div></section>
        <?php endif; ?>
        <?php if ($news && !empty($championship['portal_news_enabled'])): $featured = $news[0]; ?>
        <section class="home-news"><div class="section-heading"><h2>Notícias recentes</h2><a href="<?= $e($base . '/noticias') ?>">Todas</a></div><article class="home-news-feature"><a href="<?= $e($base . '/noticias/' . rawurlencode($featured['slug'])) ?>"><?php if (!empty($featured['cover_image_path'])): ?><img src="<?= $e($base . '/noticias/' . rawurlencode($featured['slug']) . '/capa') ?>" alt="Capa: <?= $e($featured['title']) ?>"><?php else: ?><span class="news-cover-fallback" data-icon="newspaper"></span><?php endif; ?><div><p class="eyebrow"><?= !empty($featured['featured']) ? 'Em destaque' : 'Notícia' ?></p><h3><?= $e($featured['title']) ?></h3><p><?= $e($featured['summary']) ?></p><small><?= $e($fmtDate(substr((string) $featured['published_at'], 0, 10))) ?> · <?= $e($featured['author_name']) ?></small></div></a></article><?php foreach (array_slice($news, 1) as $item): ?><a class="home-news-row" href="<?= $e($base . '/noticias/' . rawurlencode($item['slug'])) ?>"><strong><?= $e($item['title']) ?></strong><span><?= $e($fmtDate(substr((string) $item['published_at'], 0, 10))) ?></span></a><?php endforeach; ?></section>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="portal-col">
        <section><div class="section-heading"><div><p class="eyebrow">Tabela</p><h2>Classificação</h2></div><a href="<?= $e($base . '/classificacao') ?>">Completa</a></div><?php if (!$standings): ?><p>Classificação ainda não publicada.</p><?php else: $currentGroup = null; foreach ($standings as $row): ?><?php if (($row['group_name'] ?? '') !== $currentGroup): $currentGroup = $row['group_name'] ?? ''; ?><p class="standings-group-label"><?= $e($currentGroup) ?></p><?php endif; ?><div class="standings-row"><b><?= (int) $row['position'] ?></b><span><?= $e($row['team_short_name'] ?: $row['team_name']) ?></span><strong><?= (int) $row['points'] ?> pts</strong></div><?php endforeach; endif; ?></section>
        <?php if ($knockout): ?>
        <section class="home-knockout"><div class="section-heading"><div><p class="eyebrow">Fase eliminatória</p><h2>Mata-mata</h2></div><a href="<?= $e($base . '/mata-mata') ?>">Abrir chave</a></div><div class="home-knockout-grid"><?php foreach (array_slice($knockout, 0, 4) as $tie): ?><a href="<?= $tie['match_id'] ? $e($base . '/partidas/' . $tie['match_id']) : $e($base . '/mata-mata') ?>"><small><?= $e($stageLabels[$tie['stage']] ?? $tie['stage']) ?></small><strong><?= $e($tie['home_team_name'] ?: $tie['home_source']) ?></strong><b>×</b><strong><?= $e($tie['away_team_name'] ?: $tie['away_source']) ?></strong></a><?php endforeach; ?></div></section>
        <?php endif; ?>
        <?php if ($scorers || $assists): ?>
        <section class="home-rankings"><?php if ($scorers): ?><div class="ranking-panel"><div class="section-heading"><h2>Artilharia</h2><a href="<?= $e($base . '/artilharia') ?>">Ranking</a></div><?php foreach ($scorers as $row): ?><div class="ranking-row ranking-row--complete"><b><?= (int) $row['total'] ?></b><span><strong><?= $e($row['sporting_name'] ?: $row['full_name']) ?></strong><small><?= $e($row['team_name']) ?></small></span></div><?php endforeach; ?></div><?php endif; ?><?php if ($assists): ?><div class="ranking-panel"><div class="section-heading"><h2>Assistências</h2><a href="<?= $e($base . '/assistencias') ?>">Ranking</a></div><?php foreach ($assists as $row): ?><div class="ranking-row ranking-row--complete"><b><?= (int) $row['total'] ?></b><span><strong><?= $e($row['sporting_name'] ?: $row['full_name']) ?></strong><small><?= $e($row['team_name']) ?></small></span></div><?php endforeach; ?></div><?php endif; ?></section>
        <?php endif; ?>
        <?php if ($transfers && !empty($championship['portal_transfers_enabled'])): ?>
        <section class="home-transfers"><div class="section-heading"><div><p class="eyebrow">Mercado</p><h2>Transferências publicadas</h2></div><a href="<?= $e($base . '/vai-e-vem') ?>">Ver mercado</a></div><?php foreach ($transfers as $transfer): ?><article class="home-transfer"><a class="transfer-athlete-photo" href="<?= $e($base . '/atletas/' . $transfer['athlete_id']) ?>"><?php if (!empty($transfer['photo_path'])): ?><img src="<?= $e($base . '/vai-e-vem/' . $transfer['id'] . '/foto') ?>" alt="Foto de <?= $e($transfer['athlete_name']) ?>"><?php else: ?><span><?= $e($initials((string) ($transfer['sporting_name'] ?: $transfer['athlete_name']))) ?></span><?php endif; ?></a><div><p class="eyebrow"><?= $e(ucfirst($transfer['type'])) ?> · <?= $e($fmtDate($transfer['movement_date'] ?? null)) ?></p><h3><?= $e($transfer['sporting_name'] ?: $transfer['athlete_name']) ?></h3><p><?= $e($transfer['previous_team_name'] ?: 'Sem equipe') ?> <b>→</b> <?= $e($transfer['new_team_name'] ?: 'Sem equipe') ?></p></div></article><?php endforeach; ?></section>
        <?php endif; ?>
    </div>
</div>
