<?php
/**
 * The template for displaying all single posts.
 */

get_header(); ?>

<div class="lg:col-span-2">

    <?php if (have_posts()) : while (have_posts()) : the_post();
        $categories = get_the_category();
        $languages  = get_the_terms(get_the_ID(), 'language');

        // Null when the term has no Prism grammar behind it; the snippet then
        // renders unhighlighted rather than asking the browser for a component
        // that does not exist.
        $grammar = codesnippets_prism_language(get_the_ID());
    ?>

    <article class="card">
        <div class="card-body">
            <div class="flex flex-wrap items-start gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900"><?php the_title(); ?></h1>
                <?php if ($languages && !is_wp_error($languages)) : ?>
                    <a href="<?php echo esc_url(get_term_link($languages[0])); ?>" class="chip chip-brand ml-auto mt-1">
                        <?php codesnippets_icon('fa-solid fa-language'); ?><?php echo esc_html($languages[0]->name); ?>
                    </a>
                <?php endif; ?>
            </div>

            <p class="mt-2 max-w-[68ch] text-[13.5px] text-slate-500"><?php echo esc_html(get_the_excerpt()); ?></p>

            <?php $code_class = $grammar ? ' class="language-' . esc_attr($grammar['id']) . '"' : ''; ?>
            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 bg-slate-50 p-4">
                <pre class="!m-0 !bg-transparent !p-0"><code id="code-content"<?php echo $code_class; ?>><?php echo esc_html(get_the_content(null, false, $post)); ?></code></pre>
            </div>

            <div class="act-row print-hidden">
                <button id="copy-code-btn" type="button" class="btn btn-primary btn-sm">
                    <?php codesnippets_icon('fa-solid fa-clipboard'); ?> <span class="btn-label"><?php echo esc_html__('Copy code', 'codesnippets'); ?></span>
                </button>
                <button id="download-btn" type="button" data-filename="<?php echo esc_attr($post->post_name); ?>.txt" class="btn btn-quiet btn-sm">
                    <?php codesnippets_icon('fa-solid fa-download'); ?> <span class="btn-label"><?php echo esc_html__('Download', 'codesnippets'); ?></span>
                </button>
                <button id="print-btn" type="button" class="btn btn-quiet btn-sm">
                    <?php codesnippets_icon('fa-solid fa-print'); ?> <span class="btn-label"><?php echo esc_html__('Print', 'codesnippets'); ?></span>
                </button>
                <button id="share-btn" type="button" data-shortlink="<?php echo esc_url(wp_get_shortlink()); ?>" class="btn btn-quiet btn-sm">
                    <?php codesnippets_icon('fa-solid fa-link'); ?> <span class="btn-label"><?php echo esc_html__('Share', 'codesnippets'); ?></span>
                </button>
            </div>

            <div class="meta-row items-center print-hidden">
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
        </div>
    </article>

    <?php
    $related = codesnippets_related_posts(get_the_ID(), 5);

    if (!empty($related) && !empty($categories)) :
    ?>
    <section class="mt-6 print-hidden">
        <h2 class="mb-3 flex items-center gap-2 px-4 text-[13px] font-semibold text-slate-900">
            <?php codesnippets_icon('fa-solid fa-folder', 'text-slate-400'); ?>
            <?php
            printf(
                /* translators: %s: category name. */
                esc_html__('More in %s', 'codesnippets'),
                esc_html($categories[0]->name)
            );
            ?>
        </h2>
        <?php codesnippets_render_row_list($related); ?>
    </section>
    <?php endif; ?>

    <?php
    $random = codesnippets_random_posts(get_the_ID(), 5);

    if (!empty($random)) :
    ?>
    <section class="mt-6 print-hidden">
        <h2 class="mb-3 flex items-center gap-2 px-4 text-[13px] font-semibold text-slate-900">
            <?php codesnippets_icon('fa-solid fa-shuffle', 'text-slate-400'); ?>
            <?php echo esc_html__('Random picks', 'codesnippets'); ?>
        </h2>
        <?php codesnippets_render_row_list($random); ?>
    </section>
    <?php endif; ?>

    <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>
