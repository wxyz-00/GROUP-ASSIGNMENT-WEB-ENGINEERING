<?php
declare(strict_types=1);

final class Company
{
    public function __construct(private Database $db) {}

    public function all(): array
    {
        return $this->db->run('SELECT id, name, city, state FROM companies ORDER BY name')->fetchAll();
    }

    public function areas(): array
    {
        return $this->db->run('SELECT DISTINCT area FROM opportunities ORDER BY area')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function opportunity(int $id): array|false
    {
        return $this->db->run('SELECT company_id, title FROM opportunities WHERE id = ? AND openings > 0',
            [$id])->fetch();
    }

    public function search(string $term, string $state, string $area): array
    {
        // Search the company and opportunity details.
        return $this->db->run(
            "SELECT o.id, o.title, o.area, o.work_mode, o.openings, c.id AS company_id,
                    c.name, c.city, c.state, c.description
             FROM companies c JOIN opportunities o ON o.company_id = c.id
             WHERE o.openings > 0 AND (? = '' OR c.state = ?) AND (? = '' OR o.area = ?)
               AND LOCATE(?, CONCAT_WS(' ', c.name, c.city, c.state, c.description, o.area, o.title, o.work_mode)) > 0
             ORDER BY c.name, o.title",
            [$state, $state, $area, $area, $term]
        )->fetchAll();
    }
}
