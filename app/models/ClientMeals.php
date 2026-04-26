<?php

class ClientMeals
{
    use Model;

    protected $table = 'ClientMeals';
    protected $allowedColumns = ['ClientMealID', 'ClientPlanID', 'MealID','MealTimeID'];

    public function getClientMealsByClientPlanID($clientPlanID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :clientPlanID
        ORDER BY ClientMealID ASC";
        $params = ['clientPlanID' => $clientPlanID];
        return $this->query($query, $params);
    }

    public function getMealsbyMealID($mealID){
        $query = "SELECT *FROM {$this->table} WHERE MealID = :mealID";
        $params = ['mealID'=>$mealID];
        return $this->query($query,$params);
    }

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function delete($clientMealID, $column = 'ClientMealID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $clientMealID];
        return $this->query($query, $data);
    }
}