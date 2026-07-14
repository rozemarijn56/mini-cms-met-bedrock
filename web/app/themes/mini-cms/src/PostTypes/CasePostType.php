<?php

declare(strict_types=1);

namespace MiniCms\PostTypes;

final class CasePostType
{
    public const POST_TYPE = 'case';

    public function register(): void 
    {
        register_post_type(
            self::POST_TYPE,
            [
                'labels' => [
                    'name'                  =>__('cases', 'mini-cms'),
                    'singular_name'         =>__('case', 'mini-cms'),
                    'menu_name'             =>__('cases', 'mini-cms'),
                    'name_admin_bar'        =>__('case', 'mini-cms'),
                    'add_new'               =>__('Nieuwe Case', 'mini-cms'),
                    'add_new_item'          =>__('Nieuwe Case Toevoegen', 'mini-cms'),
                    'edit_item'             =>__('Case Bewerken', 'mini-cms'),
                    'new_item'              =>__('Nieuwe Case', 'mini-cms'),
                    'view_item'             =>__('Case Bekijken', 'mini-cms'),
                    'view_items'            =>__('Cases Bekijken', 'mini-cms'),
                    'search_items'          =>__('Case zoeken', 'mini-cms'),
                    'not_found'             =>__('Geen cases gevonden', 'mini-cms'),
                    'not_found_in_trash'    =>__('Geen cases gevonden in de prullenbak', 'mini-cms'),
                    'all_items'             =>__('Alle Cases', 'mini-cms'),
                    'attributes'            =>__('Case Eigenschappen', 'mini-cms'),
                    'featured_image'        => __('Uitgelichte afbeelding', 'mini-cms'),
                    'set_featured_image'    => __('Uitgelichte afbeelding instellen', 'mini-cms'),
                    'remove_featured_image' => __('Uitgelichte afbeelding verwijderen', 'mini-cms'),
                    'use_featured_image'    => __('Als uitgelichte afbeelding gebruiken', 'mini-cms'),
                ],
                'public'    => true,
                'show_in_rest' => true,
                'has_archive' => true,
                'rewrite' => [
                    'slug' => 'cases',
                    'with_front' => false
                ],
                'menu_icon' => 'dashicons-portfolio',
                'menu_position' => 20,
                'supports' => [
                    'title',
                    'editor',
                    'excerpt',
                    'thumbnail',
                    'revisions'
                ],
                'publicly_queryable' => true,
                'show_ui' => true,
                'show_in_menu' => true,
                'query_var' => true,
                'capability_type'=> 'post',
                'hierarchical' => false,
            ],
        );
    }
}