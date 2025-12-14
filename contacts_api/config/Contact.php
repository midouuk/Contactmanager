<?php
class Contact {
    private $db;
    private $table = 'contacts';

    public function __construct($database) {
        $this->db = $database;
    }

    // Récupérer tous les contacts
    public function getAll() {
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC';
        $result = $this->db->query($query);

        if (!$result) {
            return null;
        }

        $contacts = [];
        while ($row = $result->fetch_assoc()) {
            $contacts[] = $row;
        }

        return $contacts;
    }

    // Récupérer un contact par ID
    public function getById($id) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Créer un nouveau contact
    public function create($data) {
        $query = 'INSERT INTO ' . $this->table . ' 
                  (first_name, last_name, phone_number, email, address) 
                  VALUES (?, ?, ?, ?, ?)';

        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            return ['success' => false, 'message' => 'Erreur de préparation: ' . $this->db->error];
        }

        $stmt->bind_param('sssss', 
            $data['first_name'],
            $data['last_name'],
            $data['phone_number'],
            $data['email'],
            $data['address']
        );

        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->db->insert_id, 'message' => 'Contact créé avec succès'];
        } else {
            return ['success' => false, 'message' => 'Erreur: ' . $stmt->error];
        }
    }

    // Mettre à jour un contact
    public function update($id, $data) {
        $query = 'UPDATE ' . $this->table . ' 
                  SET first_name = ?, last_name = ?, phone_number = ?, email = ?, address = ? 
                  WHERE id = ?';

        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            return ['success' => false, 'message' => 'Erreur de préparation: ' . $this->db->error];
        }

        $stmt->bind_param('sssssi', 
            $data['first_name'],
            $data['last_name'],
            $data['phone_number'],
            $data['email'],
            $data['address'],
            $id
        );

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Contact mis à jour avec succès'];
        } else {
            return ['success' => false, 'message' => 'Erreur: ' . $stmt->error];
        }
    }

    // Supprimer un contact
    public function delete($id) {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = ?';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Contact supprimé avec succès'];
        } else {
            return ['success' => false, 'message' => 'Erreur: ' . $stmt->error];
        }
    }

    // Rechercher des contacts
    public function search($keyword) {
        $query = 'SELECT * FROM ' . $this->table . ' 
                  WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone_number LIKE ? 
                  ORDER BY created_at DESC';

        $stmt = $this->db->prepare($query);
        $searchTerm = '%' . $keyword . '%';
        $stmt->bind_param('ssss', $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();

        $contacts = [];
        while ($row = $result->fetch_assoc()) {
            $contacts[] = $row;
        }

        return $contacts;
    }
}
?>
