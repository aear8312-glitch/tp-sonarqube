<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Classe;

$classe = new Classe();
echo '2 + 3 = ' . $classe->additionner(2, 3) . PHP_EOL;