<?php
require_once __DIR__ . '/BaseRepository.php';

class CourseRepository extends BaseRepository
{
    public function all(): array
    {
        return $this->fetchAll(
            'SELECT c.*, d.name AS department_name, u.name AS university_name
               FROM courses c
               JOIN departments d ON d.department_id = c.department_id
               JOIN universities u ON u.university_id = d.university_id
              ORDER BY u.name, d.name, c.course_code');
    }

    public function byDepartment(int $departmentId): array
    {
        return $this->fetchAll('SELECT * FROM courses WHERE department_id = ? ORDER BY course_code', [$departmentId]);
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM courses WHERE course_id = ?', [$id]);
    }

    public function create(array $d): int
    {
        $this->run('INSERT INTO courses (department_id, course_code, course_name) VALUES (?, ?, ?)',
            [$d['department_id'], $d['course_code'], $d['course_name']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $this->run('UPDATE courses SET department_id = ?, course_code = ?, course_name = ? WHERE course_id = ?',
            [$d['department_id'], $d['course_code'], $d['course_name'], $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM courses WHERE course_id = ?', [$id]);
    }

    /** Same course code twice in one department is rejected. */
    public function codeExists(int $departmentId, string $code, int $ignoreId = 0): bool
    {
        return (int) $this->fetchValue(
            'SELECT COUNT(*) FROM courses WHERE department_id = ? AND course_code = ? AND course_id <> ?',
            [$departmentId, $code, $ignoreId]) > 0;
    }

    /** A course taught by a faculty member cannot be deleted (FR-23). */
    public function hasDependents(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM faculty_course WHERE course_id = ?', [$id]) > 0;
    }
}
