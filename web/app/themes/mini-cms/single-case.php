<?php

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();

$context['case'] = Timber::get_post();

Timber::render(
    'single-case.twig',
    $context
);