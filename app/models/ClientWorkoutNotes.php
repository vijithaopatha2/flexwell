<?php 

class ClientWorkoutNotes{
    use Model;

    protected $table = 'ClientWorkoutNotes';
    protected $allowedColumns= ['NoteID','ClientPlanID','Content'];

    public function getNotesByPlanID($planID){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :planID";
        $params = ['planID'=> $planID];
        return $this->query($query, $params);
    }

    public function delete($noteID, $column = 'NoteID'){
        $query = "DELETE FROM {$this->table} WHERE {$column} = :value";
        $data = ['value' => $noteID];
        return $this->query($query, $data);
    }

    public function create($noteData){
        $keys = array_keys($noteData);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $noteData);
    
    }

    public function update($noteID, $content){
        $query = "UPDATE {$this->table} SET Content = :content WHERE NoteID = :noteID";
        $params = [
            'noteID' => $noteID,
            'content' => $content
        ];
        return $this->query($query, $params);
    }
}