<?php

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();

$context['cases'] = Timber::get_posts();

Timber::render(
    'archive-case.twig',
    $context
);