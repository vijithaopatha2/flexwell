<?php

class MealInstructions
{
    use Model;

    protected $table = 'MealInstructions';
    protected $allowedColumns = ['MealID', 'StepNumber', 'InstrucText'];

    public function getInstructionsByMealID($mealID)
    {
        $query = "SELECT * FROM {$this->table} WHERE MealID = :mealID ORDER BY StepNumber ASC";
        $params = ['mealID' => $mealID];
        return $this->query($query, $params);
    }

    public function delete($mealId, $column = 'MealID')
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