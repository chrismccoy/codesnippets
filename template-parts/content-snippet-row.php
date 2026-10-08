<?php
/**
 * Template part for displaying a snippet as a compact row.
 */

$categories = get_the_category();
?>
<a href="<?php the_permalink(); ?>" class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-1.5 px-4 py-3 hover:bg-slate-50">
    <span class="text-[14.5px] font-semibold tracking-tight text-slate-900"><?php the_title(); ?></span>

    <span class="row-span-2 flex items-center gap-1.5">
        <?php if (!empty($categories)) : ?>
            <span class="chip"><?php codesnippets_icon('fa-solid fa-folder'); ?><?php echo esc_html($categories[0]->name); ?></span>
        <?php endif; ?>
    </span>

    <span class="col-start-1 truncate text-[13px] text-slate-500"><?php echo esc_html(get_the_excerpt()); ?></span>
</a>
