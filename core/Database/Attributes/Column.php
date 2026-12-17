<?php

namespace Core\Database\Attributes;

use Attribute;
use Core\Database\DataType;

#[Attribute]
class Column
{
    public function __construct(
        private readonly DataType $dataType = DataType::VARCHAR,
        public bool               $nullable = false,
        public ?string            $default = null,
        public bool               $hidden = false,
    )
    {
    }

    public function getDataType(): DataType
    {
        return $this->dataType;
    }

    public function asCreate(): string
    {
        $create = $this->dataType->value;
        if ($this->default !== null) {
            $create .= " DEFAULT $this->default";
        }
        if (!$this->nullable) {
            $create .= " NOT NULL";
        }
        return $create;
    }
}