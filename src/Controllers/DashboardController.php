<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/FamilyMember.php';

class DashboardController {
    private $db;
    private $memberModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->memberModel = new FamilyMember($this->db);
    }

    public function index() {
        // Fetch the data from the model
        $stats = $this->memberModel->getStatistics();
        $recentMembers = $this->memberModel->getRecentMembers(5);
        
        // Load the view
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}