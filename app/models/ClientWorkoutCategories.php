<?php

class ClientWorkoutCategories{
    
    use Model;

    protected $table = 'ClientWorkoutCategories';
    protected $allowedColumns = ['CategoryID','ClientPlanID','Name','Frequency','Note'];

    public function getCategoriesByPlanID($planID){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :planID ORDER BY CategoryID ASC";
        $params = ['planID' => $planID];
        return $this->query($query, $params);
    }

    public function create($categoryData){
        $keys = array_keys($categoryData);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $categoryData);
    
    }
    public function update($categoryID, $name, $frequency, $note){
        $query = "UPDATE {$this->table} SET Name = :name, Frequency = :frequency, Note = :note WHERE CategoryID = :categoryID";
        $params = [
            'categoryID' => $categoryID,
            'name' => $name,
            'frequency' => $frequency,
            'note' => $note
        ];
        return $this->query($query, $params);
    }
    public function delete($categoryID){
        $query = "DELETE FROM {$this->table} WHERE CategoryID = :categoryID";
        $params = ['categoryID' => $categoryID];
        return $this->query($query, $params);
    }
}