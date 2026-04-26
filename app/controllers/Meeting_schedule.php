<?php

/**
 * Meeting_schedule class
 */
class Meeting_schedule
{
    use Controller;

    public function index()
    {
        $meetingModel = new Meeting();

        // Fetch all meetings from the database
        $data['meetings'] = $meetingModel->getMeetings();

        // Pass flash message if exists
        if (isset($_SESSION['flash_message'])) {
            $data['flash_message'] = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
        }

        // Ensure the data is passed to the view
        $this->view('manager/scheduled_meeting', $data);
    }

    public function create(){
        $meetingModel = new Meeting();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Collect form data
            $meeting = [
                'title' => $_POST['title'],
                'date' => $_POST['date'],
                'time' => $_POST['time'],
                'duration' => $_POST['duration'],
                'email' => $_POST['email']
            ];

            // Add meeting to the database
            $meetingModel->addMeeting($meeting);

            // Set success message
            $_SESSION['flash_message'] = 'Meeting added successfully!';

            redirect('meeting_schedule');
        }

        $this->view('manager/create_meeting');
    }

    public function edit($id)
    {
        $meetingModel = new Meeting();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $meetingData = [
                'title' => $_POST['title'],
                'date' => $_POST['date'],
                'time' => $_POST['time'],
                'duration' => $_POST['duration'],
                'email' => $_POST['email']
            ];
            $meetingModel->updateMeeting($id, $meetingData);

            // Set success message
            $_SESSION['flash_message'] = 'Meeting updated successfully!';

            redirect('meeting_schedule');
        }

        $data['meeting'] = $meetingModel->getMeetingById($id);

        // Pass flash message if exists
        if (isset($_SESSION['flash_message'])) {
            $data['flash_message'] = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
        }

        $this->view('manager/edit_meeting', $data);
    }

    public function delete($id)
    {
        $meetingModel = new Meeting();
        $meetingModel->deleteMeeting($id);

        // Set success message
        $_SESSION['flash_message'] = 'Meeting deleted successfully!';

        redirect('meeting_schedule');
    }
}
