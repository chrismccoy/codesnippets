<?php
/**
 * Template part for displaying a snippet as a card.
 */

$categories = get_the_category();
$languages  = get_the_terms(get_the_ID(), 'language');
?>
<article class="card p-5">
    <div class="flex flex-wrap items-start gap-3">
        <h3 class="text-[16.5px] font-semibold tracking-tight">
            <a href="<?php the_permalink(); ?>" class="text-slate-900 hover:text-brand-600"><?php the_title(); ?></a>
        </h3>
        <?php if ($languages && !is_wp_error($languages)) : ?>
            <a href="<?php echo esc_url(get_term_link($languages[0])); ?>" class="chip chip-brand ml-auto shrink-0">
                <?php codesnippets_icon('fa-solid fa-language'); ?><?php echo esc_html($languages[0]->name); ?>
            </a>
        <?php endif; ?>
    </div>

    <p class="mt-1.5 max-w-[68ch] text-[13.5px] text-slate-500"><?php echo esc_html(get_the_excerpt()); ?></p>

    <div class="meta-row items-center">
        <?php if (!empty($categories)) : ?>
            <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="chip">
                <?php codesnippets_icon('fa-solid fa-folder'); ?><?php echo esc_html($categories[0]->name); ?>
            </a>
        <?php endif; ?>

        <?php codesnippets_tags(); ?>

        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="ml-auto inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-brand-600">
            <?php codesnippets_icon('fa-solid fa-user'); ?><?php the_author(); ?>
        </a>
    </div>
</article>
