<?php
/**
 * Theme functions and definitions.
 */

define('CODESNIPPETS_VERSION', '1.0.0');
define('PRISM_VERSION', '1.29.0');

/**
 * Enqueues the theme's styles and scripts.
 */
function codesnippets_asset_version($relative_path)
{
	static $cache = [];

	if (isset($cache[$relative_path])) {
		return $cache[$relative_path];
	}

	$version = CODESNIPPETS_VERSION;

	if (defined('WP_DEBUG') && WP_DEBUG) {
		$file = get_template_directory() . $relative_path;
		if (file_exists($file)) {
			$version = (string) filemtime($file);
		}
	}

	$cache[$relative_path] = $version;
	return $version;
}

/**
 * Resolves a post's 'language' term to a vendored Prism text.
 */
function codesnippets_prism_language($post = null)
{
	static $map = null;

	if (null === $map) {
		$file = get_template_directory() . '/assets/vendor/prism/languages.php';
		$map  = file_exists($file) ? require $file : [];
	}

	$terms = get_the_terms($post ?: get_post(), 'language');

	if (empty($terms) || is_wp_error($terms)) {
		return null;
	}

	$slug = $terms[0]->slug;

	return isset($map[$slug]) ? $map[$slug] : null;
}

function codesnippets_enqueue_assets()
{
	wp_enqueue_style(
		'codesnippets-app-styles',
		get_template_directory_uri() . '/assets/css/app.css',
		[],
		codesnippets_asset_version('/assets/css/app.css')
	);

	wp_enqueue_style(
		'codesnippets-fontawesome',
		get_template_directory_uri() . '/assets/vendor/fontawesome/css/all.min.css',
		[],
		codesnippets_asset_version('/assets/vendor/fontawesome/css/all.min.css')
	);

	wp_enqueue_script(
		'codesnippets-app-js',
		get_template_directory_uri() . '/assets/js/app.js',
		[],
		codesnippets_asset_version('/assets/js/app.js'),
		['strategy' => 'defer', 'in_footer' => true]
	);

	if (!is_singular('post')) {
		return;
	}

	$grammar = codesnippets_prism_language(get_queried_object_id());

	if (!$grammar) {
		return;
	}

	$base = get_template_directory_uri() . '/assets/vendor/prism/';

	wp_enqueue_script(
		'codesnippets-prism-core-js',
		$base . 'prism-core.min.js',
		[],
		PRISM_VERSION,
		['strategy' => 'defer', 'in_footer' => true]
	);

	$deps = ['codesnippets-prism-core-js'];

	foreach ($grammar['deps'] as $component) {
		$handle = 'codesnippets-prism-' . $component;

		wp_enqueue_script(
			$handle,
			$base . 'prism-' . $component . '.min.js',
			$deps,
			PRISM_VERSION,
			['strategy' => 'defer', 'in_footer' => true]
		);

		$deps[] = $handle;
	}
}

/**
 * Enables theme support for the document title tag.
 */
function codesnippets_theme_support()
{
	add_theme_support('title-tag');
}
add_action('after_setup_theme', 'codesnippets_theme_support');

add_action('wp_enqueue_scripts', 'codesnippets_enqueue_assets');

/**
 * Registers the custom 'language' taxonomy for posts.
 */
function codesnippets_register_taxonomy()
{
	$labels = [
		'name'          => _x('Languages', 'Taxonomy General Name', 'codesnippets'),
		'singular_name' => _x('Language', 'Taxonomy Singular Name', 'codesnippets'),
	];

	$args = [
		'labels'            => $labels,
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => ['slug' => 'language'],
		'show_in_rest'      => true,
	];

	register_taxonomy('language', ['post'], $args);
}

add_action('init', 'codesnippets_register_taxonomy', 0);

/**
 * Displays custom-styled pagination links for archive pages.
 */
