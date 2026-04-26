<?php

class Instruction
{
    use Model;

    protected $table = 'Instructions';
    protected $allowedColumns = ['InstructionID','ExerciseID', 'StepNumber', 'InstructionText'];

    public function getInstructionsByExerciseID($exerciseID)
    {
        $query = "SELECT * FROM {$this->table} WHERE ExerciseID = :exerciseID ORDER BY StepNumber ASC";
        $params = ['exerciseID' => $exerciseID];
        return $this->query($query, $params);
    }

    public function delete($exerciseId, $column = 'ExerciseID')
    {
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $exerciseId];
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