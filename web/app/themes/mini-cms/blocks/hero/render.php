<?php

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();

$context['block'] = $block;
$context['fields'] = get_fields() ?: [];
$context['is_preview'] = $is_preview ?? false;

Timber::render('blocks/hero.twig', $context);