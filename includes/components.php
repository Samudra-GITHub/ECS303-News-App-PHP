<?php
// Small functions that print article cards. Reused on every public page.

/** Red "Breaking" tag or the category name above a headline. */
function kicker(array $a): string
{
    if ($a['is_breaking']) {
        return '<span class="kicker kicker-breaking">Breaking</span>';
    }
    return '<a class="kicker" href="' . e(category_url($a['category'])) . '">' . e(category_name($a['category'])) . '</a>';
}

/** Standard card: image on top, then headline and summary. */
function card_standard(array $a, bool $showExcerpt = true): void
{ ?>
    <article class="card-news h-100">
        <a class="card-img-wrap ratio ratio-3x2" href="<?= e(article_url($a)) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e($a['image']) ?>" alt="" loading="lazy">
        </a>
        <div class="pt-3">
            <?= kicker($a) ?>
            <h3 class="card-title-serif"><a href="<?= e(article_url($a)) ?>"><?= e($a['title']) ?></a></h3>
            <?php if ($showExcerpt): ?><p class="card-excerpt"><?= e($a['excerpt']) ?></p><?php endif; ?>
            <p class="meta"><?= e($a['author']) ?> · <?= e(time_ago($a['published_at'])) ?></p>
        </div>
    </article>
<?php }

/** Compact row: small thumbnail beside the headline. */
function card_compact(array $a): void
{ ?>
    <article class="card-compact d-flex gap-3">
        <a class="card-img-wrap thumb" href="<?= e(article_url($a)) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e($a['image']) ?>" alt="" loading="lazy">
        </a>
        <div>
            <h4 class="compact-title"><a href="<?= e(article_url($a)) ?>"><?= e($a['title']) ?></a></h4>
            <p class="meta mb-0"><?= e(time_ago($a['published_at'])) ?></p>
        </div>
    </article>
<?php }

/** Previous / numbered / next links. $baseUrl must already end with ? or & */
function pagination(int $page, int $pages, string $baseUrl): void
{
    if ($pages < 2) { return; } ?>
    <nav aria-label="Pages"><ul class="pagination news-pagination justify-content-center">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" <?= $page <= 1 ? 'href="#" tabindex="-1" aria-disabled="true"' : 'href="' . e($baseUrl . 'page=' . ($page - 1)) . '"' ?>>&larr; Previous</a></li>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e($baseUrl . 'page=' . $i) ?>"><?= $i ?></a></li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" <?= $page >= $pages ? 'href="#" tabindex="-1" aria-disabled="true"' : 'href="' . e($baseUrl . 'page=' . ($page + 1)) . '"' ?>>Next &rarr;</a></li>
    </ul></nav>
<?php }

/** Section heading with a thick rule and "More" link. */
function section_heading(string $slug): void
{ ?>
    <div class="section-head d-flex justify-content-between align-items-baseline">
        <h2><?= e(category_name($slug)) ?></h2>
        <a class="more-link" href="<?= e(category_url($slug)) ?>">More <?= e(category_name($slug)) ?> &rarr;</a>
    </div>
<?php }
