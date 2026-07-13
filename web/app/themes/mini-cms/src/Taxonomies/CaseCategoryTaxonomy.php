<?php

declare(strict_types=1);

namespace MiniCms\Taxonomies;

use MiniCms\PostTypes\CasePostType;

final class CaseCategoryTaxonomy
{
    public const TAXONOMY = 'case_category';

    public function register(): void
    {
        register_taxonomy(
            self::TAXONOMY,
            [CasePostType::POST_TYPE],
            [
                'labels' => [
                    'name'              => __('Casecategorieën', 'mini-cms'),
                    'singular_name'     => __('Casecategorie', 'mini-cms'),
                    'search_items'      => __('Casecategorieën zoeken', 'mini-cms'),
                    'all_items'         => __('Alle casecategorieën', 'mini-cms'),
                    'parent_item'       => __('Bovenliggende categorie', 'mini-cms'),
                    'parent_item_colon' => __('Bovenliggende categorie:', 'mini-cms'),
                    'edit_item'         => __('Casecategorie bewerken', 'mini-cms'),
                    'update_item'       => __('Casecategorie bijwerken', 'mini-cms'),
                    'add_new_item'      => __('Nieuwe casecategorie toevoegen', 'mini-cms'),
                    'new_item_name'     => __('Naam nieuwe casecategorie', 'mini-cms'),
                    'menu_name'         => __('Categorieën', 'mini-cms'),
                ],
                'public'            => true,
                'hierarchical'      => true,
                'show_in_rest'      => true,
                'show_admin_column' => true,
                'rewrite'           => [
                    'slug'       => 'case-categorie',
                    'with_front' => false,
                ],
            ]
        );
    }
}