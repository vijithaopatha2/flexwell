<?php 

class ClientSubscriptions{
    use Model;

    protected $table = "ClientSubscriptions";
    protected $columns = ['SubscriptionID','PackageID','OrderID','ClientID','Status','CreatedOn'];

    public function getAll(){
        $query = "SELECT * FROM {$this->table}";
        return $this->query($query);
    }

    public function getSubscriptionsByClient($clientID){
        $query = "SELECT * FROM {$this->table} WHERE ClientID = :clientID";
        $params = ['clientID'=>$clientID];
        return $this-> query($query,$params);
    }

    public function getActivePackageByClient($clientID){
        $query = "SELECT PackageID FROM {$this->table} WHERE ClientID = :clientID AND Status = 'Active'";
        $params = ['clientID'=>$clientID];
        return $this-> query($query,$params);
    }

    public function create($clientID, $packageID, $orderID) {
        $query = "INSERT INTO {$this->table} (ClientID, PackageID, OrderID, Status, CreatedOn) 
                 VALUES (:clientID, :packageID, :orderID, :status, :createdOn)";
        
        $params = [
            'clientID' => $clientID,
            'packageID' => $packageID,
            'orderID' => $orderID,
            'status' => 'Active',
            'createdOn' => date('Y-m-d H:i:s')
        ];

        return $this->query($query, $params);
    }

    public function getActiveSubscriptions()
    {
        $query = "SELECT COUNT(*) as active_subscriptions 
                FROM {$this->table} 
                WHERE Status = 'active'";
        $result = $this->query($query);
        return !empty($result) ? $result[0]->active_subscriptions : 0;
    }
}