<?php

class Client
{

    use Model;
    protected $table = 'Client';
    protected $allowedColumns = ['ClientID','UserID','Fname','Lname','CliContactNo','Gender','CliMedCondition','CliFitnessGoal','TargetWeight','ActivityLevel','Image'];

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function uploadImage($file)
    {
        error_log("Upload attempt for file: " . print_r($file, true));
        $target_dir = "uploads/profile/clients"; // Relative path from public directory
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

    public function getClientByUserID($userID)
    {
        $query = "SELECT * FROM {$this->table} WHERE UserID = :userID";
        $params = ['userID' => $userID];
        return $this->query($query, $params);
    }

    public function getUserIDByClientID($clientID)
    {
        $query = "SELECT UserID FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getInfoByUserID($userID)
    {
        $query = "SELECT u.Email, u.DOB, u.StartDate, u.UserName
                  FROM {$this->table} c 
                  JOIN users u ON c.UserID = u.UserID 
                  WHERE c.UserID = :userID";
        $params = ['userID' => $userID];
        return $this->query($query, $params);
    }

    public function getClientInfo($clientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getTotalClients()
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->query($query);
        return !empty($result) ? $result[0]->total : 0;
    }
}
