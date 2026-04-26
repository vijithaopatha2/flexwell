<?php

/**
 * McMeeting Model
 *
 * Handles database interactions for the medical_meetings table.
 */
class McMeeting
{
    use Model;

    // Define the table name
    protected $table = 'medical_meetings';

    // Define allowed columns for insertion/update based on the schema
    // Exclude auto-increment ID, created_at, updated_at (handled by DB)
    protected $allowedColumns = [
        'UserID',
        'ConsultantID',
        'Date',
        'Status',
        'Specialization',
        'Notes',
        'link',
        'prescription_id'
    ];

    // You can add more specific methods here as needed, for example:

    /**
     * Find meetings by client ID
     * @param int $userId
     * @return array|false
     */
    public function findByClientId($userId)
    {
        return $this->where(['UserID' => $userId]);
    }

    /**
     * Find meetings by consultant ID
     * @param int $consultantId
     * @return array|false
     */
    public function findByConsultantId($consultantId)
    {
        return $this->where(['ConsultantID' => $consultantId]);
    }

    /**
     * Update the status of a meeting
     * @param int $meetingId
     * @param string $newStatus
     * @return bool
     */
    public function updateStatus($meetingId, $newStatus)
    {
        // Ensure the status is valid (optional but recommended)
        $validStatuses = ['pending', 'approved', 'completed', 'cancelled'];
        if (!in_array($newStatus, $validStatuses)) {
            return false; // Or throw an exception
        }
        return $this->update($meetingId, ['Status' => $newStatus]);
    }

    /**
     * Get upcoming meetings for a specific consultant, including client name.
     * Assumes 'pending' and 'approved' statuses are upcoming.
     * Assumes the primary key of medical_meetings is 'id'.
     * 
     * @param int $consultantId
     * @return array|false
     */
    public function getUpcomingMeetingsForConsultant($consultantId)
    {
        $today = date('Y-m-d');
        
        // Assumes the primary key of the medical_meetings table is 'id'
        $query = "SELECT mm.*, u.UserName 
                  FROM {$this->table} mm 
                  JOIN users u ON mm.UserID = u.UserID 
                  WHERE mm.ConsultantID = :consultantId 
                  AND mm.Date >= :today
                  AND mm.Status IN ('pending', 'approved') 
                  ORDER BY mm.Date ASC";

        return $this->query($query, [
            'consultantId' => $consultantId,
            'today' => $today
        ]);
    }

    /**
     * Get upcoming meetings for a specific client, including consultant name.
     * Includes meetings with 'pending' and 'approved' statuses.
     * 
     * @param int $userId Client user ID
     * @return array|false
     */
    public function getUpcomingMeetingsForClient($userId)
    {
        $today = date('Y-m-d');
        
        $query = "SELECT mm.*, mc.McID, u.UserName as ConsultantName, 
                  DATE_FORMAT(mm.Date, '%Y-%m-%d') as Date,
                  DATE_FORMAT(mm.Date, '%H:%i') as Time,
                  mm.Specialization,
                  mm.link as MeetingLink
                  FROM {$this->table} mm 
                  JOIN medical_consultant mc ON mm.ConsultantID = mc.McID
                  JOIN users u ON mc.UserId = u.UserID 
                  WHERE mm.UserID = :userId 
                  AND mm.Date >= :today
                  AND mm.Status IN ('pending', 'approved') 
                  ORDER BY mm.Date ASC";

        return $this->query($query, [
            'userId' => $userId,
            'today' => $today
        ]);
    }

    public function getPendingMeetings()
    {
        $query = "SELECT mm.*, 
                        u.UserName as ClientName, 
                        mc.McID, 
                        mu.UserName as ConsultantName, 
                        DATE_FORMAT(mm.Date, '%Y-%m-%d') as Date,
                        DATE_FORMAT(mm.Date, '%H:%i') as Time
                FROM medical_meetings mm 
                JOIN users u ON mm.UserID = u.UserID 
                JOIN medical_consultant mc ON mm.ConsultantID = mc.McID 
                JOIN users mu ON mc.UserID = mu.UserID 
                WHERE mm.Status = 'pending' 
                ORDER BY mm.Date ASC";

        return $this->query($query);
    }
}
