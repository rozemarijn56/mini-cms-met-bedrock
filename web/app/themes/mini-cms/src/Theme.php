<?php

declare(strict_types=1);

namespace MiniCms;

final class Theme 
{
    public function boot() : void {
        add_action('after_setup_theme', [$this, 'setup']);
    }

    public function setup(): void 
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('responsive-embeds');
        add_theme_support('align-wide');

        register_nav_menus([
            'primary' => __('Hoofdnavigatie', 'mini-cms'),
            'footer' => __('Footernavigatie', 'mini-cms'),
        ]);
    }
}