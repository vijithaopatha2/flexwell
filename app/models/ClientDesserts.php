<?php

class ClientDesserts
{
    use Model;
    
    protected $table = 'ClientDesserts';
    protected $allowedColumns = ['ClientDessertID', 'ClientPlanID', 'DessertID','Amount','MealtimeID'];

    public function getClientDessertsByClientPlanID($clientPlanID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :clientPlanID
        ORDER BY ClientDessertID ASC";
        $params = ['clientPlanID' => $clientPlanID];
        return $this->query($query, $params);
    }

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function hasRef($dessertID){
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE DessertID = :dessertID";
        $params = ['dessertID' => $dessertID];
        $result = $this->query($query, $params);
        
        return $result[0]->count > 0;
    }

    public function delete($clientDessertID, $column = 'ClientDessertID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $clientDessertID];
        return $this->query($query, $data);
    }   

}