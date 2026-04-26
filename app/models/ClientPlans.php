<?php

class ClientPlans
{
    use Model;

    protected $table = 'ClientPlans';
    protected $allowedColumns = ['PlanID','PlanName','StartDate','EndDate','Level','PlanType','PackageID', 'ClientID', 'TrainerID','CreatedDate','UpdatedDate','Description','Status','RoutineExample','FinalNote'];

    public function getClientPlanByClientID($clientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getActiveClientMealPlanByClientID($clientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID AND PlanType = 'Diet' AND Status = 'Active'";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }
    public function getActiveClientWorkoutPlanByClientID($clientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID AND PlanType = 'Workout' AND Status = 'Active'";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function getClientPlanByTrainerID($trainerID)
    {
        $query = "SELECT * FROM {$this->table} WHERE TrainerID = :trainerID";
        $params = ['trainerID' => $trainerID];
        return $this->query($query, $params);
    }

    public function delete($planID, $column = 'MealPlanID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $planID];
        return $this->query($query, $data);
    }

    public function getClientIDByTrainerID($trainerID){

        $query = "SELECT ClientID FROM {$this->table} WHERE TrainerID = :trainerID";
        $params = ['trainerID' => $trainerID];
        return $this->query($query, $params);
    }

    public function getActiveClientIDByTrainerID($trainerID){

        $query = "SELECT DISTINCT ClientID FROM {$this->table} WHERE TrainerID = :trainerID AND Status = 'Active'";
        $params = ['trainerID' => $trainerID];
        return $this->query($query, $params);
    }

    public function getCompletedWorkoutPlansByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID AND PlanType = 'Workout' AND Status= 'Completed'";
        $params = ['clientID'=> $clientID];
        return $this->query($query, $params);
    }

    public function getCompletedDietPlansByClientID($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID AND PlanType = 'Diet' AND Status='Completed'";
        $params = ['clientID'=> $clientID];
        return $this->query($query,$params);
    }

    public function getPlanByPlanID($planID){
        $query = "SELECT * FROM {$this->table} WHERE PlanID = :planID";
        $params = ['planID'=>$planID];
        return $this->query($query,$params);
    }

    public function create($planData){
        $keys = array_keys($planData);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $planData);
    }

    public function MarkAsComplete($planID,$finalNote){
        $query = "UPDATE {$this->table} SET Status = 'Completed', FinalNote = :finalNote WHERE PlanID = :planID";
        $params = ['planID'=> $planID,'finalNote'=> $finalNote];
        return $this->query($query,$params);
    }

    public function getActiveClientsCountByMonth($trainerID, $month, $year)
    {
        $query = "SELECT COUNT(DISTINCT ClientID) AS activeClientsCount
                FROM {$this->table}
                WHERE TrainerID = :trainerID
                AND Status = 'Active'
                AND MONTH(StartDate) = :month
                AND YEAR(StartDate) = :year";
        $params = [
            'trainerID' => $trainerID,
            'month' => $month,
            'year' => $year
        ];
        $result = $this->query($query, $params);
        return $result[0]->activeClientsCount ?? 0;
    }

    public function getActiveWorkoutPlansCountByMonth($trainerID, $month, $year)
    {
        $query = "SELECT COUNT(*) AS activeWorkoutPlansCount
                FROM {$this->table}
                WHERE TrainerID = :trainerID
                AND PlanType = 'Workout'
                AND Status = 'Active'
                AND MONTH(StartDate) = :month
                AND YEAR(StartDate) = :year";
        $params = [
            'trainerID' => $trainerID,
            'month' => $month,
            'year' => $year
        ];
        $result = $this->query($query, $params);
        return $result[0]->activeWorkoutPlansCount ?? 0;
    }

    public function getActiveDietPlansCountByMonth($trainerID, $month, $year)
    {
        $query = "SELECT COUNT(*) AS activeDietPlansCount
                FROM {$this->table}
                WHERE TrainerID = :trainerID
                AND PlanType = 'Diet'
                AND Status = 'Active'
                AND MONTH(StartDate) = :month
                AND YEAR(StartDate) = :year";
        $params = [
            'trainerID' => $trainerID,
            'month' => $month,
            'year' => $year
        ];
        $result = $this->query($query, $params);
        return $result[0]->activeDietPlansCount ?? 0;
    }
    public function getDistinctClients() {
        $query = "SELECT COUNT(DISTINCT ClientID) AS distinctClients FROM {$this->table} WHERE Status = 'active'";
        $result = $this->query($query);
        return is_array($result) && count($result) ? $result[0]->distinctClients : 0;
    }
    
    public function getDistinctTrainers() {
        $query = "SELECT COUNT(DISTINCT TrainerID) AS distinctTrainers FROM {$this->table} WHERE Status = 'active'";
        $result = $this->query($query);
        return is_array($result) && count($result) ? $result[0]->distinctTrainers : 0;
    }
    
    public function getDistinctWorkoutPlans() {
        $query = "SELECT COUNT(DISTINCT PlanID) AS distinctWorkoutPlans FROM {$this->table} WHERE Status = 'active' AND PlanType = 'Workout'";
        $result = $this->query($query);
        return is_array($result) && count($result) ? $result[0]->distinctWorkoutPlans : 0;
    }
    
    public function getDistinctDietPlans() {
        $query = "SELECT COUNT(DISTINCT PlanID) AS distinctDietPlans FROM {$this->table} WHERE Status = 'active' AND PlanType = 'Diet'";
        $result = $this->query($query);
        return is_array($result) && count($result) ? $result[0]->distinctDietPlans : 0;
    }
     

}