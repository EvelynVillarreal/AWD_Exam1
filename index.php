<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Database::bootORM();

require __DIR__ . '/index.html';