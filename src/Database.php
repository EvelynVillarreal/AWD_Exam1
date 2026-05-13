<?php

namespace App;

use PDO;
use Illuminate\Database\Capsule\Manager as Capsule;

class Database
{
    private static ?PDO $instance = null;

    public static function bootORM(): void
    {
        $capsule = new Capsule;

        $capsule->addConnection([
            'driver'   => getenv('DB_CONNECTION') ?: 'pgsql',
            'host'     => getenv('DB_HOST'),
            'port'     => getenv('DB_PORT') ?: '6543',
            'database' => getenv('DB_DATABASE') ?: 'postgres',
            'username' => getenv('DB_USERNAME'),
            'password' => getenv('DB_PASSWORD'),
            'charset'  => 'utf8',
            'prefix'   => '',
            'schema'   => getenv('DB_SCHEMA') ?: 'public',
        ]);

        $capsule->setAsGlobal();
        $capsule->bootEloquent();
    }
}