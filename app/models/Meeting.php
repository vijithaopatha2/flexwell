<?php

/**
 * Meeting class
 */
class Meeting
{
    use Model;

    protected $table = 'meetings';
    protected $allowedColumns = ['title', 'date', 'time', 'duration', 'email'];

    public function addMeeting($data)
    {
        return $this->insert($data);
    }

    public function getMeetings()
    {
        return $this->getAll();
    }

    public function getMeetingById($id)
    {
        return $this->first(['id' => $id]);
    }

    public function updateMeeting($id, $data)
    {
        return $this->update($id, $data);
    }

    public function deleteMeeting($id)
    {
        return $this->delete($id);
    }
}
