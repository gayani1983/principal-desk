<?php

use Filament\Facades\Filament;
use Filament\Panel;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

/** @var Panel|null $panel */
$panel = Filament::getPanel('admin');

if ($panel === null) {
    throw new RuntimeException('Admin panel not registered.');
}

Filament::setCurrentPanel($panel);
Filament::bootCurrentPanel();

foreach ($panel->buildNavigation() as $group) {
    echo 'Group: '.($group->getLabel() ?? 'NULL').PHP_EOL;

    foreach ($group->getItems() as $item) {
        echo ' - '.$item->getLabel().PHP_EOL;

        foreach ($item->getChildItems() as $child) {
            echo '    * '.$child->getLabel().PHP_EOL;
        }
    }

    echo str_repeat('-', 40).PHP_EOL;
}
