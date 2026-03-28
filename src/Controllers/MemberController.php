<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/FamilyMember.php';

class MemberController {
    private $db;
    private $memberModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->memberModel = new FamilyMember($this->db);
    }

    public function index() {
        // 1. Get Search and Pagination parameters from the URL
        $search = isset($_GET['search']) ? htmlspecialchars(strip_tags($_GET['search'])) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        
        // 2. Set how many members per page (12 fits beautifully in a 3-column grid)
        $limit = 12; 
        $offset = ($page - 1) * $limit;

        // 3. Do the math
        $totalMembers = $this->memberModel->getTotalCount($search);
        $totalPages = ceil($totalMembers / $limit);
        
        // 4. Fetch the data
        // Only the 12 members for the current page/search
        $paginatedMembers = $this->memberModel->getPaginatedMembers($limit, $offset, $search);
        
        // ALL members (required for the Modal dropdowns to work properly)
        $allMembers = $this->memberModel->readAll(); 

        require __DIR__ . '/../Views/members/index.php';
    }

    // Keep your UUID generator function here
    private function generateUuidv4() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); 
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); 
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function store($postData) {
        if (!empty($postData['name']) && !empty($postData['gender'])) {
            
            $data = [
                'name' => htmlspecialchars(strip_tags($postData['name'])),
                'gender' => htmlspecialchars(strip_tags($postData['gender'])),
                'birth_date' => !empty($postData['birth_date']) ? $postData['birth_date'] : null,
                'sort_order' => isset($postData['sort_order']) && $postData['sort_order'] !== '' ? (int)$postData['sort_order'] : 0,
                'status' => $postData['status'] ?? 'Alive',
                'photo' => null, 
                'father_id' => !empty($postData['father_id']) ? $postData['father_id'] : null,
                'mother_id' => !empty($postData['mother_id']) ? $postData['mother_id'] : null,
                'spouse_id' => !empty($postData['spouse_id']) ? $postData['spouse_id'] : null,
            ];

            // If a UUID string was passed, we are Editing. If empty, we are Adding!
            if (!empty($postData['id'])) {
                $this->memberModel->update($postData['id'], $data);
            } else {
                // Generate the UUID and make it the primary ID!
                $data['id'] = $this->generateUuidv4();
                $this->memberModel->create($data);
            }
            
            header("Location: /family-tree-app/public/members");
            exit;
        }
    }
}