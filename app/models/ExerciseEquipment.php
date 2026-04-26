<?php

class ExerciseEquipment
{
    use Model;

    protected $table = 'ExerciseEquipment';
    protected $allowedColumns = ['ID','ExerciseID', 'EquipmentID','Status'];

    public function getEquipmentByExerciseID($exerciseID)
    {
        $query = "SELECT e.EquipmentName, e.EquipmentID, ee.Status, e.Description, e.Image
            FROM {$this->table} ee
            JOIN Equipments e ON ee.EquipmentID = e.EquipmentID
            WHERE ee.ExerciseID = :exerciseID
        ";
        $params = ['exerciseID' => $exerciseID];
        $result = $this->query($query, $params);

        error_log("Query: " . $query);
        error_log("Params: " . print_r($params, true));
        error_log("Result: " . print_r($result, true));

        return $result;
    }

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);
        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        error_log("ExerciseEquipment insert query: " . $query);
        return $this->query($query, $data);
    }

    public function findAll()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function delete($exerciseId, $column = 'ExerciseID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $exerciseId];
        return $this->query($query, $data);
    }
}