<?php
/**
 * The template for displaying the sidebar.
 */

$recent = codesnippets_sidebar_cache_get('recent_posts_5');
if (false === $recent) {
    $recent = wp_get_recent_posts(['numberposts' => 5, 'post_status' => 'publish', 'post_type' => 'post']);
    codesnippets_sidebar_cache_set('recent_posts_5', $recent);
}

$categories = codesnippets_sidebar_cache_get('categories_list');
if (false === $categories) {
    $categories = get_categories(['taxonomy' => 'category', 'hide_empty' => true, 'number' => 50]);
    codesnippets_sidebar_cache_set('categories_list', $categories);
}

$tags = codesnippets_sidebar_cache_get('tag_cloud');
if (false === $tags) {
    $tags = get_tags(['number' => 50, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true]);
    codesnippets_sidebar_cache_set('tag_cloud', $tags);
}

$languages = codesnippets_sidebar_cache_get('languages_list');
if (false === $languages) {
    $languages = get_terms([
        'taxonomy'   => 'language',
        'hide_empty' => true,
        'number'     => 50,
        'orderby'    => 'name',
    ]);

    if (is_wp_error($languages)) {
        $languages = [];
    }

    codesnippets_sidebar_cache_set('languages_list', $languages);
}
?>
<aside class="grid h-fit gap-4 lg:col-span-1 lg:sticky lg:top-20 print-hidden">

    <div class="card">
        <div class="card-body">
            <?php get_search_form(); ?>
        </div>
    </div>

    <?php if (!empty($recent)) : ?>
    <div class="card">
        <div class="card-head">
            <?php codesnippets_icon('fa-solid fa-clock-rotate-left'); ?>
            <?php echo esc_html__('Recently added', 'codesnippets'); ?>
        </div>
        <div class="card-body">
            <ul class="grid gap-2.5">
                <?php foreach ($recent as $recent_post) : ?>
                <li>
                    <a href="<?php echo esc_url(get_permalink($recent_post['ID'])); ?>" class="flex items-start gap-2 text-[13px] font-medium text-slate-900 hover:text-brand-600">
                        <?php codesnippets_icon('fa-solid fa-calendar-days', 'mt-0.5 w-3.5 shrink-0 text-center text-[11px] text-slate-400'); ?>
                        <span><?php echo esc_html($recent_post['post_title']); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($categories)) : ?>
    <div class="card">
        <div class="card-head">
            <?php codesnippets_icon('fa-solid fa-folder'); ?>
            <?php echo esc_html__('Categories', 'codesnippets'); ?>
        </div>
        <div class="card-body">
            <ul class="grid gap-2.5">
                <?php foreach ($categories as $category) : ?>
                <li>
                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="flex items-center justify-between gap-3 text-[13px] text-slate-700 hover:text-brand-600">
                        <span class="flex items-center gap-2">
                            <?php codesnippets_icon('fa-solid fa-folder', 'w-3.5 text-center text-[11px] text-slate-400'); ?>
                            <?php echo esc_html($category->name); ?>
                        </span>
                        <span class="pill"><?php echo esc_html($category->count); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($tags)) : ?>
    <div class="card">
        <div class="card-head">
            <?php codesnippets_icon('fa-solid fa-tag'); ?>
            <?php echo esc_html__('Tags', 'codesnippets'); ?>
        </div>
        <div class="card-body">
            <div class="flex flex-wrap gap-1.5">
                <?php foreach ($tags as $tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="chip">
                    <?php codesnippets_icon('fa-solid fa-hashtag'); ?><?php echo esc_html($tag->name); ?>
                    <span class="text-slate-400"><?php echo esc_html($tag->count); ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($languages)) : ?>
    <div class="card">
        <div class="card-head">
            <?php codesnippets_icon('fa-solid fa-language'); ?>
            <?php echo esc_html__('Languages', 'codesnippets'); ?>
        </div>
        <div class="card-body">
            <ul class="grid gap-2.5">
                <?php foreach ($languages as $language) : ?>
                <li>
                    <a href="<?php echo esc_url(get_term_link($language)); ?>" class="flex items-center justify-between gap-3 text-[13px] text-slate-700 hover:text-brand-600">
                        <span class="flex items-center gap-2">
                            <?php codesnippets_icon('fa-solid fa-language', 'w-3.5 text-center text-[11px] text-slate-400'); ?>
                            <?php echo esc_html($language->name); ?>
                        </span>
                        <span class="pill"><?php echo esc_html($language->count); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>
</aside>
