<?php

namespace Core\Console\commands;

use Core\ClassMapper;
use Core\Console\Command;
use Core\Console\CommandInterface;
use Core\Container\Container;
use Core\Database\Migrations\Migrator;
use Core\Env;
use Core\Exceptions\ContainerException;
use Core\Shared\Shared;
use JetBrains\PhpStorm\NoReturn;
use ReflectionException;


class CreateMigration extends Command
{
    /**
     * @throws ReflectionException
     * @throws ContainerException
     */
    #[NoReturn] public function run(): void
    {
        $migrator = new Migrator();
        $sql = $migrator->generateSql();

        $filename = time() . ".sql";
        $path = __ROOT__ . '/db/migrations/';
        //file_put_contents($path . $filename, $sql);

    }

    public function validateArguments(): void
    {
    }

    public function help(): string
    {
        return "create:migration";
    }

}