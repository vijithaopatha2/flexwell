<?php 

class Desserts{
    use Model;

    protected $table = 'Desserts';
    protected $columns = ['DessertID','DessertName','Image','Calories','Carbs','Fat','Protein','PortionDescription','PortionWeight','UpdatedDate'];

    public function getAll(){
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getDessertByID($id){
        $query = "SELECT * FROM {$this->table} WHERE DessertID = :id ";
        $params = ['id'=>$id];
        return $this->query($query, $params);
    }

    public function IsDessertExist($dessertName){
        $query = "SELECT * FROM {$this->table} WHERE DessertName = :dessertName";
        $params = ['dessertName'=> $dessertName];
        return $this->query($query,$params);
    }

    public function create($data){
        
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }
    public function edit($dessertID, $dessertName, $unit, $image){
        $query = "UPDATE {$this->table} SET DessertName = :dessertName, Unit = :unit, Image = :image WHERE DessertID = :dessertID";
        $params = [
            'dessertID' => $dessertID,
            'dessertName' => $dessertName,
            'unit' => $unit,
            'image' => $image
        ];
        return $this->query($query, $params);
    }
    public function delete($dessertID){
        $query = "DELETE FROM {$this->table} WHERE DessertID = :dessertID";
        $params = ['dessertID' => $dessertID];
        return $this->query($query, $params);
    }
}