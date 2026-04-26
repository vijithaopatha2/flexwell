<?php

class Trainer{
    use Model;

    protected $table = 'Trainer';
    protected $allowedColumns = ['TrainerID','TrainerSpecialize','UserID'];

    public function getTrainerIdByUserID($userID){
        $query = "SELECT TrainerID FROM {$this->table} WHERE UserID = :userID";
        $params = ['userID'=>$userID];
        $result = $this->query($query, $params);

        return !empty($result) ? $result[0]->TrainerID : null;

    }

    public function getTrainerWithUser($trainerID){
        $query = "SELECT TrainerID, UserID FROM {$this->table} WHERE TrainerID = :trainerID";
        $params = ['trainerID'=>$trainerID];
        $result = $this->query($query, $params);
        return !empty($result) ? $result[0] : null;
    }

    public function getTrainerInfo($id){
        $query = "SELECT * FROM {$this->table} WHERE TrainerID = :id";
        $params = ['id'=>$id];
        return $this->query($query, $params);
    }

    public function uploadImage($file)
    {
        error_log("Upload attempt for file: " . print_r($file, true));
        $target_dir = "uploads/profile/trainer"; // Relative path from public directory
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

    public function getTotalTrainers(){
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->query($query);
        return !empty($result) ? $result[0]->total : 0;
    }
    public function getTrainerUtilization()
{
    $query = "SELECT COUNT(*) as total FROM {$this->table}";
    $result = $this->query($query);
    return !empty($result) ? 100 : 0; // Always return 100% if trainers exist
}

}