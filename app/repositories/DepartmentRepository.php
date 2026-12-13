<?php
require_once __DIR__ . '/BaseRepository.php';

class DepartmentRepository extends BaseRepository
{
    /** All departments with their university name. */
    public function all(): array
    {
        return $this->fetchAll(
            'SELECT d.*, u.name AS university_name
               FROM departments d JOIN universities u ON u.university_id = d.university_id
              ORDER BY u.name, d.name');
    }

    public function byUniversity(int $universityId): array
    {
        return $this->fetchAll(
            'SELECT d.*, (SELECT COUNT(*) FROM faculty_members f WHERE f.department_id = d.department_id) AS faculty_count
               FROM departments d WHERE d.university_id = ? ORDER BY d.name', [$universityId]);
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT d.*, u.name AS university_name
               FROM departments d JOIN universities u ON u.university_id = d.university_id
              WHERE d.department_id = ?', [$id]);
    }

    public function create(array $d): int
    {
        $this->run('INSERT INTO departments (university_id, name) VALUES (?, ?)', [$d['university_id'], $d['name']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $this->run('UPDATE departments SET university_id = ?, name = ? WHERE department_id = ?',
            [$d['university_id'], $d['name'], $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM departments WHERE department_id = ?', [$id]);
    }

    /** A department with faculty members or courses cannot be deleted (FR-23). */
    public function hasDependents(int $id): bool
    {
        $faculty = (int) $this->fetchValue('SELECT COUNT(*) FROM faculty_members WHERE department_id = ?', [$id]);
        $courses = (int) $this->fetchValue('SELECT COUNT(*) FROM courses WHERE department_id = ?', [$id]);
        return $faculty + $courses > 0;
    }
}
