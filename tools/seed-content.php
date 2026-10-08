<?php
/**
 * Seeds a throwaway WordPress install with snippet content for design checks.
 */

require_once __DIR__ . '/wp-load.php';

if (php_sapi_name() !== 'cli') {
	exit('CLI only');
}

switch_theme('codesnippets');
update_option('blogname', 'Code Snippets');
update_option('permalink_structure', '/%postname%/');
flush_rewrite_rules();

$languages = ['JavaScript' => 'javascript', 'PHP' => 'php', 'Rust' => 'rust', 'Klingon' => 'klingon'];

foreach ($languages as $name => $slug) {
	if (!term_exists($slug, 'language')) {
		wp_insert_term($name, 'language', ['slug' => $slug]);
	}
}

$category_ids = [];

foreach (['Frontend', 'Backend', 'Tooling'] as $category_name) {
	$existing       = term_exists($category_name, 'category');
	$category_ids[] = $existing
		? (int) $existing['term_id']
		: (int) wp_insert_term($category_name, 'category')['term_id'];
}

$code = "function greet(name) {\n  // say hello\n  const greeting = `Hello, \${name}!`;\n  console.log(greeting);\n  return 42;\n}\n";

for ($i = 1; $i <= 14; $i++) {
	$language = array_keys($languages)[$i % 4];
	$post_id  = wp_insert_post([
		'post_title'   => "Snippet number {$i}",
		'post_content' => $code,
		'post_excerpt' => "A short description of snippet number {$i}, long enough to wrap on a narrow screen.",
		'post_status'  => 'publish',
		'post_type'    => 'post',
	]);

	// Post 7 stays uncategorised and language-less to exercise the empty branches.
	if (7 === $i) {
		continue;
	}

	wp_set_post_categories($post_id, [$category_ids[$i % 3]], false);
	wp_set_object_terms($post_id, $languages[$language], 'language');
	wp_set_post_tags($post_id, ['snippet', strtolower($language), "batch-{$i}"]);
}

echo "seeded\n";
