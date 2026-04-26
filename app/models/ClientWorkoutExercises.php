<?php 

class ClientWorkoutExercises{

    use Model;

    protected $table = 'ClientWorkoutExercises';
    protected $allowedColumns = ['ExerciseID','ClientExerciseID','ClientPlanID','SectionID','Name','Sets','Reps','Duration','RestTime','Notes'];

    public function getExercisesByPlanID($planID){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :planID ORDER BY ExerciseID ASC";
        $params = ['planID' => $planID];
        return $this->query($query, $params);
    }

    public function getPlanExerciseBySectionID($sectionID, $planID){
        $query = "SELECT * FROM  {$this->table} WHERE SectionID = :sectionID AND ClientPlanID = :planID ORDER BY ExerciseID ASC";
        $params = ['sectionID'=> $sectionID, 'planID'=>$planID];
        return $this-> query($query, $params);
    }

    public function getExerciseByID($exerciseID){
        $query = "SELECT * FROM {$this->table} WHERE ClientExerciseID = :exerciseID";
        $params = ['exerciseID' => $exerciseID];
        return $this->query($query, $params);
    }

    public function getExercisesForDropdown() {
        $query = "SELECT e.ExerciseID, e.ExerciseName, e.PrimaryMuscleGroup, eq.EquipmentName, c.CategoryName 
                 FROM Exercises e
                 LEFT JOIN Equipments eq ON e.EquipmentID = eq.EquipmentID
                 LEFT JOIN Categories c ON e.CategoryID = c.CategoryID
                 ORDER BY e.ExerciseName ASC";
        return $this->query($query);
    }

    public function create($exerciseData){
        $keys = array_keys($exerciseData);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $exerciseData);
    
    }

    public function update($exerciseID, $name, $sets, $reps, $duration, $restTime, $notes){
        $query = "UPDATE {$this->table} SET Name = :name, Sets = :sets, Reps = :reps, Duration = :duration, RestTime = :restTime, Notes = :notes WHERE ExerciseID = :exerciseID";
        $params = [
            'exerciseID' => $exerciseID,
            'name' => $name,
            'sets' => $sets,
            'reps' => $reps,
            'duration' => $duration,
            'restTime' => $restTime,
            'notes' => $notes
        ];
        return $this->query($query, $params);
    }

    public function delete($exerciseID){
        $query = "DELETE FROM {$this->table} WHERE ExerciseID = :exerciseID";
        $params = ['exerciseID' => $exerciseID];
        return $this->query($query, $params);
    }
}