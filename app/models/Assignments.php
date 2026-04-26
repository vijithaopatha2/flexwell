<?php 

class Assignments{
    use Model;

    protected $table = 'Assignments';
    protected $allowedColumns = ['AssignmentID','ClientID','TrainerID'];

    public function getLeastCountTrainer(){
        $query = "SELECT t.TrainerID, COUNT(a.ClientID) AS client_count FROM Trainer t LEFT JOIN Assignments a ON t.TrainerID = a.TrainerID GROUP BY t.TrainerID ORDER BY client_count ASC LIMIT 1";
        return $this->query($query);
    }

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function getClientsByTrainer($id){
        $query = "SELECT DISTINCT ClientID FROM {$this->table} WHERE TrainerID = :id";
        $params = ['id'=> $id];
        return $this->query($query,$params);
    }
}