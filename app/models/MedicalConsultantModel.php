<?php

class MedicalConsultantModel{
    use Model;

    protected $table = 'medical_consultant';
    protected $allowedColumns = ['McID','Specialization','UserID'];

    public function getByUserId($userId) {
        $data = $this->where(['UserID' => $userId]);
        if ($data) {
            return $data[0];
        }
        return false;
    }

    public function getMedicalConsultantByUserId($userId) {
        $data = $this->where(['UserID' => $userId]);
        
        if (is_array($data) && !empty($data)) { 
            return $data[0]; 
        }
        
        return false;
    }
    
    public function getById($id) {
        $data = $this->where(['McID' => $id]);
        if ($data) {
            return $data[0];
        }
        return false;
    }
    
    public function createConsultant($data) {
        return $this->insert($data);
    }
    
    public function updateConsultant($id, $data) {
        return $this->update($id, $data);
    }

    public function getBySpecialization($specialization) {
        if ($specialization === 'both') {
            return $this->findAll();
        }
        
        return $this->where(['Specialization' => $specialization]);
    }
    
    public function getAvailableTimeSlots($consultantId, $date) {
        $query = "SELECT * FROM consultant_availability 
                 WHERE consultant_id = :consultant_id 
                 AND date = :date 
                 AND is_booked = 0 
                 ORDER BY start_time ASC";
                 
        return $this->query($query, [
            'consultant_id' => $consultantId,
            'date' => $date
        ]);
    }
    
    public function getAllWithUserInfo() {
        $query = "SELECT mc.*, u.UserName, u.Email
                 FROM $this->table mc 
                 JOIN users u ON mc.UserID = u.UserID";
                 
        return $this->query($query);
    }
    
    public function getBySpecializationWithUserInfo($specialization) {
        if ($specialization === 'both') {
            return $this->getAllWithUserInfo();
        }
        
        $query = "SELECT mc.*, u.UserName, u.Email
                 FROM $this->table mc 
                 JOIN users u ON mc.UserID = u.UserID 
                 WHERE mc.Specialization = :specialization 
                 OR mc.Specialization = 'both'";
                 
        return $this->query($query, ['specialization' => $specialization]);
    }

    public function getTotalMedicalConsultants() {
        $query = "SELECT COUNT(*) as total FROM $this->table";
        $result = $this->query($query);
        return $result[0]->total;
    }
}