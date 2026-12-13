<?php
require_once __DIR__ . '/BaseRepository.php';

class FacultyRepository extends BaseRepository
{
    /**
     * Search + filter (FR-08, FR-09). $f may contain: name, university_id, department_id, course_id, expertise_id.
     * Empty filters are ignored.
     */
    public function search(array $f = []): array
    {
        $sql = 'SELECT fm.*, d.name AS department_name, u.name AS university_name, u.university_id
                  FROM faculty_members fm
                  JOIN departments d ON d.department_id = fm.department_id
                  JOIN universities u ON u.university_id = d.university_id
                 WHERE 1 = 1';
        $p = [];

        if (!empty($f['name'])) {
            $sql .= " AND CONCAT(fm.first_name, ' ', fm.last_name) LIKE ?";
            $p[] = '%' . $f['name'] . '%';
        }
        if (!empty($f['university_id'])) {
            $sql .= ' AND u.university_id = ?';
            $p[] = $f['university_id'];
        }
        if (!empty($f['department_id'])) {
            $sql .= ' AND fm.department_id = ?';
            $p[] = $f['department_id'];
        }
        if (!empty($f['course_id'])) {
            $sql .= ' AND EXISTS (SELECT 1 FROM faculty_course fc WHERE fc.faculty_id = fm.faculty_id AND fc.course_id = ?)';
            $p[] = $f['course_id'];
        }
        if (!empty($f['expertise_id'])) {
            $sql .= ' AND EXISTS (SELECT 1 FROM faculty_expertise fe WHERE fe.faculty_id = fm.faculty_id AND fe.expertise_id = ?)';
            $p[] = $f['expertise_id'];
        }
        $sql .= ' ORDER BY fm.last_name, fm.first_name';
        return $this->fetchAll($sql, $p);
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT fm.*, d.name AS department_name, u.name AS university_name, u.university_id
               FROM faculty_members fm
               JOIN departments d ON d.department_id = fm.department_id
               JOIN universities u ON u.university_id = d.university_id
              WHERE fm.faculty_id = ?', [$id]);
    }

    public function getCourses(int $id): array
    {
        return $this->fetchAll(
            'SELECT c.* FROM courses c JOIN faculty_course fc ON fc.course_id = c.course_id
              WHERE fc.faculty_id = ? ORDER BY c.course_code', [$id]);
    }

    public function getExpertise(int $id): array
    {
        return $this->fetchAll(
            'SELECT e.expertise_id AS id, e.name FROM expertise_areas e
               JOIN faculty_expertise fe ON fe.expertise_id = e.expertise_id
              WHERE fe.faculty_id = ? ORDER BY e.name', [$id]);
    }

    public function getInterests(int $id): array
    {
        return $this->fetchAll(
            'SELECT i.interest_id AS id, i.name FROM professional_interests i
               JOIN faculty_interest fi ON fi.interest_id = i.interest_id
              WHERE fi.faculty_id = ? ORDER BY i.name', [$id]);
    }

    public function create(array $d): int
    {
        $this->run(
            'INSERT INTO faculty_members (department_id, first_name, last_name, academic_title, email, phone, office, biography)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$d['department_id'], $d['first_name'], $d['last_name'], $d['academic_title'] ?: null,
             $d['email'], $d['phone'] ?: null, $d['office'] ?: null, $d['biography'] ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $this->run(
            'UPDATE faculty_members SET department_id = ?, first_name = ?, last_name = ?, academic_title = ?,
                    email = ?, phone = ?, office = ?, biography = ? WHERE faculty_id = ?',
            [$d['department_id'], $d['first_name'], $d['last_name'], $d['academic_title'] ?: null,
             $d['email'], $d['phone'] ?: null, $d['office'] ?: null, $d['biography'] ?: null, $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM faculty_members WHERE faculty_id = ?', [$id]);
    }

    /** Duplicate emails are rejected (FR-22). $ignoreId lets a faculty member keep his own email on update. */
    public function emailExists(string $email, int $ignoreId = 0): bool
    {
        return (int) $this->fetchValue(
            'SELECT COUNT(*) FROM faculty_members WHERE email = ? AND faculty_id <> ?', [$email, $ignoreId]) > 0;
    }

    /**
     * Save the links of one faculty member (UC-15). Old links are removed and the new ones inserted
     * inside one transaction, so a failure leaves the database unchanged (NFR-07).
     */
    public function saveAssociations(int $id, array $courseIds, array $expertiseIds, array $interestIds): void
    {
        $this->db->beginTransaction();
        try {
            $this->replaceLinks('faculty_course', 'course_id', $id, $courseIds);
            $this->replaceLinks('faculty_expertise', 'expertise_id', $id, $expertiseIds);
            $this->replaceLinks('faculty_interest', 'interest_id', $id, $interestIds);
            $this->db->commit();
        } catch (Throwable $ex) {
            $this->db->rollBack();
            throw $ex;
        }
    }

    // table/column names below are fixed strings written in this file, not user input
    private function replaceLinks(string $table, string $column, int $facultyId, array $ids): void
    {
        $this->run("DELETE FROM {$table} WHERE faculty_id = ?", [$facultyId]);
        foreach (array_unique($ids) as $linkedId) {
            $this->run("INSERT INTO {$table} (faculty_id, {$column}) VALUES (?, ?)", [$facultyId, $linkedId]);
        }
    }

    public function count(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM faculty_members');
    }
}
