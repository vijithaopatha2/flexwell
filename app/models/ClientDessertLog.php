<?php

class ClientDessertLog{
    use Model;

    protected $table = 'ClientDessertLog';
    protected $allowedColumns = ['LogID', 'ClientID','PlanID', 'DessertID', 'LogDate', 'IsCompleted'];

    public function getDietLogs($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $_SESSION['USER']->UserID];
        return $this->query($query, $params);
    }

    public function addDessertLog($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }
}