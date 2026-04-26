<?php

Trait Database
{
    private function connect()
    {
        try {
            $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME;
            $con = new PDO($string, DBUSER, DBPASS);
            $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            throw new Exception("Could not connect to database");
        }
    }

    public function query($query, $data = [])
    {
        try {
            $con = $this->connect();
            $stm = $con->prepare($query);

            // Debug log
            error_log("Executing query: " . $query);
            error_log("With parameters: " . json_encode($data));

            // For LIMIT clause, ensure it's bound as integer
            if (isset($data['limit'])) {
                $stm->bindValue(':limit', (int)$data['limit'], PDO::PARAM_INT);
                unset($data['limit']);
            }

            foreach ($data as $key => $value) {
                if (is_int($value)) {
                    $stm->bindValue(":$key", $value, PDO::PARAM_INT);
                } else {
                    $stm->bindValue(":$key", $value);
                }
            }

            $check = $stm->execute();
            
            if ($check) {
                if (stripos($query, 'SELECT') === 0) {
                    $result = $stm->fetchAll(PDO::FETCH_OBJ);
                    return is_array($result) && count($result) ? $result : [];
                }
                return true;
            }
            
            error_log("Query execution failed");
            return false;
        } catch (PDOException $e) {
            error_log("Database query error: " . $e->getMessage());
            throw new Exception("Database query failed: " . $e->getMessage());
        }
    }

    public function get_row($query, $data = [])
    {
        try {
            $con = $this->connect();
            $stm = $con->prepare($query);

            foreach ($data as $key => $value) {
                if (is_int($value)) {
                    $stm->bindValue(":$key", $value, PDO::PARAM_INT);
                } else {
                    $stm->bindValue(":$key", $value);
                }
            }

            $check = $stm->execute();
            if ($check) {
                $result = $stm->fetchAll(PDO::FETCH_OBJ);
                return is_array($result) && count($result) ? $result[0] : false;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Database get_row error: " . $e->getMessage());
            throw new Exception("Database query failed: " . $e->getMessage());
        }
    }
}
