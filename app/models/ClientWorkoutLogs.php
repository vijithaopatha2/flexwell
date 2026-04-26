<?php

class ClientWorkoutLogs{
    use Model;

    protected $table = 'ClientWorkoutLogs';
    protected $allowedColumns = ['LogID','ClientID', 'PlanID', 'ExerciseID', 'LogDate', 'IsCompleted'];

    public function getWorkoutLogs($clientID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID' => $clientID];
        return $this->query($query, $params);
    }

    public function addWorkoutLog($data)
    {
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function getTodayLogs($clientID)
    {
        $today = date('Y-m-d');
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID AND DATE(LogDate) = :today";
        $params = ['clientID' => $clientID, 'today' => $today];
        return $this->query($query, $params);
    }
}