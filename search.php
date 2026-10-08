<?php
/**
 * The template for displaying search results pages.
 */

get_header();

$search_query = get_search_query(false);
?>

<div class="lg:col-span-2">

    <?php
    codesnippets_page_head(
        esc_html(
            sprintf(
                /* translators: %s: search term. */
                __('Results for “%s”', 'codesnippets'),
                $search_query
            )
        )
    );

    codesnippets_snippet_list(
        null,
        sprintf(
            /* translators: %s: search term. */
            __('No snippets match “%s”.', 'codesnippets'),
            $search_query
        )
    );

    codesnippets_custom_pagination();
    ?>

</div>

<?php get_footer(); ?>
