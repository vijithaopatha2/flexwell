<?php

class Equipment
{
    use Model;

    protected $table = 'Equipments';
    protected $primaryKey = 'EquipmentID';
    protected $allowedColumns = [
        'EquipmentName',
        'Description',
        'Image'
    ];

    public function getAllEquipments()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY EquipmentID";
        return $this->query($query);
    }

    public function getEquipmentById($equipmentID)
    {
        $query = "SELECT * FROM {$this->table} WHERE EquipmentID = :equipmentID";
        $params = ['equipmentID' => $equipmentID];
        return $this->query($query, $params);
    }

    public function getCategoryNameById($equipmentID) 
    {
        $query = "SELECT EquipmentName FROM {$this->table} WHERE EquipmentID = :equipmentID";
        $params = ['equipmentID' => $equipmentID];
        $result = $this->query($query, $params);

        // Return the category name if found, otherwise return null
        return $result[0]->EquipmentName ?? null;
    }

    public function insertEquipment($data)
    {
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }
    public function uploadImage($file)
    {
        error_log("Upload attempt for file: " . print_r($file, true));
        $target_dir = "uploads/equipments/"; // Relative path from public directory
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

    public function IsEuipExist($name){
        $query = "SELECT * FROM {$this->table} WHERE EquipmentName = :name";
        $params = ['name'=> $name];
        return $this->query($query, $params);
    }

    public function updateEquipment($equipmentID, $data)
    {
        return $this->update($equipmentID, $data, $this->primaryKey);
    }

    public function checkEquipmentInUse($equipmentId)
    {
        $query = "SELECT COUNT(*) as count FROM Exercises WHERE EquipmentID = :equipmentID";
        $params = ['equipmentID' => $equipmentId];
        $result = $this->query($query, $params);
        return $result[0]->count > 0;
    }
}