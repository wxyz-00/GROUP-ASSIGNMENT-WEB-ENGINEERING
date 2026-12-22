<?php
declare(strict_types=1);

final class Student
{
    public function __construct(private Database $db) {}

    public function profile(int $id): array|false
    {
        return $this->db->run(
            'SELECT id, full_name, matric, email, programme, semester, phone, role
             FROM students WHERE id = ? AND role = ?', [$id, 'student']
        )->fetch();
    }

    public function authenticate(string $email, string $password): int|false
    {
        $row = $this->db->run(
            'SELECT id, password_hash FROM students WHERE email = ? AND role = ?',
            [$email, 'student']
        )->fetch();
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return false;
        }
        return (int) $row['id'];
    }

    public function save(array $fields, ?int $id = null, ?string $password = null): int
    {
        // Only save fields from the form.
        $values = [
            $fields['full_name'], $fields['matric'], $fields['email'],
            $fields['programme'], $fields['semester'], $fields['phone'],
        ];
        try {
            if ($id === null) {
                $values[] = password_hash($password, PASSWORD_DEFAULT);
                $this->db->run(
                    'INSERT INTO students (full_name, matric, email, programme, semester, phone, password_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?)', $values
                );
                return $this->db->newId();
            }
            $values[] = $id;
            $this->db->run(
                'UPDATE students SET full_name = ?, matric = ?, email = ?, programme = ?,
                 semester = ?, phone = ? WHERE id = ?', $values
            );
            return $id;
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                throw new DomainException('That email or matric number is already registered.');
            }
            throw $e;
        }
    }
}
