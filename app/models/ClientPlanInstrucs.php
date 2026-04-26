<?php 

class ClientplanInstrucs
{
    use Model;
    protected $table = 'ClientPlanInstrucs';
    protected $allowedColumns = ['ClientPlanInstrucsID','ClientPlanID','InstrucStatus','InstrucNo','InstrucText'];


    public function getClientPlanInstrucsByClientPlanID($clientPlanID){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :clientPlanID ORDER BY InstrucNo ASC";
        $params = ['clientPlanID' => $clientPlanID];
        return $this->query($query, $params);
    }

    public function getInstructsOnStatus($clientPlanID, $instrucStatus){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :clientPlanID AND InstrucStatus = :instrucStatus ORDER BY InstrucNo ASC";
        $params = ['clientPlanID' => $clientPlanID, 'instrucStatus' => $instrucStatus];
        return $this->query($query, $params);   

    }

    public function create($data){
        $keys = array_keys($data);
        $columns = implode(',',$keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $data);
    }

    public function deleteByPlanID($clientPlanID){
        $query = "DELETE FROM {$this->table} WHERE ClientPlanID = :clientPlanID";
        $params = ['clientPlanID' => $clientPlanID];
        return $this->query($query, $params);
    }

}