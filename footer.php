<?php
/**
 * The template for displaying the footer.
 */

codesnippets_display_sidebar('after');

?>
        </div>
    </main>

    <footer class="pub-foot print-hidden">
        &copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>
    </footer>

    <button
      id="scroll-to-top-btn"
      type="button"
      aria-label="<?php echo esc_attr__('Scroll to top', 'codesnippets'); ?>"
      class="hidden fixed bottom-5 right-5 grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm hover:bg-slate-50 hover:text-slate-900 print-hidden"
    >
      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
      </svg>
    </button>

    <?php wp_footer(); ?>
</body>
</html>
