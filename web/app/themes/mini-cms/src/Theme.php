<?php

declare(strict_types=1);

namespace MiniCms;

use MiniCms\PostTypes\CasePostType;
use MiniCms\Taxonomies\CaseCategoryTaxonomy;

final class Theme 
{
    public function boot() : void {
        add_action('after_setup_theme', [$this, 'setup']);
        add_action('init', [$this, 'registerContentTypes']);

    }

    public function setup(): void 
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('responsive-embeds');
        add_theme_support('align-wide');
        add_theme_support('editor-styles');


        register_nav_menus([
            'primary' => __('Hoofdnavigatie', 'mini-cms'),
            'footer' => __('Footernavigatie', 'mini-cms'),
        ]);
    }

    public function registerContentTypes(): void
    {
        (new CasePostType())->register();
        (new CaseCategoryTaxonomy())->register();
    }
}