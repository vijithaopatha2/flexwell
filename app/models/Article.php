<?php
class Article {
    use Model;

    protected $table = 'articles';

    protected $allowedColumns = [
        'title', 
        'summary', 
        'content', 
        'cover_image', 
        'category', 
        'status', 
        'trainer_id', 
        'created_at', 
        'updated_at'
    ];

    // Get all articles (latest first)
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $this->query($query);
    }

    // Find an article by its ID
    public function findById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $params = ['id' => $id];
        return $this->query($query, $params);
    }
    public function findByTrainerId($trainer_id) {
        $query = "SELECT * FROM {$this->table} WHERE trainer_id = :trainer_id";
        $params = ['trainer_id' => $trainer_id];
        return $this->query($query, $params);
    }
    public function getFirstFourArticles() {
            $query = "SELECT * FROM {$this->table} WHERE status ='published' ORDER BY created_at DESC LIMIT 4";
            return $this->query($query);
        }
    
    // Create a new article
    public function create($data) {
        return $this->insert($data);
    }

    // Edit/update an article by ID
    public function updateArticle($id, $data) {
        return $this->update($id, $data);
    }    

    // Delete an article by ID
    public function deleteArticle($id) {
        return $this->delete($id, 'id');
    }

    public function uploadImage($file)
    {
        error_log("Upload attempt for file: " . print_r($file, true));
        $target_dir = "uploads/articles/"; // Relative path from public directory
        $storage_dir = $_SERVER['DOCUMENT_ROOT'] . '/Flexwell/public/' . $target_dir;
        
        if (!file_exists($storage_dir)) {
            mkdir($storage_dir, 0777, true);
            error_log("Created directory: " . $storage_dir);
        }
        
        $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $imageFileType;
        $target_file = $storage_dir . $newFileName;
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            error_log("File uploaded successfully to: " . $target_file);
            return $target_dir . $newFileName; // Return relative path
        }
        
        error_log("Upload failed. Error: " . $file["error"]);
        return false;
    }
}