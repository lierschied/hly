<?php

namespace Core\Database\Migrations;

use Core\Database\Attributes\Column;
use Core\Database\Attributes\Table;
use Core\Database\DataType;
use ReflectionClass;
use ReflectionException;

class ModelParser
{
    private PropertyParser $properties;
    private ?Table $tableAttribute = null;

    /**
     * @var Column[]
     */
    private array $columns = [];
    private ReflectionClass $reflectionClass;

    /**
     * @throws ReflectionException
     */
    public function __construct(private readonly string $name)
    {
        $this->reflectionClass = new ReflectionClass($this->name);
        $this->properties = new PropertyParser($this->reflectionClass);
        $this->setColumns();
        $this->setTableAttribute();
    }

    private function setColumns(): void
    {
        foreach ($this->properties as $property) {
            $array = $property->getAttributes(Column::class);
            $column = array_shift($array);
            if ($column !== null) {
                $this->columns[toSnakeCase($property->getName())] = $column->newInstance();
            }
        }
    }

    public function getPrimary(): array
    {
        return array_filter($this->columns, static fn ($v) => $v->getDataType() === DataType::PRIMARY);
    }

    public function hasPrimary(): bool
    {
        return $this->getPrimary() !== null;
    }

    public function getName(): string
    {
        return $this->tableAttribute->name ?? toSnakeCase($this->reflectionClass->getShortName());
    }

    private function setTableAttribute(): void
    {
        $attributes = $this->reflectionClass->getAttributes(Table::class);
        $table = array_shift($attributes);
        if ($table instanceof \ReflectionAttribute) {
            $this->tableAttribute = $table->newInstance();
        }
    }

    public function getProperties(): PropertyParser
    {
        return $this->properties;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

}