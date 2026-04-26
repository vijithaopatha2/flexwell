<?php

class Prescription {
    use Model;

    protected $table = 'prescriptions';
    protected $allowedColumns = [
        'client_name',
        'age',
        'gender',
        'consultation_date',
        'medication_name',
        'dosage',
        'frequency',
        'duration',
        'instructions',
        'doctor_name',
        'specialization',
        'created_at',
        'meeting_id'
    ];

    public function createPrescription($data) {
        try {
            $data['created_at'] = date('Y-m-d H:i:s');
            
            if (!$this->validatePrescriptionData($data)) {
                return false;
            }
            
            $result = $this->insert($data);
            
            if (!$result) {
                $this->logDatabaseState();
            }
            
            return $result;
        } catch (Exception $e) {
            error_log("Exception in createPrescription: " . $e->getMessage());
            return false;
        }
    }
    
    private function validatePrescriptionData($data) {
        $requiredFields = ['client_name', 'medication_name', 'dosage', 'frequency', 'duration'];
        $missingFields = [];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $missingFields[] = $field;
            }
        }
        
        if (!empty($missingFields)) {
            error_log("Missing required fields for prescription: " . implode(', ', $missingFields));
            return false;
        }
        
        return true;
    }
    
    private function logDatabaseState() {
        try {
            $con = $this->connect();
            
            $stmt = $con->prepare("SHOW TABLES LIKE :table");
            $stmt->execute([':table' => $this->table]);
            $tableExists = $stmt->fetch();
            
            if (!$tableExists) {
                error_log("Table '{$this->table}' does not exist");
                return;
            }
            
            $stmt = $con->prepare("DESCRIBE " . $this->table);
            $stmt->execute();
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $missingInTable = array_diff($this->allowedColumns, $columns);
            if (!empty($missingInTable)) {
                error_log("Columns in allowedColumns but missing in table: " . implode(", ", $missingInTable));
            }
        } catch (Exception $dbEx) {
            error_log("Database check error: " . $dbEx->getMessage());
        }
    }
    
    public function limit($limit) {
        $this->limit = $limit;
        return $this;
    }
    
    public function offset($offset) {
        $this->offset = $offset;
        return $this;
    }
    
    private function getByField($field, $value) {
        return $this->where([$field => $value])->findAll();
    }
    
    public function getByDoctor($doctorName) {
        return $this->getByField('doctor_name', $doctorName);
    }
    
    public function getByClient($clientName) {
        return $this->getByField('client_name', $clientName);
    }
    
    public function getById($id) {
        $data = $this->getByField('id', $id);
        return $data ? $data[0] : false;
    }

    public function getByMeetingId($meetingId) {
        return $this->getByField('meeting_id', $meetingId);
    }
    
    public function countByField($field, $value) {
        return $this->where([$field => $value])->count();
    }
} 