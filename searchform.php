<?php
/**
 * The template for displaying the search form.
 */

?>
<form role="search" method="get" id="search-form" class="flex gap-2" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="search-field" class="sr-only"><?php echo esc_html__('Search snippets', 'codesnippets'); ?></label>
    <input
        type="search"
        name="s"
        id="search-field"
        required
        class="input"
        value="<?php echo esc_attr(get_search_query(false)); ?>"
        placeholder="<?php echo esc_attr__('Search snippets…', 'codesnippets'); ?>"
    />
    <button type="submit" class="btn btn-primary shrink-0"><?php echo esc_html__('Search', 'codesnippets'); ?></button>
</form>
