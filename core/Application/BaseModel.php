<?php

namespace Core\Application;

use Core\Database\Attributes\Column;
use Core\Database\QueryBuilder;
use ReflectionAttribute;
use ReflectionClass;

/**
 * @property string $table override table name
 * @property string $idColumn override id column name
 */
abstract class BaseModel
{
    protected static string $tableName;
    protected static array $hidden = [];
    private static array $allowed = [];

    public function __construct()
    {
    }

    /**
     * Returns a model based on given id, without hidden/private fields
     * @param int $id
     * @return false|static
     */
    public static function get(int $id): false|static
    {
        $qb = new QueryBuilder();

        return $qb
            ->select(...static::getColumns())
            ->from(static::getTableName())
            ->where(static::getIdColumn(), $id)
            ->fetchObject(static::class);
    }

    /**
     * Used to get Model by id and with hidden/private fields e.g. 'password'
     * @param int $id
     * @param string ...$column
     * @return false|static
     */
    public static function getWith(int $id, string ...$column): false|static
    {
        $qb = new QueryBuilder();

        return $qb
            ->select(...static::getColumns(), ...$column)
            ->from(static::getTableName())
            ->where(static::getIdColumn(), $id)
            ->fetchObject(static::class);
    }

    /**
     * @return array<string>
     */
    public static function getColumns(): array
    {
        $ref = new ReflectionClass(static::class);
        $properties = $ref->getProperties();
        $columns = [];
        foreach ($properties as $property) {
            $attributes = $property->getAttributes(Column::class);
            /* @var ReflectionAttribute<Column> $column */
            $column = array_shift($attributes);
            if ($column !== null && (!$column->newInstance()->hidden || in_array($property->getName(), static::$allowed, true))) {
                $columns[] = $property->getName();
            }
        }
        return $columns;
    }

    /**
     * Returns the default table name
     * @return string
     */
    private static function getName(): string
    {
        return basename(str_replace('\\', '/', static::class));
    }

    /**
     * @return string id column name
     */
    public static function getIdColumn(): string
    {
        return static::$idColumn ?? 'id';
    }

    /**
     * Get a model by column (needs to be unique, eg. username, email etc.)
     *
     * @param string $column
     * @param string $where
     * @return false|static
     */
    public static function findBy(string $column, string $where): false|static
    {
        $qb = new QueryBuilder();
        return $qb->select(...static::getColumns())
            ->from(static::getTableName())
            ->where($column, $where)
            ->fetchObject(static::class);
    }

    /**
     * Returns the defined database table name of the Model
     * default is the Model lowercase classname
     * @return string
     */
    public static function getTableName(): string
    {
        return static::$tableName ?? strtolower(static::getName());
    }

    /**
     * @param string $column
     * @return void
     */
    public static function allow(string $column): void
    {
        static::$allowed[] = $column;
    }

    public function save(): void
    {
        $values = [];
        foreach ([] as $col) {
            $values[$col] = $this->$col;
        }
    }
}