function codesnippets_custom_pagination()
{
	global $wp_query;

	$total_pages = (int) $wp_query->max_num_pages;

	if ($total_pages <= 1) {
		return;
	}

	$current_page = (int) get_query_var('paged');

	if (!$current_page) {
		$current_page = (int) get_query_var('page');
	}

	$current_page = max(1, $current_page);

	$prev_icon = codesnippets_get_icon('fa-solid fa-chevron-left');
	$next_icon = codesnippets_get_icon('fa-solid fa-chevron-right');

	printf(
		'<nav class="pager print-hidden" aria-label="%s">',
		esc_attr__('Pagination', 'codesnippets')
	);

	if ($current_page > 1) {
		printf(
			'<a href="%s" class="btn btn-quiet">%s %s</a>',
			esc_url(get_pagenum_link($current_page - 1)),
			$prev_icon,
			esc_html__('Previous', 'codesnippets')
		);
	} else {
		printf(
			'<span class="btn btn-quiet btn-disabled">%s %s</span>',
			$prev_icon,
			esc_html__('Previous', 'codesnippets')
		);
	}

	printf(
		'<span class="pager-status">%s</span>',
		esc_html(
			sprintf(
				/* translators: 1: current page number, 2: total number of pages. */
				__('Page %1$d of %2$d', 'codesnippets'),
				$current_page,
				$total_pages
			)
		)
	);

	if ($current_page < $total_pages) {
		printf(
			'<a href="%s" class="btn btn-quiet">%s %s</a>',
			esc_url(get_pagenum_link($current_page + 1)),
			esc_html__('Next', 'codesnippets'),
			$next_icon
		);
	} else {
		printf(
			'<span class="btn btn-quiet btn-disabled">%s %s</span>',
			esc_html__('Next', 'codesnippets'),
			$next_icon
		);
	}

	echo '</nav>';
}

/**
 * Modifies the main search query to only include the 'post' post type.
 */
function codesnippets_modify_search_query($query)
{
	if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
		return;
	}
	$query->set('post_type', ['post']);
}

add_action('pre_get_posts', 'codesnippets_modify_search_query');

/**
 * Builds excerpts straight from the raw snippet body.
 */
function codesnippets_excerpt($excerpt, $post)
{
	if (!$post instanceof WP_Post || '' !== trim((string) $post->post_excerpt)) {
		return $excerpt;
	}

	$text = preg_replace('/<!--\s*\/?wp:.*?-->/s', '', $post->post_content);

	return wp_trim_words(
		$text,
		(int) apply_filters('excerpt_length', 55),
		apply_filters('excerpt_more', ' &hellip;')
	);
}

add_filter('get_the_excerpt', 'codesnippets_excerpt', 9, 2);

/**
 * Redirects default search URLs to a "pretty" permalink structure.
 */
function codesnippets_nice_search_redirect()
{
	global $wp_rewrite;
	if (!isset($wp_rewrite) || !is_object($wp_rewrite) || !$wp_rewrite->using_permalinks()) {
		return;
	}

	$search_base  = $wp_rewrite->search_base;
	$search_query = get_query_var('s');
	$request_uri  = isset($_SERVER['REQUEST_URI'])
		? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']))
		: '';

	if (is_search() && !is_admin() && strpos($request_uri, "/{$search_base}/") === false && !empty($search_query)) {
		wp_safe_redirect(home_url("/{$search_base}/" . urlencode($search_query)));
		exit();
	}
}

add_action('template_redirect', 'codesnippets_nice_search_redirect');

/**
 * Renders the list of tags for a given post.
 */
function codesnippets_tags($post = null)
{
	$post_tags = get_the_tags($post);

	if (empty($post_tags) || is_wp_error($post_tags)) {
		return;
	}

	foreach ($post_tags as $tag) {
		printf(
			'<a href="%s" class="chip">%s%s</a>',
			esc_url(get_tag_link($tag)),
			codesnippets_get_icon('fa-solid fa-hashtag'),
			esc_html($tag->name)
		);
	}
}

/**
 * Registers custom theme options in the WordPress Customizer.
 */
