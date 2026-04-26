<?php

class McAvailabilityModel
{
    use Model;
    
    protected $table = 'consultant_availability';
    protected $allowedColumns = [
        'id',
        'consultant_id', 
        'date', 
        'start_time', 
        'end_time', 
        'is_booked', 
        'client_id', 
        'meeting_id',
        'client_name',
        'created_at'
    ];
    
    public function __construct()
    {
        // No parent constructor to call when using a trait
    }
    
    public function getConsultantAvailabilities($consultantId)
    {
        // Get all availabilities for a specific consultant that aren't booked yet
        $query = "SELECT * FROM {$this->table} 
                  WHERE consultant_id = :consultant_id 
                  AND is_booked = 0
                  AND date >= CURDATE()
                  ORDER BY date ASC, start_time ASC";
                  
        $results = $this->query($query, ['consultant_id' => $consultantId]);
        // Ensure results are objects
        return $this->ensureObjects($results);
    }
    
    public function addAvailability($data)
    {
        // Check for overlapping time slots
        $overlapping = $this->checkOverlappingTimeSlots(
            $data['consultant_id'], 
            $data['date'], 
            $data['start_time'], 
            $data['end_time']
        );
        
        if ($overlapping) {
            return ['error' => 'TIME_OVERLAP'];
        }
        
        // Add the availability
        $id = $this->insert([
            'consultant_id' => $data['consultant_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_booked' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return ['id' => $id];
    }
    
    public function deleteAvailability($id)
    {
        return $this->delete($id);
    }
    
    public function getAvailabilityByDateRange($consultantId, $startDate, $endDate)
    {
        $query = "SELECT * FROM {$this->table} 
                  WHERE consultant_id = :consultant_id 
                  AND date BETWEEN :start_date AND :end_date
                  ORDER BY date ASC, start_time ASC";
                  
        $results = $this->query($query, [
            'consultant_id' => $consultantId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        // Ensure results are objects
        return $this->ensureObjects($results);
    }
    
    public function getClientPastBookings($clientId)
    {
        $query = "SELECT ca.*, u.UserName as consultant_name, mc.Specialization as specialization
                  FROM {$this->table} ca
                  JOIN medical_consultant mc ON ca.consultant_id = mc.McID
                  JOIN users u ON mc.UserID = u.UserID
                  JOIN medical_meetings m ON ca.consultant_id = m.ConsultantID AND ca.start_time = m.Date
                  WHERE m.UserID = :client_id
                  AND ca.is_booked = 1
                  AND ca.date < CURDATE()
                  ORDER BY ca.date DESC, ca.start_time DESC";
                  
        $results = $this->query($query, ['client_id' => $clientId]);
        return $this->ensureObjects($results);
    }
    
    public function getClientUpcomingBookings($clientId)
    {
        $query = "SELECT ca.*, u.UserName as consultant_name, mc.Specialization as specialization
                  FROM {$this->table} ca
                  JOIN medical_consultant mc ON ca.consultant_id = mc.McID
                  JOIN users u ON mc.UserID = u.UserID
                  JOIN medical_meetings m ON ca.consultant_id = m.ConsultantID AND ca.start_time = m.Date
                  WHERE m.UserID = :client_id
                  AND ca.is_booked = 1
                  AND ca.date >= CURDATE()
                  ORDER BY ca.date ASC, ca.start_time ASC";
                  
        $results = $this->query($query, ['client_id' => $clientId]);
        return $this->ensureObjects($results);
    }
    
    private function checkOverlappingTimeSlots($consultantId, $date, $startTime, $endTime)
    {
        $query = "SELECT start_time, end_time FROM {$this->table} 
                  WHERE consultant_id = :consultant_id 
                  AND date = :date ";
                //   AND (
                //     (start_time <= :start_time AND end_time > :start_time) OR
                //     (start_time < :end_time AND end_time >= :end_time) OR
                //     (start_time >= :start_time AND end_time <= :end_time)
                //   )";
                  
        $result = $this->query($query, [
            'consultant_id' => $consultantId,
            'date' => $date
        ]);
        
        foreach ($result as $row) {
            $existing_start_time = strtotime($row->start_time);
            $existing_end_time = strtotime($row->end_time);
            $new_start_time = strtotime($startTime);
            $new_end_time = strtotime($endTime);
            if (($new_start_time < $existing_end_time) && ($new_end_time > $existing_start_time)) {
                return true;
            }
        }
        
        return false;
    }
    
    public function markAsBooked($id)
    {
        return $this->update(['is_booked' => 1], ['id' => $id]);
    }
    
    public function markAsAvailable($id)
    {
        return $this->update(['is_booked' => 0], ['id' => $id]);
    }
    
    /**
     * Helper method to ensure results are objects
     * 
     * @param array $results Array of results
     * @return array Array of objects
     */
    private function ensureObjects($results)
    {
        if (!is_array($results)) {
            return $results;
        }
        
        // Convert array elements to objects if needed
        $objects = [];
        foreach ($results as $result) {
            if (is_array($result)) {
                $objects[] = (object)$result;
            } else {
                $objects[] = $result;
            }
        }
        
        return $objects;
    }
    
    /**
     * Get all available time slots for a specific date
     * 
     * @param string $date Date in Y-m-d format
     * @return array Array of time slot objects
     */
    public function getAvailableSlotsByDate($date)
    {
        $query = "SELECT ca.*, u.UserName, mc.Specialization 
                  FROM {$this->table} ca 
                  JOIN medical_consultant mc ON ca.consultant_id = mc.McID 
                  JOIN users u ON mc.UserID = u.UserID 
                  WHERE ca.date = :date 
                  AND ca.is_booked = 0 
                  ORDER BY ca.start_time ASC";
                  
        $results = $this->query($query, ['date' => $date]);
        return $this->ensureObjects($results);
    }
    
    /**
     * Get all available time slots for a specific consultant on a specific date
     * 
     * @param int $consultantId The consultant ID
     * @param string $date Date in Y-m-d format
     * @return array Array of time slot objects
     */
    public function getAvailableSlotsByConsultant($consultantId, $date)
    {
        $query = "SELECT * FROM {$this->table} 
                  WHERE consultant_id = :consultant_id 
                  AND date = :date 
                  AND is_booked = 0 
                  ORDER BY start_time ASC";
                  
        $results = $this->query($query, [
            'consultant_id' => $consultantId,
            'date' => $date
        ]);
        
        return $this->ensureObjects($results);
    }
    
    /**
     * Get all available time slots by specialization
     * 
     * @param string $specialization exercise|nutrition|both
     * @param string $date Date in Y-m-d format
     * @return array Array of time slot objects
     */
    public function getAvailableSlotsBySpecialization($specialization, $date)
    {
        $query = "SELECT ca.*, u.UserName, mc.Specialization 
                  FROM {$this->table} ca 
                  JOIN medical_consultant mc ON ca.consultant_id = mc.McID 
                  JOIN users u ON mc.UserID = u.UserID 
                  WHERE ca.date = :date 
                  AND ca.is_booked = 0 
                  AND (mc.Specialization = :specialization OR mc.Specialization = 'both') 
                  ORDER BY ca.start_time ASC";
                  
        $results = $this->query($query, [
            'date' => $date,
            'specialization' => $specialization
        ]);
        
        return $this->ensureObjects($results);
    }
    
    /**
     * Get all time slots for a specific consultant with client information
     * 
     * @param int $consultantId The consultant ID
     * @return array Array of time slot objects
     */
    public function getConsultantBookings($consultantId)
    {
        $query = "SELECT * FROM {$this->table}
                  WHERE consultant_id = :consultant_id
                  ORDER BY date ASC, start_time ASC";
                  
        $results = $this->query($query, ['consultant_id' => $consultantId]);
        return $this->ensureObjects($results);
    }
    
    /**
     * Book a time slot with client information
     * 
     * @param int $slotId The slot ID
     * @param array $data Booking data (client_id, client_name, meeting_id)
     * @return bool True on success, false on failure
     */
    public function bookSlot($slotId, $data)
    {
        $datas['is_booked'] = 1;
        return $this->update($slotId, $datas);
    }
    
    /**
     * Free a previously booked time slot when cancelling a meeting
     * 
     * @param int $slotId The slot ID to free
     * @return bool True on success, false on failure
     */
    public function freeSlot($slotId)
    {
        return $this->update([
            'is_booked' => 0,
            'client_id' => null,
            'client_name' => null,
            'meeting_id' => null
        ], ['id' => $slotId]);
    }
    
    /**
     * Check if client has previous appointments with a consultant
     * 
     * @param int $clientId The client ID
     * @param int $consultantId The consultant ID
     * @return bool True if client has past appointments with consultant
     */
    public function hasPreviousAppointments($clientId, $consultantId)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} 
                  WHERE client_id = :client_id 
                  AND consultant_id = :consultant_id 
                  AND is_booked = 1";
                  
        $result = $this->query($query, [
            'client_id' => $clientId,
            'consultant_id' => $consultantId
        ]);
        
        return isset($result[0]->count) && $result[0]->count > 0;
    }
    
    /**
     * Get records by specific conditions with added debugging
     * 
     * @param array $data Conditions for the where clause
     * @return array|false Results or false on failure
     */
    public function where($data)
    {
        // Debug info
        error_log("McAvailabilityModel where() called with: " . json_encode($data));
        
        if (isset($data['consultant_id'])) {
            error_log("Searching for slots with consultant_id: " . $data['consultant_id']);
        }
        
        if (isset($data['date'])) {
            error_log("Searching for slots on date: " . $data['date']);
        }
        
        try {
            // Construct query
            $query = "SELECT * FROM {$this->table} WHERE ";
            $params = [];
            $i = 0;
            
            foreach ($data as $key => $value) {
                if ($i > 0) {
                    $query .= " AND ";
                }
                $query .= "$key = :$key";
                $params[$key] = $value;
                $i++;
            }
            
            error_log("SQL Query: " . $query);
            
            // Execute query
            $results = $this->query($query, $params);
            
            // Debug results
            $resultCount = is_array($results) ? count($results) : ($results ? 1 : 0);
            error_log("McAvailabilityModel where() returned $resultCount results");
            
            if ($resultCount > 0 && is_array($results)) {
                error_log("First result: " . json_encode($results[0]));
            }
            
            return $this->ensureObjects($results);
        } catch (Exception $e) {
            error_log("Error in McAvailabilityModel where(): " . $e->getMessage());
            return false;
        }
    }
} 