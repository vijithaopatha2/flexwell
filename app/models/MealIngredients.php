<?php

class MealIngredients
{
    use Model;

    protected $table = 'MealIngredient';
    protected $allowedColumns = ['MealIngID','MealID', 'IngredientID', 'IngredientQuantity'];

    public function getIngredientByMealID($mealID)
    {
        $query = "SELECT mi.*, i.* 
                FROM {$this->table} mi 
                JOIN Ingredient i ON mi.IngredientID = i.IngredientID 
                WHERE mi.MealID = :mealID 
                ORDER BY mi.MealIngID ASC";
        $params = ['mealID' => $mealID];
        return $this->query($query, $params);
    }

    public function getAllIngredients()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function delete($mealId, $column = 'MealIngID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $mealId];
        return $this->query($query, $data);
    }

    public function insert($data)
    {
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);
        
        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }
}