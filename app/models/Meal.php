<?php

class Meal
{
    use Model;

    protected $table = 'Meal';
    protected $allowedColumns = ['MealID', 'MealName', 'MCategoryID','MealImage','Calories','Carbs','Fat','Protein'];

    public function findAll()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getMealByID($mealID)
    {
        $query = "SELECT m.*, mc.MCategoryName 
                FROM {$this->table} m 
                LEFT JOIN MealCategories mc ON m.MCategoryID = mc.MCategoryID 
                WHERE m.MealID = :mealID";
        $params = ['mealID' => $mealID];
        return $this->query($query, $params);
    }

    public function firstCategory($conditions = [])
    {
        $sql = "SELECT m.*, c.MCategoryName 
                FROM {$this->table} m
                LEFT JOIN MealCategories mc ON m.MCategoryID = mc.MCategoryID 
                WHERE 1=1";
        $params = [];

        foreach ($conditions as $key => $value) {
            $sql .= " AND e.$key = :$key";
            $params[":$key"] = $value;
        }

        $result = $this->query($sql, $params);
        return $result ? $result[0] : null;
    }

    public function uploadImage($file)
    {
        error_log("Upload attempt for file: " . print_r($file, true));
        $base_path = $_SERVER['DOCUMENT_ROOT'] . '/Flexwell';
        $target_dir = $base_path . "/public/uploads/meals/";
        //$target_dir = ROOT . "/uploads/meals/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
            error_log("Created directory: " . $target_dir);
        }
        
        $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $newFileName;
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            error_log("File uploaded successfully to: " . $target_file);
            return $target_file;
        }
        
        error_log("Upload failed. Error: " . $file["error"]);
        return false;
    }
}

?>