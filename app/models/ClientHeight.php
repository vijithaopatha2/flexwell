<?php

class ClientHeight{
    use Model;

    protected $table = 'ClientHeight';
    protected $allowedColumns = ['ClientHID','ClientID','ClientHeight','UpdatedDate'];

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function getLatestHeightByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID ORDER BY UpdatedDate DESC LIMIT 1";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getHeightByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function delete($id){
        $query = "DELETE FROM {$this->table} WHERE ClientHID = :id";
        $params = ['id'=>$id];
        return $this->query($query,$params);
    }
}