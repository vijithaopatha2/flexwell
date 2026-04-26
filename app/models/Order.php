<?php
class Order {
    use Model;
    
    protected $table = 'orders';
    protected $allowedColumns = ['id','user_id','client_id','order_id','package_id','amount','status','payment_id','created_at','updated_at'];
    
    public function create($data) {
        try {
            $data['created_at'] = date('Y-m-d H:i:s');            
            $result = $this->insert($data);
            $checkOrder = $this->first(['order_id' => $data['order_id']]);

            if ($checkOrder) {
                error_log("[Order Model] Order verified in database");
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("[Order Model] Error creating order: " . $e->getMessage());
            return false;
        }
    }

    public function getByOrderId($order_id) {
        $query = "SELECT * FROM orders WHERE order_id = :order_id LIMIT 1";
        $params = ['order_id' => $orderId];
        $result = $this->query($query, $params);
        return !empty($result) ? $result[0] : null;
    }
    
    public function updateStatus($order_id, $status, $payment_id = null) {
        return $this->update(
            ['order_id' => $order_id],
            [
                'status' => $status,
                'payment_id' => $payment_id,
                'updated_at' => date('Y-m-d H:i:s')
            ]
        );
    }

    public function getMonthlyRevenue()
    {
        $query = "SELECT SUM(amount) as total_revenue 
                FROM {$this->table} 
                WHERE MONTH(created_at) = MONTH(CURDATE()) 
                AND YEAR(created_at) = YEAR(CURDATE()) ";

        $result = $this->query($query);

        return !empty($result) ? $result[0]->total_revenue : 0;
    }

    public function getRecentOrders()
    {
        $query = "SELECT o.*, 
                        u.UserName as ClientName, 
                        cp.PackageName, 
                        o.amount, 
                        DATE_FORMAT(o.created_at, '%Y-%m-%d') as OrderDate 
                FROM {$this->table} o
                JOIN client c ON o.client_id = c.ClientID
                JOIN users u ON c.UserID = u.UserID
                JOIN clientpackages cp ON o.package_id = cp.PackageID
                ORDER BY o.created_at DESC
                LIMIT 10";

        return $this->query($query);
    }

    public function getFilteredOrders($filters = [], $limit = 10, $offset = 0)
    {
        $query = "SELECT o.*, 
                        u.UserName as ClientName, 
                        cp.PackageName, 
                        o.amount, 
                        DATE_FORMAT(o.created_at, '%Y-%m-%d') as OrderDate 
                FROM {$this->table} o
                JOIN client c ON o.client_id = c.ClientID
                JOIN users u ON c.UserID = u.UserID
                JOIN clientpackages cp ON o.package_id = cp.PackageID
                WHERE 1=1";

        $params = [];

        // Apply filters
        if (!empty($filters['status'])) {
            $query .= " AND o.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND o.created_at BETWEEN :start_date AND :end_date";
            $params['start_date'] = $filters['start_date'];
            $params['end_date'] = $filters['end_date'];
        }

        if (!empty($filters['package_type'])) {
            $query .= " AND cp.PackageName = :package_type";
            $params['package_type'] = $filters['package_type'];
        }

        // Add pagination
        $query .= " ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset";
        $params['limit'] = $limit;
        $params['offset'] = $offset;

        return $this->query($query, $params);
    }

    public function getTotalOrders($filters = [])
    {
        $query = "SELECT COUNT(*) as total_orders FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND created_at BETWEEN :start_date AND :end_date";
            $params['start_date'] = $filters['start_date'];
            $params['end_date'] = $filters['end_date'];
        }

        $result = $this->query($query, $params);
        return !empty($result) ? $result[0]->total_orders : 0;
    }

    public function getTotalRevenue($filters = [])
    {
        $query = "SELECT SUM(amount) as total_revenue FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND created_at BETWEEN :start_date AND :end_date";
            $params['start_date'] = $filters['start_date'];
            $params['end_date'] = $filters['end_date'];
        }

        $result = $this->query($query, $params);
        return !empty($result) ? $result[0]->total_revenue : 0;
    }

    public function getAverageOrderValue($filters = [])
    {
        $query = "SELECT AVG(amount) as avg_order_value FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND created_at BETWEEN :start_date AND :end_date";
            $params['start_date'] = $filters['start_date'];
            $params['end_date'] = $filters['end_date'];
        }

        $result = $this->query($query, $params);
        return !empty($result) ? $result[0]->avg_order_value : 0;
    }
    public function getNewSubscriptions($filters = [])
    {
        $query = "SELECT COUNT(DISTINCT client_id) as new_subscriptions FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND created_at BETWEEN :start_date AND :end_date";
            $params['start_date'] = $filters['start_date'];
            $params['end_date'] = $filters['end_date'];
        }

        $result = $this->query($query, $params);
        return !empty($result) ? $result[0]->new_subscriptions : 0;
    }
    public function getTotalOrdersLastMonth()
{
    $query = "SELECT COUNT(*) as total_orders 
              FROM {$this->table} 
              WHERE MONTH(created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH) 
              AND YEAR(created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)";

    $result = $this->query($query);
    return !empty($result) ? $result[0]->total_orders : 0;
}

public function getTotalRevenueLastMonth()
{
    $query = "SELECT SUM(amount) as total_revenue 
              FROM {$this->table} 
              WHERE MONTH(created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH) 
              AND YEAR(created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)";

    $result = $this->query($query);
    return !empty($result) ? $result[0]->total_revenue : 0;
}

public function getAverageOrderValueLastMonth()
{
    $query = "SELECT AVG(amount) as avg_order_value 
              FROM {$this->table} 
              WHERE MONTH(created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH) 
              AND YEAR(created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)";

    $result = $this->query($query);
    return !empty($result) ? $result[0]->avg_order_value : 0;
}

public function getNewSubscriptionsLastMonth()
{
    $query = "SELECT COUNT(DISTINCT client_id) as new_subscriptions 
              FROM {$this->table} 
              WHERE MONTH(created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH) 
              AND YEAR(created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)";

    $result = $this->query($query);
    return !empty($result) ? $result[0]->new_subscriptions : 0;
}

public function getMonthlyPayments()
{
    $query = "SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as Month, 
                SUM(amount) as TotalPayments 
              FROM {$this->table} 
              GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
              ORDER BY DATE_FORMAT(created_at, '%Y-%m') ASC";

    $result = $this->query($query);
    return $result;
}
}