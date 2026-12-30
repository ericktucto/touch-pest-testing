<?php

declare(strict_types=1);

use Touch\Application;
use Touch\Core\Kernel;

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

$app = Application::create(new Kernel(dirname(__DIR__)));

(require dirname(__DIR__) . '/routes.php')($app);

return $app;
