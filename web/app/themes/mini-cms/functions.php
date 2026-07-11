<?php

declare(strict_types=1);

use MiniCms\Theme;
use Timber\Timber;

if(!class_exists(Timber::class)) {
    add_action('admin_notices', static function (): void {
        echo '<div class="notice notice-error">';
        echo '<p>Timber is niet geinstalleerd. Voer composer install uit.</p>';
        echo '</div>';
    });

    return;
}

Timber::init();

$theme = new Theme();
$theme->boot();