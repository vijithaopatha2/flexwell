<?php

class ClientWorkoutSections{
    use Model;

    protected $table = 'ClientWorkoutSections'; 
    protected $allowedColumns = ['SectionID','ClientPlanID','CategoryID','Name','Description'];

    public function getSectionByPlanID($planID){
        $query = "SELECT * FROM {$this->table} WHERE ClientPlanID = :planID ORDER BY SectionID ASC";
        $params = ['planID' => $planID];
        return $this->query($query, $params);
    }

    public function getSectionByCategoryID($categoryID, $planID){
        $query = "SELECT * FROM {$this->table} WHERE CategoryID = :categoryID AND ClientPlanID = :planID ORDER BY SectionID ASC";
        $params = ['categoryID' => $categoryID, 'planID' => $planID];
        return $this->query($query, $params);
    }

    public function create($sectionData){
        $keys = array_keys($sectionData);
        $columns = implode(',', $keys);
        $values = implode(',:', $keys);

        $query = "INSERT INTO {$this->table} ($columns) VALUES (:$values)";
        return $this->query($query, $sectionData);
    }
}