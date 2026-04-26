<?php 

class ClientDietGoals{
    use Model;

    protected $table = 'ClientDietGoals';
    protected $allowedColumns = ['GoalID','ClientPlanID','MealPDay','Calories','Protein','Carbs','Fat'];

    public function getDietGoalsByClientPlanID($clientPlanID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :clientPlanID";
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
}