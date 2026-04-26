<?php


class ClientPackages{
    use Model;

    protected $table = "ClientPackages";
    protected $columns = ['PackageID','PackageName','PackageType','Price','Duration','DurationUnit','Description','Status','CreatedOn','CreatedBy','ModifiedOn','ModifiedBy'];

    public function getAll(){
        $query = "SELECT * FROM {$this->table} ORDER BY CreatedOn ASC";
        return $this->query($query);
    }

    public function getPackagesByType($type){
        $query = "SELECT * FROM {$this->table} WHERE PackageType = :type && Status = 'Active'";
        $params = ['type'=>$type];
        return $this-> query($query,$params);
    }

    public function getPackageByID($id){
        $query = "SELECT `PackageName` FROM {$this->table} WHERE PackageID = :id";
        $params = ['id'=>$id];
        return $this-> query($query,$params);
    }

    public function create($data){
        // $query = "INSERT INTO {$this->table} (PackageName,PackageType,Price,Duration,DurationUnit,Description,Status,CreatedOn,CreatedBy) VALUES (:PackageName,:Price,:Duration,:DurationUnit,:Description,:Status,:CreatedOn,:CreatedBy)";
        // $params = ['PackageName' => $this->PackageName,'PackageType' => $this->PackageType, 'Price' => $this->Price, 'Duration' => $this->Duration, 'DurationUnit' => $this->DurationUnit, 'Description' => $this->Description, 'Status' => $this->Status, 'CreatedOn' => $this->CreatedOn, 'CreatedBy' => $this->CreatedBy];
        // return $this->query($query, $params);
        return $this->insert($data);
    }

    public function edit($id){
        $query = "UPDATE {$this->table} SET PackageName = :PackageName, Price = :Price, Duration = :Duration, DurationUnit = :DurationUnit, Description = :Description, Status = :Status, ModifiedOn = :ModifiedOn, ModifiedBy = :ModifiedBy WHERE PackageID = :PackageID";
        $params = ['PackageName' => $this->PackageName, 'Price' => $this->Price, 'Duration' => $this->Duration, 'DurationUnit' => $this->DurationUnit, 'Description' => $this->Description, 'Status' => $this->Status, 'ModifiedOn' => $this->ModifiedOn, 'ModifiedBy' => $this->ModifiedBy, 'PackageID' => $this->PackageID];
        return $this->query($query, $params);
    }

    // public function delete($id){
    //     $query = "DELETE FROM {$this->table} WHERE PackageID = :PackageID";
    //     $params = ['PackageID' => $this->PackageID];
    //     return $this->query($query, $params);
    // }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE PackageID = :id AND Status = 'Active'";
        $params = ['id' => $id];
        $result = $this->query($query, $params);
        return !empty($result) ? $result[0] : null;
    }
}