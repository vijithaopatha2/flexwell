<?php
class TrainerAvailability
{
    use Model;
    protected $table = 'trainer_availability';
    protected $allowedColumns = [
        'trainer_id',
        'date',
        'start_time',
        'end_time',
        'is_booked'
    ];

    public function getTrainerAvailabilities($trainer_id)
    {
        $query = "SELECT * FROM $this->table 
                  WHERE trainer_id = :trainer_id 
                  ORDER BY date, start_time";
        return $this->query($query, ['trainer_id' => $trainer_id]);
    }

    public function addAvailability($data)
    {
        try {
            if (!$this->validateRequiredFields($data)) {
                return $this->errorResponse('MISSING_DATA');
            }

            if ($this->hasTimeOverlap(
                $data['trainer_id'],
                $data['date'],
                $data['start_time'],
                $data['end_time']
            )) {
                return $this->errorResponse('TIME_OVERLAP');
            }

            $data['is_booked'] = $data['is_booked'] ?? 0;
            return $this->successResponse($this->insert($data));
        } catch (Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    private function hasTimeOverlap($trainer_id, $date, $start_time, $end_time)
    {
        $existingSlots = $this->query(
            "SELECT start_time, end_time FROM $this->table 
             WHERE trainer_id = :trainer_id 
             AND date = :date",
            compact('trainer_id', 'date')
        );

        if (empty($existingSlots)) return false;

        foreach ($existingSlots as $slot) {
            if ($this->timeRangesOverlap(
                $start_time,
                $end_time,
                $slot->start_time,
                $slot->end_time
            )) {
                return true;
            }
        }
        return false;
    }

    private function timeRangesOverlap($newStart, $newEnd, $existingStart, $existingEnd)
    {
        $newStartTime = strtotime($newStart);
        $newEndTime = strtotime($newEnd);
        $existingStartTime = strtotime($existingStart);
        $existingEndTime = strtotime($existingEnd);
        
        return ($newStartTime < $existingEndTime) && ($newEndTime > $existingStartTime);
    }

    public function deleteAvailability($id, $trainer_id)
    {
        return $this->query(
            "DELETE FROM $this->table 
             WHERE id = :id AND trainer_id = :trainer_id",
            compact('id', 'trainer_id')
        );
    }

    public function getAvailabilityByDateRange($trainer_id, $start_date, $end_date)
    {
        $query = "SELECT * FROM $this->table 
                  WHERE trainer_id = :trainer_id 
                  AND date BETWEEN :start_date AND :end_date 
                  ORDER BY date, start_time";
        return $this->query($query, compact('trainer_id', 'start_date', 'end_date'));
    }

    public function getAvailableSlotsForClient($client_id, $start_date, $end_date)
    {
        try {
            $trainer_id = $this->getAssignedTrainerId($client_id);
            if (!$trainer_id) return [];

            $availableSlots = $this->getAvailableSlotsQuery($trainer_id, $start_date);
            $existingMeetings = $this->getExistingMeetings($trainer_id, $start_date);

            return $this->filterSlotsByMeetings($availableSlots, $existingMeetings);
        } catch (Exception $e) {
            $this->logException($e);
            return [];
        }
    }

    private function getAssignedTrainerId($user_id)
    {
        // First get the client ID from the user ID
        $client_model = new Client();
        $client_data = $client_model->getClientByUserID($user_id);
        
        if (!$client_data || empty($client_data)) {
            return null;
        }
        
        $client_id = $client_data[0]->ClientID;
        
        // Now get the trainer ID using the client ID
        $result = $this->query(
            "SELECT TrainerID FROM Assignments 
             WHERE ClientID = :client_id 
             LIMIT 1",
            ['client_id' => $client_id]
        );
        
        if (!$result) {
            return null;
        }
        
        $trainer_id = $result[0]->TrainerID;
        
        // Convert trainer ID to user ID
        $trainer_model = new Trainer();
        $trainer_data = $trainer_model->getTrainerWithUser($trainer_id);
        
        return $trainer_data ? $trainer_data->UserID : null;
    }

    private function getAvailableSlotsQuery($trainer_id, $date)
    {
        return $this->query(
            "SELECT ta.*, u.UserName as trainer_name 
             FROM $this->table ta
             JOIN users u ON ta.trainer_id = u.UserID
             WHERE ta.trainer_id = :trainer_id 
             AND ta.date = :date 
             AND ta.is_booked = 0
             ORDER BY ta.date, ta.start_time",
            compact('trainer_id', 'date')
        );
    }

    private function getExistingMeetings($trainer_id, $date)
    {
        return $this->query(
            "SELECT Date, Time as start_time 
             FROM trainer_meetings 
             WHERE TrainerId = :trainer_id 
             AND Date = :date",
            compact('trainer_id', 'date')
        );
    }

    private function filterSlotsByMeetings($slots, $meetings)
    {
        return array_filter($slots, function($slot) use ($meetings) {
            foreach ($meetings as $meeting) {
                if ($slot->start_time === $meeting->start_time) {
                    return false;
                }
            }
            return true;
        });
    }

    private function validateRequiredFields($data)
    {
        return !empty($data['trainer_id']) 
            && !empty($data['date']) 
            && !empty($data['start_time']) 
            && !empty($data['end_time']);
    }

    private function errorResponse($error, $message = '')
    {
        return ['success' => false, 'error' => $error, 'message' => $message];
    }

    private function successResponse($insert_id)
    {
        return ['success' => true, 'id' => $insert_id];
    }

    private function exceptionResponse($e)
    {
        error_log("Exception: " . $e->getMessage());
        return ['success' => false, 'error' => 'EXCEPTION', 'message' => $e->getMessage()];
    }

    private function logException($e)
    {
        error_log("Error in getAvailableSlotsForClient: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
    }

    public function markAsBooked($slot_id)
    {
        return $this->updateSlotStatus($slot_id, 1);
    }

    public function markAsAvailable($slot_id)
    {
        return $this->updateSlotStatus($slot_id, 0);
    }

    private function updateSlotStatus($slot_id, $status)
    {
        $query = "UPDATE $this->table SET is_booked = :status 
                  WHERE id = :slot_id";
        return $this->query($query, ['slot_id' => $slot_id, 'status' => $status]);
    }
}