<?php

namespace App\Reports\Design;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SchemaInspector
{
    public function __construct(private ConnectionInterface $connection) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getSchemaOverview(): array
    {
        $database = $this->connection->getDatabaseName();

        $tables = $this->fetchTables($database);
        $columns = $this->fetchColumns($database);
        $foreignKeys = $this->fetchForeignKeys($database);

        $referencedBy = $this->buildReverseForeignKeys($foreignKeys);

        $tableMap = $tables->map(function (array $table) use ($columns, $foreignKeys, $referencedBy) {
            $tableName = $table['name'];

            $tableColumns = $columns->filter(fn (array $column) => $column['table'] === $tableName)->values();

            $outgoing = $foreignKeys->filter(fn (array $fk) => $fk['table'] === $tableName)->values()->all();
            $incoming = $referencedBy->get($tableName, collect())->values()->all();

            return [
                'name' => $tableName,
                'label' => Str::headline(str_replace('_', ' ', $tableName)),
                'type' => $table['type'],
                'columns' => $tableColumns->map(function (array $column) use ($outgoing) {
                    $isPrimary = $column['key'] === 'PRI';
                    $foreignKey = collect($outgoing)
                        ->first(fn (array $fk) => $fk['column'] === $column['name']);

                    return [
                        'name' => $column['name'],
                        'label' => Str::headline(str_replace('_', ' ', $column['name'])),
                        'type' => $column['data_type'],
                        'column_type' => $column['column_type'],
                        'nullable' => $column['nullable'],
                        'default' => $column['default'],
                        'is_primary' => $isPrimary,
                        'is_unique' => $column['key'] === 'UNI',
                        'is_foreign_key' => $foreignKey !== null,
                        'references' => $foreignKey ? Arr::only($foreignKey, ['referenced_table', 'referenced_column']) : null,
                    ];
                })->all(),
                'foreign_keys' => $outgoing,
                'referenced_by' => $incoming,
            ];
        });

        return $tableMap->sortBy('name')->values()->all();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function fetchTables(string $database): Collection
    {
        $rows = $this->connection->select(
            'SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? ORDER BY TABLE_NAME',
            [$database]
        );

        return collect($rows)->map(fn ($row) => [
            'name' => $row->TABLE_NAME,
            'type' => $row->TABLE_TYPE,
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function fetchColumns(string $database): Collection
    {
        $rows = $this->connection->select(
            'SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, COLUMN_DEFAULT, IS_NULLABLE, COLUMN_KEY
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ?
             ORDER BY TABLE_NAME, ORDINAL_POSITION',
            [$database]
        );

        return collect($rows)->map(fn ($row) => [
            'table' => $row->TABLE_NAME,
            'name' => $row->COLUMN_NAME,
            'data_type' => $row->DATA_TYPE,
            'column_type' => $row->COLUMN_TYPE,
            'default' => $row->COLUMN_DEFAULT,
            'nullable' => $row->IS_NULLABLE === 'YES',
            'key' => $row->COLUMN_KEY,
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function fetchForeignKeys(string $database): Collection
    {
        $rows = $this->connection->select(
            'SELECT
                TABLE_NAME,
                COLUMN_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME,
                CONSTRAINT_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
            [$database]
        );

        return collect($rows)->map(fn ($row) => [
            'table' => $row->TABLE_NAME,
            'column' => $row->COLUMN_NAME,
            'referenced_table' => $row->REFERENCED_TABLE_NAME,
            'referenced_column' => $row->REFERENCED_COLUMN_NAME,
            'constraint' => $row->CONSTRAINT_NAME,
        ]);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $foreignKeys
     * @return Collection<string, Collection<int, array<string, mixed>>>
     */
    protected function buildReverseForeignKeys(Collection $foreignKeys): Collection
    {
        return $foreignKeys
            ->groupBy('referenced_table')
            ->map(fn (Collection $items) => $items->map(fn (array $fk) => [
                'table' => $fk['table'],
                'column' => $fk['column'],
                'referenced_table' => $fk['referenced_table'],
                'referenced_column' => $fk['referenced_column'],
                'constraint' => $fk['constraint'],
            ]));
    }
}
