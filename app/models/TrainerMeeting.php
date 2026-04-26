<?php

class TrainerMeeting
{
    use Model;

    protected $table = 'trainer_meetings';
    protected $allowedColumns = [
        'Meeting_Id',
        'Date',
        'Time',
        'ClientId',
        'TrainerId',
        'MeetingLink',
        'created_at'
    ];

    public function validate($data)
    {
        $this->errors = [];

        // Validate Date
        if (empty($data['Date'])) {
            $this->errors['Date'] = "Date is required";
        }

        // Validate Time
        if (empty($data['Time'])) {
            $this->errors['Time'] = "Time is required";
        }

        // Validate Client ID
        if (empty($data['ClientId'])) {
            $this->errors['ClientId'] = "Client ID is required";
        }

        // Validate Trainer ID
        if (empty($data['TrainerId'])) {
            $this->errors['TrainerId'] = "Trainer ID is required";
        }

        if (count($this->errors) == 0) {
            return true;
        }

        return false;
    }

    public function createFromRequest($requestMeeting)
    {
        // Generate Google Meet link
        $meetLink = $this->generateGoogleMeetLink($requestMeeting->Date, $requestMeeting->Time);

        $data = [
            'Date' => $requestMeeting->Date,
            'Time' => $requestMeeting->Time,
            'ClientId' => $requestMeeting->UserId,
            'TrainerId' => $requestMeeting->TrainerId,
            'MeetingLink' => $meetLink,
            'created_at' => date("Y-m-d H:i:s")
        ];

        if ($this->validate($data)) {
            return $this->insert($data);
        }

        return false;
    }

    private function generateGoogleMeetLink($date, $time)
    {
        // Format date and time for the meeting
        $dateTime = date('Ymd', strtotime($date)) . 'T' . str_replace(':', '', $time);
        
        // Generate a unique meeting ID using date, time and random string
        $meetingId = strtolower(substr(md5($dateTime . rand()), 0, 10));
        
        // Create Google Meet link
        return "https://meet.google.com/" . $meetingId;
    }

    public function getTrainerMeetings($trainerId)
    {
        $query = "SELECT tm.*, u.UserName as ClientName 
                 FROM $this->table tm 
                 JOIN users u ON tm.ClientId = u.UserID 
                 WHERE tm.TrainerId = :trainer_id 
                 ORDER BY tm.Date ASC, tm.Time ASC";
        
        return $this->query($query, ['trainer_id' => $trainerId]);
    }

    public function getClientMeetings($clientId)
    {
        $query = "SELECT tm.*, u.UserName as TrainerName 
                 FROM $this->table tm 
                 JOIN users u ON tm.TrainerId = u.UserID 
                 WHERE tm.ClientId = :client_id 
                 ORDER BY tm.Date ASC, tm.Time ASC";
        
        return $this->query($query, ['client_id' => $clientId]);
    }

    public function cancelMeeting($meeting_id)
    {
        $query = "DELETE FROM $this->table WHERE Meeting_Id = :meeting_id";
		$this->query($query, ['meeting_id' => $meeting_id]);
        return true;
    }

    public function getAllUpcomingMeetings()
    {
        $query = "SELECT tm.*, 
                        u.UserName as ClientName, 
                        t.UserName as TrainerName 
                FROM $this->table tm 
                JOIN client c ON tm.ClientId = c.ClientID 
                JOIN users u ON c.UserID = u.UserID 
                JOIN trainer tr ON tm.TrainerId = tr.TrainerID 
                JOIN users t ON tr.UserID = t.UserID 
                WHERE tm.Date > CURDATE() 
                ORDER BY tm.Date ASC, tm.Time ASC";

        return $this->query($query);
    }

    public function getUpcomingMeetingsForTrainer($trainerId)
    {
        $query = "SELECT tm.*, 
                        u.UserName as ClientName, 
                        tm.MeetingLink, 
                        DATE_FORMAT(tm.Date, '%Y-%m-%d') as MeetingDate, 
                        DATE_FORMAT(tm.Time, '%H:%i') as MeetingTime 
                FROM {$this->table} tm 
                JOIN client c ON tm.ClientId = c.ClientID 
                JOIN users u ON c.UserID = u.UserID 
                WHERE tm.TrainerId = :trainer_id 
                AND tm.Date >= CURDATE() 
                ORDER BY tm.Date ASC, tm.Time ASC";

        return $this->query($query, ['trainer_id' => $trainerId]);
    }
} 