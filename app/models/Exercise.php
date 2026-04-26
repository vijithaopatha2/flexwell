<?php

class Exercise
{
    use Model;

    protected $table = 'Exercises';
    protected $allowedColumns = ['ExerciseID','CategoryID', 'ExerciseName', 'PrimaryMuscleGroup', 'Attachment','EquipmentID','Description','Difficulty'];

    public function findAll()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getExerciseByID($id){ 
        $query = "SELECT * FROM {$this->table} WHERE ExerciseID = :id";
        $params = ['id'=> $id];
        return $this->query($query,$params);
    }

    public function getExerciseByCategoryID($categoryID){
        $query = "SELECT ExerciseID,ExerciseName FROM {$this->table} WHERE CategoryID = :categoryID";
        $params = ['categoryID'=>$categoryID];
        return $this->query($query,$params);
    }

    public function insert($data)
    {

            // Don't modify the URL here - it should already be in embed format from JavaScript
            $keys = array_keys($data);
            $columns = implode(',', $keys);
            $values = implode(',:', $keys);

            $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
            error_log("Exercise insert query: " . $query);
            error_log("Exercise insert data: " . print_r($data, true));

            return $this->query($query,$data);
    }

    public function firstCategory($conditions = [])
    {
        $sql = "SELECT e.*, c.CategoryName 
                FROM {$this->table} e 
                LEFT JOIN Categories c ON e.CategoryID = c.CategoryID 
                WHERE 1=1";
        $params = [];

        if (!empty($conditions)) {
            foreach ($conditions as $key => $value) {
                $sql .= " AND e.$key = :$key";
                $params[$key] = $value;
            }
        }

        $sql .= " LIMIT 1";
        
        error_log("SQL Query: " . $sql);
        error_log("Parameters: " . print_r($params, true));

        $result = $this->query($sql, $params);
        return $result ? $result[0] : false;
    }

    public function getEquipmentByExerciseID($exerciseID)
    {
        $sql = "SELECT e.EquipmentID, eq.EquipmentName 
                FROM ExerciseEquipment ee
                JOIN Equipments eq ON ee.EquipmentID = eq.EquipmentID
                WHERE ee.ExerciseID = :exerciseID";
        $params = ['exerciseID' => $exerciseID];
        return $this->query($sql, $params);
    }

}