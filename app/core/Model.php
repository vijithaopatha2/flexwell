<?php 

/**
 * Main Model trait
 */
Trait Model
{
	use Database;

	protected $limit 		= 10;
	protected $offset 		= 0;
	protected $order_type 	= "desc";
	protected $order_column = "id";
	public $errors 		= [];
	private $where_query    = "";
	private $where_data     = [];

	public function findAll()
	{
		$query = "select * from $this->table";
		
		if(!empty($this->where_query)) {
			$query .= " where " . $this->where_query;
		}
	 
		$query .= " order by $this->order_column $this->order_type limit $this->limit offset $this->offset";
		
		$result = $this->query($query, $this->where_data);
		
		// Reset where conditions after query
		$this->where_query = "";
		$this->where_data = [];
	 
		return $result;
	}	

	public function where($data, $data_not = [])
	{
		$keys = array_keys($data);
		$keys_not = array_keys($data_not);
		$conditions = [];

		foreach ($keys as $key) {
			$conditions[] = $key . " = :". $key;
			$this->where_data[$key] = $data[$key];
		}

		foreach ($keys_not as $key) {
			$conditions[] = $key . " != :". $key;
			$this->where_data[$key] = $data_not[$key];
		}
		
		$this->where_query = implode(" && ", $conditions);
		
		return $this;
	}

	public function orderBy($column, $order_type = "desc")
	{
		$this->order_column = $column;
		$this->order_type = $order_type;
		return $this;
	}

	public function first($data, $data_not = [])
	{
		$keys = array_keys($data);
		$keys_not = array_keys($data_not);
		$query = "select * from $this->table where ";

		foreach ($keys as $key) {
			$query .= $key . " = :". $key . " && ";
		}

		foreach ($keys_not as $key) {
			$query .= $key . " != :". $key . " && ";
		}
		
		$query = trim($query," && ");

		$query .= " limit $this->limit offset $this->offset";
		$data = array_merge($data, $data_not);
		
		$result = $this->query($query, $data);
		if($result)
			return $result[0];

		return false;
	}

	public function insert($data)
	{
		
		/** remove unwanted data **/
		if(!empty($this->allowedColumns))
		{
			foreach ($data as $key => $value) {
				
				if(!in_array($key, $this->allowedColumns))
				{
					unset($data[$key]);
				}
			}
		}

		$keys = array_keys($data);

		$query = "insert into $this->table (".implode(",", $keys).") values (:".implode(",:", $keys).")";
		try {
			$this->query($query, $data);
			$con = $this->connect();
			return $con->lastInsertId();
		} catch (Exception $e) {
			error_log("Database insert error: " . $e->getMessage());
			return false;
		}
	}

	public function update($id, $data, $id_column = 'id')
	{
		/** remove unwanted data **/
		if(!empty($this->allowedColumns))
		{
			foreach ($data as $key => $value) {
				if(!in_array($key, $this->allowedColumns))
				{
					unset($data[$key]);
				}
			}
		}

		if(empty($data)) {
			return false;
		}

		$keys = array_keys($data);
		$query = "update $this->table set ";

		foreach ($keys as $key) {
			$query .= $key . " = :". $key . ", ";
		}

		$query = trim($query,", ");

		$query .= " where $id_column = :$id_column ";

		$data[$id_column] = $id;

		try {
			return $this->query($query, $data) !== false; // Return true if query executed successfully
		} catch (Exception $e) {
			error_log("Database update error: " . $e->getMessage());
			return false;
		}
	}

	public function delete($id, $id_column = 'id')
	{
		try {
			$data[$id_column] = $id;
			$query = "delete from $this->table where $id_column = :$id_column ";
			return $this->query($query, $data) !== false; // Return true if query executed successfully
		} catch (Exception $e) {
			error_log("Database delete error: " . $e->getMessage());
			return false;
		}
	}

	public function getAll()
    {
        $query = "select * from $this->table";
        return $this->query($query);
    }

    public function get($conditions)
    {
        return $this->where($conditions)->findAll();
    }

    public function count()
    {
        $query = "SELECT COUNT(*) as count FROM $this->table";
        
        if(!empty($this->where_query)) {
            $query .= " WHERE " . $this->where_query;
        }
        
        try {
            $result = $this->query($query, $this->where_data);
            
            // Reset where conditions after query
            $this->where_query = "";
            $this->where_data = [];
            
            return isset($result[0]->count) ? (int)$result[0]->count : 0;
        } catch (Exception $e) {
            // Log the error if you have a logging system
            error_log("Count query error: " . $e->getMessage());
            
            // Reset where conditions
            $this->where_query = "";
            $this->where_data = [];
            
            return 0;
        }
    }

    /**
     * Filter data by date or datetime range.
     *
     * @param string $column Column name to filter on.
     * @param string $from Start date (YYYY-MM-DD) or datetime (YYYY-MM-DD HH:MM:SS).
     * @param string|null $to End date or datetime. If null, filters from $from onwards.
     * @return $this
     */
    public function filter($column, $from, $to = null)
    {
        // Append day start if only date provided
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from .= ' 00:00:00';
        }
        if ($to) {
            // Append end of day if only date provided
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
                $to .= ' 23:59:59';
            }
            $condition = $column . ' BETWEEN :' . $column . '_start AND :' . $column . '_end';
            $this->where_data[$column . '_start'] = $from;
            $this->where_data[$column . '_end'] = $to;
        } else {
            $condition = $column . ' >= :' . $column . '_start';
            $this->where_data[$column . '_start'] = $from;
        }
        if (!empty($this->where_query)) {
            $this->where_query .= ' AND ' . $condition;
        } else {
            $this->where_query = $condition;
        }
        return $this;
    }
	//$model->filter('created_at', '2025-01-01', '2025-01-31')->findAll();
	//$model->filter('updated_at', '2025-04-01 10:00:00')->findAll();
	
}