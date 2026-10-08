<?php
/**
 * The template for displaying the header.
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="h-full">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('h-full bg-slate-100 text-slate-800'); ?>>
<?php wp_body_open(); ?>

    <header class="pub-header-sticky print-hidden">
        <div class="mx-auto flex h-14 max-w-[1120px] items-center gap-3 px-5">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2.5 text-[15px] font-semibold tracking-tight text-slate-900">
                <span class="grid h-[26px] w-[26px] place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 text-xs text-white">
                    <?php codesnippets_icon('fa-solid fa-terminal'); ?>
                </span>
                <?php bloginfo('name'); ?>
            </a>
            <span class="flex-1"></span>
        </div>
    </header>

    <main class="pub-main">
        <div class="grid grid-cols-1 gap-7 lg:grid-cols-3 lg:gap-9">

        <?php codesnippets_display_sidebar('before'); ?>
