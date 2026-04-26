<?php

class ClientDietLogs
{
    use Model;

    protected $table = 'ClientDietLogs';
    protected $allowedColumns = ['LogID','ClientID','PlanID','MealID','DessertID','LogDate','IsCompleted','IsDessert'];

    public function getDietLogs($userID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $userID];
        return $this->query($query, $params);
    }

    public function addDietLog($data)
    {
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function getTodayLogs($clientID) {
        $date = date('Y-m-d');
        $query = "SELECT * FROM ClientDietLogs 
                  WHERE ClientID = :clientID 
                  AND DATE(LogDate) = :date";
                  
        return $this->query($query, [
            'clientID' => $clientID,
            'date' => $date
        ]);
    }
}