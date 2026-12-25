<?php
declare(strict_types=1);

/**
 * Module 7 - staff accounts (academic supervisors) and student supervision.
 * Staff live in their own table so student registration is unchanged.
 */
final class Staff
{
    public function __construct(private Database $db) {}

    public function profile(int $id): array|false
    {
        return $this->db->run(
            'SELECT id, staff_no, full_name, email, role, department FROM staff WHERE id = ?', [$id]
        )->fetch();
    }

    public function authenticate(string $email, string $password): int|false
    {
        $row = $this->db->run('SELECT id, password_hash FROM staff WHERE email = ?', [$email])->fetch();
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return false;
        }
        return (int) $row['id'];
    }

    /** Give a student the supervisor with the fewest students. Does nothing if one is already assigned. */
    public function assign(int $student): void
    {
        $this->db->run(
            'INSERT IGNORE INTO supervision (student_id, supervisor_id)
             SELECT ?, s.id FROM staff s
             LEFT JOIN supervision v ON v.supervisor_id = s.id
             WHERE s.role = ?
             GROUP BY s.id
             ORDER BY COUNT(v.student_id), s.id
             LIMIT 1',
            [$student, 'supervisor']
        );
    }

    /** One student's profile, only if this supervisor supervises them. */
    public function student(int $supervisor, int $student): array|false
    {
        return $this->db->run(
            'SELECT st.id, st.full_name, st.matric, st.email, st.programme, st.semester, st.phone, v.assigned_at
             FROM supervision v JOIN students st ON st.id = v.student_id
             WHERE v.supervisor_id = ? AND v.student_id = ?',
            [$supervisor, $student]
        )->fetch();
    }

    /** The academic supervisor of a student, for the student's Feedback page. */
    public function supervisorOf(int $student): array|false
    {
        return $this->db->run(
            'SELECT s.full_name, s.email, s.staff_no, s.department
             FROM supervision v JOIN staff s ON s.id = v.supervisor_id
             WHERE v.student_id = ?',
            [$student]
        )->fetch();
    }

    /** Students assigned to a supervisor, with their placement and documents waiting for review. */
    public function students(int $supervisor): array
    {
        return $this->db->run(
            "SELECT st.id, st.full_name, st.matric, st.email, st.programme, st.semester, v.assigned_at,
                    p.status AS placement, p.position, c.name AS company,
                   (SELECT COUNT(*) FROM documents d WHERE d.student_id = st.id AND d.status = 'Uploaded') AS pending,
                   (SELECT COUNT(*) FROM logbook l WHERE l.student_id = st.id AND l.status = 'Submitted') AS logbooks_pending
             FROM supervision v
             JOIN students st ON st.id = v.student_id
             LEFT JOIN placements p ON p.student_id = st.id
             LEFT JOIN companies c ON c.id = p.company_id
             WHERE v.supervisor_id = ?
             ORDER BY st.full_name",
            [$supervisor]
        )->fetchAll();
    }
}
