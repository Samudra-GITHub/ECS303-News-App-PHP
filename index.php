<?php
// Public homepage.
$activeCategory = 'home';
require_once __DIR__ . '/includes/header.php';

// --- Pick the stories for each part of the page --------------------------
$shown = [];   // ids already used, so no story appears twice

$top      = get_articles(['limit' => 3]);
$featured = $top[0] ?? null;
$supporting = array_slice($top, 1, 2);
foreach ($top as $a) { $shown[] = $a['id']; }

$latest = get_articles(['exclude' => $shown, 'limit' => 6]);
foreach ($latest as $a) { $shown[] = $a['id']; }

$breaking = get_breaking(6);
$trending = get_trending(5);
?>

<!-- Breaking news ticker -->
<?php if ($breaking): ?>
<section class="ticker" aria-label="Breaking news">
    <div class="container d-flex align-items-center">
        <span class="ticker-label">Breaking</span>
        <div class="ticker-track">
            <div class="ticker-move">
                <?php foreach ($breaking as $b): ?>
                    <a class="ticker-item" href="<?= e(article_url($b)) ?>"><?= e($b['title']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<main id="main" class="container py-4 py-lg-5">

    <!-- Featured story + two supporting stories -->
    <?php if ($featured): ?>
    <section class="row g-4 g-lg-5 hero" aria-label="Top stories">
        <div class="col-lg-8">
            <article class="feature">
                <a class="card-img-wrap ratio ratio-16x9" href="<?= e(article_url($featured)) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e($featured['image']) ?>" alt="">
                </a>
                <div class="pt-3 pt-md-4">
                    <?= kicker($featured) ?>
                    <h1 class="feature-title"><a href="<?= e(article_url($featured)) ?>"><?= e($featured['title']) ?></a></h1>
                    <p class="feature-excerpt"><?= e($featured['excerpt']) ?></p>
                    <p class="meta">By <?= e($featured['author']) ?> · <?= e(time_ago($featured['published_at'])) ?></p>
                </div>
            </article>
        </div>
        <div class="col-lg-4">
            <div class="row g-4 supporting">
                <?php foreach ($supporting as $s): ?>
                    <div class="col-md-6 col-lg-12"><?php card_standard($s, false); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <div class="row g-4 g-lg-5 mt-1">

        <!-- Left column: latest news and category sections -->
        <div class="col-lg-8">

            <section aria-labelledby="latest-heading">
                <div class="section-head d-flex justify-content-between align-items-baseline">
                    <h2 id="latest-heading">Latest news</h2>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 g-4">
                    <?php foreach ($latest as $a): ?>
                        <div class="col"><?php card_standard($a); ?></div>
                    <?php endforeach; ?>
                </div>
            </section>

            <?php foreach (['technology', 'world', 'business', 'sports'] as $slug):
                $items = get_articles(['category' => $slug, 'exclude' => $shown, 'limit' => 4]);
                if (!$items) { continue; }
                $lead = array_shift($items);
            ?>
            <section class="category-section" aria-label="<?= e(category_name($slug)) ?>">
                <?php section_heading($slug); ?>
                <div class="row g-4">
                    <div class="col-md-6"><?php card_standard($lead); ?></div>
                    <div class="col-md-6 compact-list">
                        <?php foreach ($items as $a): card_compact($a); endforeach; ?>
                    </div>
                </div>
            </section>
            <?php endforeach; ?>

        </div>

        <!-- Right column: trending sidebar -->
        <aside class="col-lg-4" aria-label="Sidebar">
            <div class="sidebar-sticky">
                <section class="sidebar-box">
                    <h2 class="sidebar-title">Trending now</h2>
                    <ol class="trending list-unstyled mb-0">
                        <?php foreach ($trending as $i => $t): ?>
                            <li class="d-flex gap-3">
                                <span class="trend-number"><?= $i + 1 ?></span>
                                <div>
                                    <a class="trend-title" href="<?= e(article_url($t)) ?>"><?= e($t['title']) ?></a>
                                    <p class="meta mb-0"><?= e(category_name($t['category'])) ?> · <?= number_format($t['views']) ?> reads</p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>

                <section class="sidebar-box">
                    <h2 class="sidebar-title">Browse by topic</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (get_categories() as $slug => $name): ?>
                            <a class="topic-pill" href="<?= e(category_url($slug)) ?>"><?= e($name) ?></a>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </aside>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
