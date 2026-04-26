<?php

class ClientWeight{
    use Model;

    protected $table = 'ClientWeight';
    protected $allowedColumns = ['ClientWID','ClientID','Weight','UpdatedDate'];

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function getLatestWeightByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID ORDER BY UpdatedDate DESC LIMIT 1";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getWeightByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function delete($id){
        $query = "DELETE FROM {$this->table} WHERE ClientWID = :id";
        $params = ['id'=>$id];
        return $this->query($query,$params);
    }
}