function codesnippets_customize_register($wp_customize)
{
    $wp_customize->add_section('theme_layout_section', [
        'title'    => __('Theme Layout', 'codesnippets'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('sidebar_position', [
        'default'           => 'right',
        'sanitize_callback' => 'codesnippets_sanitize_sidebar_position',
    ]);

    $wp_customize->add_control('sidebar_position_control', [
        'label'       => __('Sidebar Position', 'codesnippets'),
        'section'     => 'theme_layout_section',
        'settings'    => 'sidebar_position',
        'type'        => 'radio',
        'choices'     => [
            'right' => __('Right Sidebar', 'codesnippets'),
            'left'  => __('Left Sidebar', 'codesnippets'),
        ],
    ]);

    $wp_customize->add_setting('snippet_list_style', [
        'default'           => 'cards',
        'sanitize_callback' => 'codesnippets_sanitize_list_style',
    ]);

    $wp_customize->add_control('snippet_list_style_control', [
        'label'       => __('Snippet List Style', 'codesnippets'),
        'section'     => 'theme_layout_section',
        'settings'    => 'snippet_list_style',
        'type'        => 'radio',
        'choices'     => [
            'cards' => __('Cards', 'codesnippets'),
            'rows'  => __('Compact rows', 'codesnippets'),
        ],
    ]);
}
add_action('customize_register', 'codesnippets_customize_register');

/**
 * Cache keys backing the sidebar, and the lifetime of each.
 */
function codesnippets_sidebar_cache_keys()
{
	return [
		'recent_posts_5'  => 10 * MINUTE_IN_SECONDS,
		'categories_list' => 15 * MINUTE_IN_SECONDS,
		'tag_cloud'       => 15 * MINUTE_IN_SECONDS,
		'languages_list'  => 15 * MINUTE_IN_SECONDS,
		'related_map'     => 15 * MINUTE_IN_SECONDS,
		'recent_ids_100'  => 10 * MINUTE_IN_SECONDS,
	];
}

/**
 * Reads a cached sidebar fragment.
 */
function codesnippets_sidebar_cache_get($key)
{
	if (wp_using_ext_object_cache()) {
		return wp_cache_get($key, 'codesnippets_sidebar');
	}

	return get_transient('codesnippets_sidebar_' . $key);
}

/**
 * Stores a sidebar fragment, using whichever cache backend is available.
 */
function codesnippets_sidebar_cache_set($key, $value)
{
	$keys = codesnippets_sidebar_cache_keys();
	$ttl  = isset($keys[$key]) ? $keys[$key] : 10 * MINUTE_IN_SECONDS;

	if (wp_using_ext_object_cache()) {
		wp_cache_set($key, $value, 'codesnippets_sidebar', $ttl);
		return;
	}

	set_transient('codesnippets_sidebar_' . $key, $value, $ttl);
}

/**
 * Invalidates sidebar caches when posts or terms change.
 */
function codesnippets_flush_sidebar_cache($post_id = 0)
{
	if ($post_id && (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id))) {
		return;
	}

	foreach (array_keys(codesnippets_sidebar_cache_keys()) as $key) {
		wp_cache_delete($key, 'codesnippets_sidebar');
		delete_transient('codesnippets_sidebar_' . $key);
	}
}
add_action('save_post', 'codesnippets_flush_sidebar_cache');
add_action('deleted_post', 'codesnippets_flush_sidebar_cache');
add_action('edited_term', 'codesnippets_flush_sidebar_cache');
add_action('created_term', 'codesnippets_flush_sidebar_cache');
add_action('delete_term', 'codesnippets_flush_sidebar_cache');

/**
 * Returns post IDs sharing the post's first category, excluding the post.
 */
function codesnippets_related_posts($post_id, $limit = 5)
{
	$post_id    = (int) $post_id;
	$categories = get_the_category($post_id);

	if (empty($categories)) {
		return [];
	}

	$category_id = (int) $categories[0]->term_id;
	$map         = codesnippets_sidebar_cache_get('related_map');

	if (!is_array($map)) {
		$map = [];
	}

	if (!isset($map[$category_id])) {
		$map[$category_id] = get_posts([
			'numberposts'      => 20,
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'category__in'     => [$category_id],
			'fields'           => 'ids',
			'suppress_filters' => false,
		]);

		codesnippets_sidebar_cache_set('related_map', $map);
	}

	$ids = array_values(array_diff((array) $map[$category_id], [$post_id]));

	return array_slice($ids, 0, (int) $limit);
}

/**
 * Returns random post IDs drawn from a cached pool of recent posts.
 */
function codesnippets_random_posts($exclude_id, $limit = 5)
{
	$pool = codesnippets_sidebar_cache_get('recent_ids_100');

	if (!is_array($pool)) {
		$pool = get_posts([
			'numberposts'      => 100,
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'fields'           => 'ids',
			'suppress_filters' => false,
		]);

		codesnippets_sidebar_cache_set('recent_ids_100', $pool);
	}

	$pool  = array_values(array_diff((array) $pool, [(int) $exclude_id]));
	$limit = (int) $limit;

	if (count($pool) <= $limit) {
		return $pool;
	}

	$keys = (array) array_rand($pool, $limit);
	$ids  = [];

	foreach ($keys as $key) {
		$ids[] = $pool[$key];
	}

	return $ids;
}

/**
 * Sanitizes the sidebar position setting.
 */
function codesnippets_sanitize_sidebar_position($input)
{
    $valid = ['left', 'right'];
    if (in_array($input, $valid, true)) {
        return $input;
    }
    return 'right';
}

/**
 * Sanitizes the snippet list style setting.
 */
function codesnippets_sanitize_list_style($input)
{
	return in_array($input, ['cards', 'rows'], true) ? $input : 'cards';
}

/**
 * Conditionally displays the sidebar based on its location and the Customizer setting.
 */
function codesnippets_display_sidebar($location)
{
    $sidebar_position = get_theme_mod('sidebar_position', 'right');

    if (
        ('before' === $location && 'left' === $sidebar_position) ||
        ('after' === $location && 'right' === $sidebar_position)
    ) {
        get_sidebar();
    }
}

/**
 * Builds a Font Awesome icon element
 */
function codesnippets_get_icon($name, $extra = '')
{
	$classes = trim($name . ' ' . $extra);

	return sprintf('<i class="%s" aria-hidden="true"></i>', esc_attr($classes));
}

/**
 * Prints a Font Awesome icon element.
 */
function codesnippets_icon($name, $extra = '')
{
	echo codesnippets_get_icon($name, $extra);
}

/**
 * Prints the page title block used above every snippet list.
 */
function codesnippets_page_head($title, $subtitle = '')
{
	echo '<div class="pub-head"><div>';
	printf('<h1 class="text-xl font-semibold tracking-tight text-slate-900">%s</h1>', $title);

	if ('' !== $subtitle) {
		printf('<p class="mt-1 text-[13.5px] text-slate-500">%s</p>', $subtitle);
	}

	echo '</div></div>';
}

/**
 * Returns the configured snippet list style.
 */
function codesnippets_list_style()
{
	return codesnippets_sanitize_list_style(get_theme_mod('snippet_list_style', 'cards'));
}

/**
 * Renders the posts in the current query as cards or as compact rows.
 */
function codesnippets_snippet_list($style = null, $empty_text = '')
{
	if (!have_posts()) {
		get_template_part('template-parts/empty-state', null, ['text' => $empty_text]);
		return;
	}

	$style = $style ? codesnippets_sanitize_list_style($style) : codesnippets_list_style();

	if ('rows' === $style) {
		echo '<div class="card divide-y divide-slate-100">';
		while (have_posts()) {
			the_post();
			get_template_part('template-parts/content', 'snippet-row');
		}
		echo '</div>';
		return;
	}

	echo '<div class="grid gap-4">';
	while (have_posts()) {
		the_post();
		get_template_part('template-parts/content', 'snippet');
	}
	echo '</div>';
}

/**
 * Renders a list of post IDs as compact rows inside a card.
 */
function codesnippets_render_row_list($post_ids)
{
	$post_ids = array_values(array_filter(array_map('intval', (array) $post_ids)));

	if (empty($post_ids)) {
		return;
	}

	$query = new WP_Query([
		'post__in'            => $post_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count($post_ids),
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	]);

	echo '<div class="card divide-y divide-slate-100">';
	while ($query->have_posts()) {
		$query->the_post();
		get_template_part('template-parts/content', 'snippet-row');
	}
	echo '</div>';

	wp_reset_postdata();
}
