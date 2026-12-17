<?php

namespace Core\Console\commands;

use Core\Console\Cli;
use Core\Console\Command;
use Core\Console\CommandInterface;
use JetBrains\PhpStorm\NoReturn;

class Help extends Command implements CommandInterface
{
    #[NoReturn] public function run(): void
    {
        // TODO: Implement run() method.
    }

    public function validateArguments(): void
    {
        // TODO: Implement validateArguments() method.
    }

    public function help(): string
    {
        return "TODO: Implement help() method.";
    }
}