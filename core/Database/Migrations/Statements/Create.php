<?php

namespace Core\Database\Migrations\Statements;

class Create extends Statement
{
    private array $fields = [];

    public function __construct(private string $tableName)
    {
    }

    public function setField(string $name, string $type, array $options): void
    {
        $this->fields[] = sprintf("`%s` %s %s", $name, $type, implode(' ', $options));
    }

    public function getSql(): string
    {
        return sprintf(/** @lang text */ "CREATE TABLE `%s` (%s);",
            $this->tableName,
            implode(',', $this->fields));
    }
}