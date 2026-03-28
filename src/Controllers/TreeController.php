<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/FamilyMember.php';

class TreeController {
    private $db;
    private $memberModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->memberModel = new FamilyMember($this->db);
    }

    public function index() {
        $members = $this->memberModel->readAll();
        
        $possibleRoots = [];
        $lookup = [];
        
        foreach ($members as $member) {
            $member['children_nodes'] = [];
            $lookup[$member['id']] = $member;
            
            // Assume people without parents are possible roots
            if (empty($member['father_id']) && empty($member['mother_id'])) {
                $possibleRoots[] = $member;
            }
        }

        // Establish children
        foreach ($members as $member) {
            if (!empty($member['father_id']) && isset($lookup[$member['father_id']])) {
                $lookup[$member['father_id']]['children_nodes'][] = $member['id'];
            }
            if (!empty($member['mother_id']) && isset($lookup[$member['mother_id']])) {
                if (!in_array($member['id'], $lookup[$member['mother_id']]['children_nodes'])) {
                    $lookup[$member['mother_id']]['children_nodes'][] = $member['id'];
                }
            }
        }

        $selectedRootId = $_GET['root_id'] ?? ($possibleRoots[0]['id'] ?? null);
        
        $treeData = [];
        if ($selectedRootId && isset($lookup[$selectedRootId])) {
            $treeData = $this->formatNode($selectedRootId, $lookup);
        }

        require __DIR__ . '/../Views/tree/index.php';
    }

    private function formatNode($id, &$lookup) {
        $member = $lookup[$id];
        
        $hasSpouse = !empty($member['spouse_id']) && isset($lookup[$member['spouse_id']]);
        
        $statusStyle = $member['status'] === 'Deceased' ? 'bg-gray-200 border-gray-300' : 'bg-white border-brand-blue';
        
        // Use strict 400px for couples and 180px for singles
        $nodeWidth = $hasSpouse ? 400 : 180;
        
        // Main wrapper with strict pixel width
        $html = '<div style="width: ' . $nodeWidth . 'px; display: flex; justify-content: center; align-items: center; gap: 8px;">';
        
        // Primary Person (Locked to 180px)
        $html .= '<div class="px-4 py-3 rounded-xl border-2 shadow-sm flex flex-col justify-center items-center text-center ' . $statusStyle . '" style="width: 180px; min-height: 90px; box-sizing: border-box;">';
        $html .= '<div class="font-bold text-gray-800 text-sm whitespace-normal break-words w-full">' . htmlspecialchars($member['name']) . '</div>';
        if ($member['birth_date']) { $html .= '<div class="text-xs text-gray-500 mt-1">' . date('Y', strtotime($member['birth_date'])) . '</div>'; }
        $html .= '</div>';

        // Spouse Box (Locked to 180px)
        if ($hasSpouse) {
            $spouse = $lookup[$member['spouse_id']];
            $spouseStyle = $spouse['status'] === 'Deceased' ? 'bg-gray-200 border-gray-300' : 'bg-green-50 border-green-400';
            
            $html .= '<div class="text-gray-400 font-bold" style="width: 20px; text-align: center;">+</div>';
            
            $html .= '<div class="px-4 py-3 rounded-xl border-2 shadow-sm flex flex-col justify-center items-center text-center ' . $spouseStyle . '" style="width: 180px; min-height: 90px; box-sizing: border-box;">';
            $html .= '<div class="font-bold text-gray-800 text-sm whitespace-normal break-words w-full">' . htmlspecialchars($spouse['name']) . '</div>';
            $html .= '<div class="text-xs text-gray-500 mt-1">Spouse</div>';
            $html .= '</div>';
        }
        
        $html .= '</div>';

        // Pass the class to Treant
        $node = [
            'innerHTML' => $html,
            'HTMLclass' => $hasSpouse ? 'couple-node' : 'single-node'
        ];

        // Combine children
        $childrenIds = $member['children_nodes'];
        if ($hasSpouse) {
            $spouseChildren = $lookup[$member['spouse_id']]['children_nodes'];
            $childrenIds = array_unique(array_merge($childrenIds, $spouseChildren));
        }

        if (!empty($childrenIds)) {
            $node['children'] = [];
            foreach ($childrenIds as $childId) {
                $node['children'][] = $this->formatNode($childId, $lookup);
            }
        }

        return $node;
    }
}