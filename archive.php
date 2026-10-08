<?php
/**
 * The template for displaying archive pages.
 */

get_header(); ?>

<div class="lg:col-span-2">

    <?php
    codesnippets_page_head(
        get_the_archive_title(),
        get_the_archive_description()
    );

    codesnippets_snippet_list(null, __('There are currently no snippets for this archive.', 'codesnippets'));

    codesnippets_custom_pagination();
    ?>

</div>

<?php get_footer(); ?>
