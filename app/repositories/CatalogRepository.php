<?php
require_once __DIR__ . '/BaseRepository.php';

/**
 * One repository for both catalogs (the abstract "CatalogEntry" class in the class diagram):
 *   expertise areas     -> table expertise_areas,       key expertise_id, link table faculty_expertise
 *   professional interests -> table professional_interests, key interest_id, link table faculty_interest
 */
class CatalogRepository extends BaseRepository
{
    private string $table;
    private string $idColumn;
    private string $linkTable;

    public function __construct(string $type)
    {
        parent::__construct();
        // table names come from this fixed list only (never from user input)
        if ($type === 'interest') {
            $this->table = 'professional_interests';
            $this->idColumn = 'interest_id';
            $this->linkTable = 'faculty_interest';
        } else {
            $this->table = 'expertise_areas';
            $this->idColumn = 'expertise_id';
            $this->linkTable = 'faculty_expertise';
        }
    }

    public function all(): array
    {
        return $this->fetchAll("SELECT {$this->idColumn} AS id, name FROM {$this->table} ORDER BY name");
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne("SELECT {$this->idColumn} AS id, name FROM {$this->table} WHERE {$this->idColumn} = ?", [$id]);
    }

    public function create(string $name): void
    {
        $this->run("INSERT INTO {$this->table} (name) VALUES (?)", [$name]);
    }

    public function rename(int $id, string $name): void
    {
        $this->run("UPDATE {$this->table} SET name = ? WHERE {$this->idColumn} = ?", [$name, $id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM {$this->table} WHERE {$this->idColumn} = ?", [$id]);
    }

    public function nameExists(string $name, int $ignoreId = 0): bool
    {
        return (int) $this->fetchValue(
            "SELECT COUNT(*) FROM {$this->table} WHERE name = ? AND {$this->idColumn} <> ?", [$name, $ignoreId]) > 0;
    }

    public function hasDependents(int $id): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM {$this->linkTable} WHERE {$this->idColumn} = ?", [$id]) > 0;
    }
}
