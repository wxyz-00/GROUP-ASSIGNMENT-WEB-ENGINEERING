<?php
declare(strict_types=1);

final class CompanyController
{
    public function __construct(private Company $companies) {}

    public function directory(bool $json): void
    {
        $term = mb_substr(field('q', $_GET), 0, 100);
        $state = mb_substr(field('state', $_GET), 0, 50);
        $area = mb_substr(field('area', $_GET), 0, 80);
        $results = $this->companies->search($term, $state, $area);
        $count = count($results);
        // Use the same results for normal and live search.
        ob_start();
        require __DIR__ . '/../views/results.php';
        $html = ob_get_clean();
        if ($json) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(compact('count', 'html'), JSON_THROW_ON_ERROR);
            return;
        }
        $states = array_unique(array_column($this->companies->all(), 'state'));
        sort($states);
        $areas = $this->companies->areas();
        view('companies', 'Company directory', compact('term', 'state', 'area', 'states', 'areas', 'count', 'html'));
    }
}
