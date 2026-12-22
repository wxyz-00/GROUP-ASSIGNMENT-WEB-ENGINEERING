<?php
declare(strict_types=1);

/** Shared database connection. */
final class Database
{
    private PDO $pdo;

    public function __construct()
    {
        $host = getenv('MYINTERN_DB_HOST') ?: '127.0.0.1';
        $port = getenv('MYINTERN_DB_PORT') ?: '3306';
        $name = getenv('MYINTERN_DB_NAME') ?: 'myintern_lab';
        $user = getenv('MYINTERN_DB_USER') ?: 'root';
        $password = getenv('MYINTERN_DB_PASS');
        $this->pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            $user, $password === false ? '' : $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    public function run(string $sql, array $values = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);
        return $statement;
    }

    public function newId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    /** Lock the student row while editing. */
    public function edit(int $student, callable $operation): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->run('SELECT id FROM students WHERE id = ? FOR UPDATE', [$student])->fetch();
            $operation();
            $this->pdo->commit();
        } catch (Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
    }
}
