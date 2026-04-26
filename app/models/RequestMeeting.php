<?php 

/**
 * RequestMeeting class
 */
class RequestMeeting
{
	
	use Model;
    use Database;

	protected $table = 'request_meeting';

	protected $allowedColumns = [

        'MeetingId',
		'UserId',
		'Date',
		'Time'
	];


	public function insertRequestMeeting($data)
    {
        // Extract only the fields needed for the SQL query
        $params = [
            'UserId' => $data['UserId'] ?? null,
            'Date' => $data['Date'] ?? null,
            'Time' => $data['Time'] ?? null
        ];
        
        // Ensure all required parameters are present
        if (!$params['UserId'] || !$params['Date'] || !$params['Time']) {
            throw new Exception("Missing required fields for meeting insertion");
        }
        
        $query = "INSERT INTO request_meeting (UserId, Date, Time) VALUES (:UserId, :Date, :Time)";
        return $this->query($query, $params);
    }

    public function updateRequestMeeting($data)
    {
        $meetingId = $data['Meeting_Id'];
        $date = $data['Date'];
        $time = $data['Time'];
        
        $query = "UPDATE $this->table SET Date = :date, Time = :time WHERE Meeting_Id = :meeting_id";
        $this->query($query, [
            'date' => $date,
            'time' => $time,
            'meeting_id' => $meetingId
        ]);
        return true;
    }
    
    public function approveMeeting($meeting_id)
    {
        $query = "UPDATE $this->table SET Approval = 1 WHERE Meeting_Id = :meeting_id";
		$this->query($query, ['meeting_id' => $meeting_id]);
        return true;
    }

    public function cancelMeeting($meeting_id)
    {
        $query = "DELETE FROM $this->table WHERE Meeting_Id = :meeting_id";
		$this->query($query, ['meeting_id' => $meeting_id]);
        return true;
    }

    public function getTrainerRequests($trainerId)
    {
        $query = "SELECT rm.*, u.UserName 
                 FROM request_meeting rm 
                 JOIN Users u ON rm.UserId = u.UserID 
                 JOIN Client c ON u.UserID = c.UserID
                 JOIN Assignments a ON c.ClientID = a.ClientID 
                 JOIN Trainer t ON a.TrainerID = t.TrainerID
                 WHERE t.UserID = :trainer_user_id
                 ORDER BY rm.Date ASC, rm.Time ASC";
        
        return $this->query($query, ['trainer_user_id' => $trainerId]);
    }
    
    public function getMeetingById($meetingId)
    {
        $query = "SELECT rm.*, u.UserName
                 FROM request_meeting rm 
                 JOIN users u ON rm.UserId = u.UserID 
                 WHERE rm.Meeting_Id = :meeting_id";
        
        $result = $this->query($query, ['meeting_id' => $meetingId]);
        
        if ($result && count($result) > 0) {
            return $result[0];
        }
        
        return false;
    }
    
    /**
     * Get all pending meeting requests for a client
     * 
     * @param int $clientId The client's user ID
     * @return array Array of pending meeting requests
     */
    public function getPendingRequestsForClient($clientId)
    {
        $query = "SELECT rm.*, u.UserName as TrainerName 
                 FROM request_meeting rm 
                 JOIN users u ON rm.TrainerId = u.UserID 
                 WHERE rm.UserId = :client_id 
                 AND rm.Approval = 0
                 ORDER BY rm.Date ASC, rm.Time ASC";
        
        return $this->query($query, ['client_id' => $clientId]);
    }
    
    /**
     * Get all meetings for a client with their assigned trainer
     * 
     * @param int $clientId The client's user ID
     * @return array Array of meetings
     */
    public function getClientMeetings($clientId)
    {
        $query = "SELECT rm.*, u.UserName as TrainerName 
                 FROM request_meeting rm 
                 JOIN users u ON rm.TrainerId = u.UserID 
                 WHERE rm.UserId = :client_id 
                 ORDER BY rm.Date ASC, rm.Time ASC";
        
        return $this->query($query, ['client_id' => $clientId]);
    }
}