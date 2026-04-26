<?php

class Ingredient
{
    use Model;
    protected $table = 'Ingredient';
    protected $allowedColumns = [ 'IngredientName', 'PortionDescription','PortionWeight','Calories', 'Carbs','Fat','Protein','UpdatedDate'];

    public function getAllIngredients()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getIngredientById($IngredientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE IngredientID = :IngredientID";
        $params = ['IngredientID' => $IngredientID];
        $result = $this->query($query, $params);

        return $result[0] ?? null;
    }

    public function isIngExist($IngredientName){
        $query = "SELECT * FROM {$this->table} WHERE IngredientName = :IngredientName";
        $params = ['IngredientName' => $IngredientName];
        $result = $this-> query($query,$params);

        return $result ? true : false;
    }

    public function hasReferences($IngredientID)
    {
        $query = "SELECT COUNT(*) as count FROM MealIngredient WHERE IngredientID = :IngredientID";
        $params = ['IngredientID' => $IngredientID];
        $result = $this->query($query, $params);
        
        return $result[0]->count > 0;
    }

    public function insert($data)
    {
        // Prepare the SQL query
        $columns = implode(", ", array_keys($data));
        $values = ":" . implode(", :", array_keys($data));
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$values})";

        // Debug log
        error_log("Model".$query);
        error_log(print_r($data, true));

        // Execute the query
        $result = $this->query($query, $data);
        return $result !== false;

    }

    public function deleteIngd($IngredientID)
    {
        if(isset($IngredientID)) {
            $result = $this->delete($IngredientID, 'IngredientID');
            return $result; 
        }
        return false;
    }
}