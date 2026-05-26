<?php defined('_JEXEC') or die;

/** @var string $modId */
/** @var string $eyebrow */
/** @var string $title */
/** @var string $subtitle */
/** @var string $ctaUrl */
/** @var string $ctaText */
/** @var string $ctaTarget */

$c = 'mod-cta';
?>
<div id="<?= $modId ?>" class="<?= $c ?>">

    <?php if ($eyebrow) : ?>
        <p class="<?= $c ?>__eyebrow"><?= htmlspecialchars($eyebrow, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2 class="<?= $c ?>__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>

    <?php if ($subtitle) : ?>
        <p class="<?= $c ?>__subtitle"><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($ctaUrl) : ?>
        <div class="<?= $c ?>__cta">
            <a href="<?= htmlspecialchars($ctaUrl, ENT_QUOTES, 'UTF-8') ?>"
               class="<?= $c ?>__button"
               <?php if ($ctaTarget === '_blank') : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                <?= htmlspecialchars($ctaText, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
    <?php endif; ?>

</div>
