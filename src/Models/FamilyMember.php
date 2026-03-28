<?php

class FamilyMember {
    private $conn;
    private $table_name = "family_members";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        // Now we explicitly insert the `id` along with everything else
        $query = "INSERT INTO " . $this->table_name . " 
                  (id, name, gender, birth_date, sort_order, status, photo, father_id, mother_id, spouse_id) 
                  VALUES (:id, :name, :gender, :birth_date, :sort_order, :status, :photo, :father_id, :mother_id, :spouse_id)";

        $stmt = $this->conn->prepare($query);

        // Bind the UUID to the primary ID field
        $stmt->bindParam(":id", $data['id']);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":birth_date", $data['birth_date']);
        $stmt->bindParam(":sort_order", $data['sort_order']);
        $stmt->bindParam(":status", $data['status']);
        $stmt->bindParam(":photo", $data['photo']);
        $stmt->bindParam(":father_id", $data['father_id']);
        $stmt->bindParam(":mother_id", $data['mother_id']);
        $stmt->bindParam(":spouse_id", $data['spouse_id']);

        if ($stmt->execute()) {
            // We return the UUID we generated instead of asking the database for it
            if (!empty($data['spouse_id'])) {
                $this->syncSpouse($data['id'], $data['spouse_id']);
            }
            return $data['id']; 
        }
        return false;
    }

    public function readAll() {
        // NEW: Sorts by manual order first, then birth date, then alphabetically
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY sort_order ASC, birth_date ASC, name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalCount($search = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        if (!empty($search)) {
            $query .= " WHERE name LIKE :search";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(':search', $searchTerm);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getPaginatedMembers($limit, $offset, $search = '') {
        $query = "SELECT * FROM " . $this->table_name;
        if (!empty($search)) {
            $query .= " WHERE name LIKE :search";
        }
        $query .= " ORDER BY sort_order ASC, birth_date ASC, name ASC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(':search', $searchTerm);
        }
        
        // PDO requires integer parameters for LIMIT and OFFSET
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $old_data = $this->readOne($id);

        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, gender = :gender, birth_date = :birth_date, sort_order = :sort_order, 
                      status = :status, photo = :photo, father_id = :father_id, 
                      mother_id = :mother_id, spouse_id = :spouse_id 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":birth_date", $data['birth_date']);
        $stmt->bindParam(":sort_order", $data['sort_order']);
        $stmt->bindParam(":status", $data['status']);
        $stmt->bindParam(":photo", $data['photo']);
        $stmt->bindParam(":father_id", $data['father_id']);
        $stmt->bindParam(":mother_id", $data['mother_id']);
        $stmt->bindParam(":spouse_id", $data['spouse_id']);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            if ($old_data['spouse_id'] != $data['spouse_id']) {
                if (!empty($old_data['spouse_id'])) {
                    $this->removeSpouseLink($old_data['spouse_id']);
                }
                if (!empty($data['spouse_id'])) {
                    $this->syncSpouse($id, $data['spouse_id']);
                }
            }
            return true;
        }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    private function syncSpouse($member1_id, $member2_id) {
        $query = "UPDATE " . $this->table_name . " SET spouse_id = :spouse_id WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":spouse_id", $member1_id);
        $stmt->bindParam(":id", $member2_id);
        $stmt->execute();
    }

    private function removeSpouseLink($id) {
        $query = "UPDATE " . $this->table_name . " SET spouse_id = NULL WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
    public function getStatistics() {
        // Use a single SQL query to calculate all totals instantly
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male,
                    SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female,
                    SUM(CASE WHEN status = 'Alive' THEN 1 ELSE 0 END) as alive,
                    SUM(CASE WHEN status = 'Deceased' THEN 1 ELSE 0 END) as deceased
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Ensure values aren't null if the database is completely empty
        return [
            'total' => $result['total'] ?? 0,
            'male' => $result['male'] ?? 0,
            'female' => $result['female'] ?? 0,
            'alive' => $result['alive'] ?? 0,
            'deceased' => $result['deceased'] ?? 0
        ];
    }

    public function getRecentMembers($limit = 5) {
        // Fetch the newest members added to the system
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}