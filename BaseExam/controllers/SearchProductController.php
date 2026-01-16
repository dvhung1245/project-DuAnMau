<?php
require_once PATH_MODEL . 'SearchModel.php';

class SearchProductController {
    private $model;

    public function __construct($db) {
        $this->model = new SearchModel($db);
        if (!isset($_SESSION)) session_start();
    }

    public function search() {
        $q = trim($_GET['q'] ?? '');
        $results = $q === '' ? [] : $this->model->search($q);
        // load view trong layouts/search
        include PATH_VIEW . 'layouts/search/results.php';
    }
}
