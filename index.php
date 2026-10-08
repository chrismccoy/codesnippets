<?php
/**
 * The main template file.
 */
get_header(); ?>

<div class="lg:col-span-2">

    <?php
    codesnippets_page_head(
        esc_html__('All snippets', 'codesnippets'),
        esc_html__('The latest code snippets.', 'codesnippets')
    );

    codesnippets_snippet_list(null, __('No snippets here yet.', 'codesnippets'));

    codesnippets_custom_pagination();
    ?>

</div>

<?php get_footer(); ?>
