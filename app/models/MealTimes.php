<?php 

class MealTimes
{
    use Model;

    protected $table = 'MealTimes';
    protected $columns = ['MealTimeID','MealTime','MealTimeDescription'];

    public function getAllMealTimes()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY MealTimeID ASC";
        return $this->query($query);
    }

    public function getMealTimeByID($mealTimeID)
    {
        $query = "SELECT * FROM {$this->table} WHERE MealTimeID = :mealTimeID";
        $params = ['mealTimeID' => $mealTimeID];
        return $this->query($query, $params);
    }

    public function getMealTimeByName($mealTime)
    {
        $query = "SELECT * FROM {$this->table} WHERE MealTime = :mealTime";
        $params = ['mealTime' => $mealTime];
        return $this->query($query, $params);
    }
}