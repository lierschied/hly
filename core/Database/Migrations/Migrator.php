<?php

namespace Core\Database\Migrations;

use Core\ClassMapper;
use Throwable;

class Migrator
{

    private array $models;
    private string $sql;
    private array $columns = [];

    public function __construct()
    {
        $this->loadModels();
    }

    public function loadModels(): void
    {
        $classMapper = new ClassMapper();
        $classMapper->map(['App\\Models' => 'app/Models']);
        $this->models = array_keys($classMapper->classesWithinNamespace('App\\Models'));
    }

    public function generateSql(): string
    {
        //$dbs = new DBSchema();
        foreach ($this->models as $model) {
            try {
                $model = new ModelParser($model);
                $columns = $model->getColumns();
                foreach ($columns as $name => $refProperty) {
                    $this->columns[] = sprintf("%s %s", $name, $refProperty->asCreate());
                }

               /* if ($model->hasPrimary()) {
                    $primary = $model->getPrimary();
                    print_r($primary);
                    $this->columns[] = sprintf("PRIMARY KEY(`%s`)", $primary->name);
                }*/

                $this->sql = sprintf(/** @lang text */ "CREATE TABLE IF NOT EXISTS `%s` (\n%s\n);",
                    $model->getName(),
                    implode(",\n", $this->columns));
            } catch (Throwable $e) {
                echo $e->getMessage();
            }
        }

        return $this->sql;
    }

    private function createTableStmt(string $name): string
    {
        return "CREATE TABLE `{$name}`()";
    }


}