<?php
/**
 * Template part for the empty state of a snippet list.
 *
 * @param array $args {
 *     @type string $text Message shown to the visitor.
 * }
 */

$text = isset($args['text']) && '' !== $args['text']
    ? $args['text']
    : __('No snippets here yet.', 'codesnippets');
?>
<div class="empty">
    <?php codesnippets_icon('fa-solid fa-folder-open', 'text-[34px] text-slate-300'); ?>
    <p class="mt-3.5 text-[13.5px] text-slate-500"><?php echo esc_html($text); ?></p>
</div>
