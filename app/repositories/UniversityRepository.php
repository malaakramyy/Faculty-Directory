<?php
require_once __DIR__ . '/BaseRepository.php';

class UniversityRepository extends BaseRepository
{
    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM universities ORDER BY name');
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM universities WHERE university_id = ?', [$id]);
    }

    public function create(array $d): int
    {
        $this->run('INSERT INTO universities (name, city, website) VALUES (?, ?, ?)',
            [$d['name'], $d['city'] ?: null, $d['website'] ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $this->run('UPDATE universities SET name = ?, city = ?, website = ? WHERE university_id = ?',
            [$d['name'], $d['city'] ?: null, $d['website'] ?: null, $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM universities WHERE university_id = ?', [$id]);
    }

    /** A university that still has departments cannot be deleted (FR-23). */
    public function hasDependents(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM departments WHERE university_id = ?', [$id]) > 0;
    }

    public function count(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM universities');
    }
}
