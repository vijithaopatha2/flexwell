<?php

/**
 * MedicalConsultant controller
 */
class MedicalConsultant
{
    use Controller;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function checkAuth()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4) {
            redirect('Login');
            exit();
        }
    }

    private function getConsultant()
    {
        $consultantModel = new MedicalConsultantModel();
        $consultantData = $consultantModel->first(['UserID' => $_SESSION['USER']->UserID]);
        $consultant = $consultantData ? (object)$consultantData : null;
        
        if (!$consultant) {
            $consultantId = $consultantModel->insert([
                'UserID' => $_SESSION['USER']->UserID,
                'Specialization' => 'both'
            ]);
            
            if ($consultantId) {
                $consultantData = $consultantModel->first(['McID' => $consultantId]);
                $consultant = $consultantData ? (object)$consultantData : null;
            }
        }
        
        return $consultant;
    }

    private function jsonResponse($data) 
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function index()
    {
        $this->checkAuth();
        
        $consultantModel = new MedicalConsultantModel();
        $availabilityModel = new McAvailabilityModel();
        
        $consultant = $this->getConsultant();
        $data = [];
        
        if ($consultant) {
            $bookings = $availabilityModel->getConsultantBookings($consultant->McID);
            
            $weekStart = date('Y-m-d', strtotime('monday this week'));
            $weekEnd = date('Y-m-d', strtotime('sunday this week'));
            $today = date('Y-m-d');
            $now = date('H:i:s');
            
            $weeklyCompleted = $weeklyPending = $todayCompleted = $todayPending = 0;
            $todayConsultations = [];
            
            if ($bookings) {
                foreach ($bookings as $booking) {
                    $booking = is_array($booking) ? (object)$booking : $booking;
                    
                    if (isset($booking->date) && $booking->date >= $weekStart && $booking->date <= $weekEnd && 
                        isset($booking->is_booked) && $booking->is_booked) {
                        if ($booking->date < $today || ($booking->date == $today && isset($booking->start_time) && $booking->start_time < $now)) {
                            $weeklyCompleted++;
                        } else {
                            $weeklyPending++;
                        }
                    }
                    
                    if (isset($booking->date) && $booking->date == $today && 
                        isset($booking->is_booked) && $booking->is_booked) {
                        if (isset($booking->start_time) && $booking->start_time < $now) {
                            $todayCompleted++;
                        } else {
                            $todayPending++;
                            
                            $todayConsultations[] = (object)[
                                'client_name' => $booking->client_name ?? 'Client',
                                'time' => isset($booking->start_time) ? date('h:i A', strtotime($booking->start_time)) : 'N/A',
                                'status' => 'Pending',
                                'meeting_id' => $booking->meeting_id ?? $booking->id ?? null
                            ];
                        }
                    }
                }
            }
            
            $data['weekly_completed'] = $weeklyCompleted;
            $data['weekly_pending'] = $weeklyPending;
            $data['today_completed'] = $todayCompleted;
            $data['today_pending'] = $todayPending;
            $data['today_consultations'] = $todayConsultations;
        }
        
        $this->view('mc/mcdash', $data);
    }

    public function allConsultations()
    {
        $this->checkAuth();
        
        $data['meeting'] = [];
        $consultant = $this->getConsultant();
        
        if ($consultant) {
            $mcMeetingModel = new McMeeting();
            $upcomingMeetingsData = $mcMeetingModel->getUpcomingMeetingsForConsultant($consultant->McID);
            $upcomingMeetings = [];
            
            if ($upcomingMeetingsData) {
                foreach ($upcomingMeetingsData as $meeting) {
                    $meeting = is_array($meeting) ? (object)$meeting : $meeting;
                    
                    // Only include meetings that aren't cancelled
                    if (isset($meeting->Status) && $meeting->Status !== 'cancelled') {
                        $upcomingMeetings[] = (object)[
                            'MeetingId' => $meeting->ID ?? null, 
                            'UserName' => $meeting->UserName ?? 'Unknown Client', 
                            'Date' => isset($meeting->Date) ? date('F j, Y', strtotime($meeting->Date)) : 'N/A',
                            'Time' => isset($meeting->Date) ? date('h:i A', strtotime($meeting->Date)) : 'N/A',
                            'Role' => 'Medical Practitioner', 
                            'Approval' => 1,
                            'MeetingLink' => $meeting->link
                        ];
                    }
                }
            }
            
            $data['meeting'] = $upcomingMeetings;
        }
        
        // Check for flash messages
        if (isset($_SESSION['message'])) {
            $data['message'] = $_SESSION['message'];
            unset($_SESSION['message']);
        }
        
        if (isset($_SESSION['error'])) {
            $data['error'] = $_SESSION['error'];
            unset($_SESSION['error']);
        }
        
        $this->view('mc/upcomingAppointment', $data);
    }

    public function completedAppointment()
    {
        $this->checkAuth();
        
        $consultant = $this->getConsultant();
        $completedConsultations = [];
        
        if ($consultant) {
            $mcMeetingModel = new McMeeting();
            $prescriptionModel = new Prescription();
            
            $completedMeetings = $mcMeetingModel->query(
                "SELECT mm.*, u.UserName as client_name
                FROM medical_meetings mm
                JOIN users u ON mm.UserID = u.UserID
                WHERE mm.ConsultantID = :consultant_id
                AND mm.Status = 'completed'
                ORDER BY mm.Date DESC",
                ['consultant_id' => $consultant->McID]
            );
            
            if ($completedMeetings) {
                foreach ($completedMeetings as $meeting) {
                    $meeting = is_array($meeting) ? (object)$meeting : $meeting;
                    
                    $meetingDate = new DateTime($meeting->Date);
                    
                    // Check for prescriptions for this meeting
                    $hasPrescription = !empty($meeting->prescription_id);
                    
                    // If not found directly, check the prescriptions table
                    if (!$hasPrescription && isset($meeting->ID)) {
                        $prescriptions = $prescriptionModel->getByMeetingId($meeting->ID);
                        $hasPrescription = !empty($prescriptions);
                    }
                    
                    $completedConsultations[] = (object)[
                        'id' => $meeting->ID,
                        'client_id' => $meeting->UserID,
                        'client_name' => $meeting->client_name ?? 'Client',
                        'consultation_date' => $meetingDate->format('F j, Y'),
                        'consultation_time' => $meetingDate->format('h:i A'),
                        'age' => $meeting->age ?? '25',
                        'gender' => $meeting->gender ?? 'Male',
                        'doctor_name' => $_SESSION['USER']->UserName,
                        'specialization' => $consultant->Specialization ?? 'General',
                        'duration' => '30 minutes',
                        'has_prescription' => $hasPrescription ? '1' : '0'
                    ];
                }
            }
            
            $availabilityModel = new McAvailabilityModel();
            $bookings = $availabilityModel->getConsultantBookings($consultant->McID);
            
            $now = date('Y-m-d');
            $currentTime = date('H:i:s');
            
            if ($bookings) {
                foreach ($bookings as $booking) {
                    $booking = is_array($booking) ? (object)$booking : $booking;
                    
                    if (isset($booking->is_booked) && $booking->is_booked && 
                        isset($booking->date) && ($booking->date < $now || 
                        ($booking->date == $now && isset($booking->start_time) && $booking->start_time < $currentTime))) {
                        
                        if (!empty($booking->meeting_id)) {
                            $skip = false;
                            foreach ($completedConsultations as $consult) {
                                if (isset($consult->id) && $consult->id == $booking->meeting_id) {
                                    $skip = true;
                                    break;
                                }
                            }
                            if ($skip) continue;
                        }
                        
                        $clientAge = '25';
                        $clientGender = 'Male';
                        $clientId = $booking->client_id ?? null;
                        
                        if ($clientId) {
                            $clientModel = new User();
                            $clientData = $clientModel->first(['UserID' => $clientId]);
                            if ($clientData) {
                                $client = (object)$clientData;
                                if (isset($client->Age)) $clientAge = $client->Age;
                                if (isset($client->Gender)) $clientGender = $client->Gender;
                            }
                        }
                        
                        // Check if this booking has prescriptions
                        $hasPrescription = false;
                        
                        // Check by meeting_id if it exists
                        if (!empty($booking->meeting_id)) {
                            $prescriptions = $prescriptionModel->getByMeetingId($booking->meeting_id);
                            $hasPrescription = !empty($prescriptions);
                        }
                        
                        // If no meeting_id, check by booking id as some older prescriptions might use this
                        if (!$hasPrescription && isset($booking->id)) {
                            $prescriptions = $prescriptionModel->getByMeetingId($booking->id);
                            $hasPrescription = !empty($prescriptions);
                        }
                        
                        $completedConsultations[] = (object)[
                            'id' => $booking->meeting_id ?? $booking->id ?? null,
                            'client_id' => $clientId,
                            'client_name' => $booking->client_name ?? 'Client',
                            'consultation_date' => isset($booking->date) ? date('F j, Y', strtotime($booking->date)) : 'N/A',
                            'consultation_time' => isset($booking->start_time) ? date('h:i A', strtotime($booking->start_time)) : 'N/A',
                            'age' => $clientAge,
                            'gender' => $clientGender,
                            'doctor_name' => $_SESSION['USER']->UserName,
                            'specialization' => $consultant->Specialization ?? 'N/A',
                            'duration' => '30 minutes',
                            'has_prescription' => $hasPrescription ? '1' : '0'
                        ];
                    }
                }
            }
        }
        
        $data['consultations'] = $completedConsultations;
        $this->view('mc/completedAppointment', $data);
    }

    public function availability()
    {
        $this->checkAuth();
        
        $consultant = $this->getConsultant();
        $availabilityModel = new McAvailabilityModel();
        
        $data['consultant'] = $consultant;
        $data['consultantData'] = $consultant;
        $data['availabilities'] = $availabilityModel->getConsultantBookings($consultant ? $consultant->McID : null);
        
        $this->view('mc/availability', $data);
    }

    public function profile()
    {
        $this->checkAuth();

        
        
        $this->view('mc/mcProfile', [
            'user' => $_SESSION['USER'],
            'consultant' => $this->getConsultant()
        ]);
    }

    public function getTimeSlots()
    {
        if (empty($_SESSION['USER'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $date = $_GET['date'] ?? null;
        $consultantId = $_GET['consultant_id'] ?? null;
        
        if (!$date || !$consultantId) {
            $this->jsonResponse(['success' => false, 'message' => 'Missing required parameters']);
            return;
        }
        
        $availabilityModel = new McAvailabilityModel();
        $slots = $availabilityModel->where([
            'consultant_id' => $consultantId,
            'date' => $date
        ]);
        
        $formattedSlots = [];
        foreach ($slots as $slot) {
            $slotObj = is_array($slot) ? (object)$slot : $slot;
            $formattedSlots[] = [
                'id' => $slotObj->id,
                'consultant_id' => $slotObj->consultant_id,
                'start_time' => $slotObj->start_time,
                'end_time' => $slotObj->end_time,
                'is_booked' => (int)$slotObj->is_booked,
                'date' => $slotObj->date,
            ];
        }
        
        $this->jsonResponse([
            'success' => true,
            'slots' => $formattedSlots
        ]);
    }

    public function addTimeSlot()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4) {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid request method']);
            return;
        }
        
        $date = $_POST['date'] ?? null;
        $startTime = $_POST['start_time'] ?? null;
        $endTime = $_POST['end_time'] ?? null;
        
        if (!$date || !$startTime || !$endTime) {
            $this->jsonResponse(['success' => false, 'message' => 'Missing required fields']);
            return;
        }
        
        if ($startTime >= $endTime || strtotime("$date $startTime") <= time()) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid time values']);
            return;
        }
        
        $consultant = $this->getConsultant();
        if (!$consultant) {
            $this->jsonResponse(['success' => false, 'message' => 'Consultant not found']);
            return;
        }
        
        $availabilityModel = new McAvailabilityModel();
        $existingSlots = $availabilityModel->where([
            'consultant_id' => $consultant->McID,
            'date' => $date
        ]);
        
        if ($existingSlots) {
            $existingSlots = is_array($existingSlots) ? $existingSlots : [$existingSlots];
            foreach ($existingSlots as $slot) {
                $slot = is_array($slot) ? (object)$slot : $slot;
                if (
                    ($startTime >= $slot->start_time && $startTime < $slot->end_time) ||
                    ($endTime > $slot->start_time && $endTime <= $slot->end_time) ||
                    ($startTime <= $slot->start_time && $endTime >= $slot->end_time)
                ) {
                    $this->jsonResponse(['success' => false, 'message' => 'Time slot overlaps with existing slot']);
                    return;
                }
            }
        }
        
        $slotId = $availabilityModel->insert([
            'consultant_id' => $consultant->McID,
            'date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'is_booked' => 0
        ]);
        
        $this->jsonResponse([
            'success' => (bool)$slotId, 
            'message' => $slotId ? 'Time slot added successfully' : 'Failed to add time slot',
            'id' => $slotId ?: null
        ]);
    }

    public function deleteTimeSlot()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4 || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized or invalid request']);
            return;
        }
        
        $slotId = $_POST['id'] ?? null;
        if (!$slotId) {
            $this->jsonResponse(['success' => false, 'message' => 'Missing slot ID']);
            return;
        }
        
        $consultant = $this->getConsultant();
        $availabilityModel = new McAvailabilityModel();
        $slotData = $availabilityModel->first(['id' => $slotId]);
        
        if (!$slotData) {
            $this->jsonResponse(['success' => false, 'message' => 'Time slot not found']);
            return;
        }
        
        $slot = (object)$slotData;
        
        if ($slot->consultant_id != $consultant->McID || $slot->is_booked) {
            $this->jsonResponse(['success' => false, 'message' => 'Cannot delete this time slot']);
            return;
        }
        
        $result = $availabilityModel->delete($slotId);
        $this->jsonResponse([
            'success' => (bool)$result,
            'message' => $result ? 'Time slot deleted successfully' : 'Failed to delete time slot'
        ]);
    }

    public function saveSpecialization()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4 || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized or invalid request']);
            return;
        }
        
        $specialization = $_POST['specialization'] ?? null;
        if (!$specialization || !in_array($specialization, ['exercise', 'nutrition', 'both'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid specialization']);
            return;
        }
        
        $consultant = $this->getConsultant();
        if (!$consultant) {
            $this->jsonResponse(['success' => false, 'message' => 'Consultant not found']);
            return;
        }
        
        $consultantModel = new MedicalConsultantModel();
        $result = $consultantModel->update($consultant->McID, ['Specialization' => $specialization]);
        
        $this->jsonResponse([
            'success' => (bool)$result,
            'message' => $result ? 'Specialization saved successfully' : 'Failed to update specialization'
        ]);
    }

    public function updateProfile()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4 || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized or invalid request']);
            return;
        }
        
        $userModel = new User();
        $user = $_SESSION['USER'];
        $data = [];
        
        if (isset($_POST['name'])) $data['UserName'] = $_POST['name'];
        if (isset($_POST['email'])) $data['Email'] = $_POST['email'];
        if (isset($_POST['phone'])) $data['Phone'] = $_POST['phone'];
        
        $result = true;
        if (!empty($data)) {
            $result = $userModel->update($user->UserID, $data);
        }
        
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            
            if (!in_array(strtolower($extension), $allowed)) {
                $this->jsonResponse(['success' => false, 'message' => 'Invalid file type']);
                return;
            }
            
            $uploadDir = 'uploads/profiles/';
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $filename = "profile_" . $user->UserID . "_" . time() . "." . $extension;
            $destination = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
                $result = $userModel->update($user->UserID, ['ProfileImage' => $destination]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to upload profile image']);
                return;
            }
        }
        
        $this->jsonResponse([
            'success' => (bool)$result,
            'message' => $result ? 'Profile updated successfully' : 'Failed to update profile'
        ]);
    }

    public function changePassword()
    {
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 4 || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized or invalid request']);
            return;
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword) || $newPassword !== $confirmPassword) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid password data']);
            return;
        }
        
        $userModel = new User();
        $user = $_SESSION['USER'];
        
        if (!password_verify($currentPassword, $user->Password)) {
            $this->jsonResponse(['success' => false, 'message' => 'Current password is incorrect']);
            return;
        }
        
        $result = $userModel->update($user->UserID, ['Password' => password_hash($newPassword, PASSWORD_DEFAULT)]);
        
        $this->jsonResponse([
            'success' => (bool)$result,
            'message' => $result ? 'Password updated successfully' : 'Failed to update password'
        ]);
    }

    public function savePrescription()
    {
        $this->checkAuth();
        
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            redirect('MedicalConsultant/completedAppointment');
            return;
        }
        
        $meetingId = $_POST['meeting_id'] ?? null;
        $prescriptionId = $_POST['prescription_id'] ?? null;
        
        // Convert human-readable date to MySQL format (YYYY-MM-DD)
        $consultationDate = $_POST['consultation_date'] ?? date('Y-m-d');
        if ($consultationDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $consultationDate)) {
            // Try to parse the date if it's not already in YYYY-MM-DD format
            $dateObj = DateTime::createFromFormat('F j, Y', $consultationDate);
            if ($dateObj) {
                $consultationDate = $dateObj->format('Y-m-d');
            } else {
                // Fallback to current date if parsing fails
                $consultationDate = date('Y-m-d');
            }
        }
        
        $prescriptionData = [
            'client_name' => $_POST['client_name'] ?? '',
            'age' => intval($_POST['age'] ?? 0),
            'gender' => $_POST['gender'] ?? '',
            'consultation_date' => $consultationDate,
            'medication_name' => $_POST['medication_name'] ?? '',
            'dosage' => $_POST['dosage'] ?? '',
            'frequency' => $_POST['frequency'] ?? '',
            'duration' => $_POST['duration'] ?? '',
            'instructions' => $_POST['instructions'] ?? '',
            'doctor_name' => $_POST['doctor_name'] ?? '',
            'specialization' => $_POST['specialization'] ?? '',
            'meeting_id' => $meetingId
        ];
        
        $requiredFields = ['client_name', 'medication_name', 'dosage', 'frequency', 'duration'];
        foreach ($requiredFields as $field) {
            if (empty($prescriptionData[$field])) {
                $_SESSION['error'] = "Please fill all required fields";
                redirect('MedicalConsultant/completedAppointment');
                return;
            }
        }
        
        $prescriptionModel = new Prescription();
        
        if ($prescriptionId) {
            $success = $prescriptionModel->update($prescriptionId, $prescriptionData);
        } else {
            // Create new prescription and get the ID
            $newId = $prescriptionModel->createPrescription($prescriptionData);
            
            // Check if prescription is in database, regardless of return value
            $success = false;
            if ($newId) {
                $success = true;
                
                // Update the meeting with the prescription ID
                if ($meetingId) {
                    // Check if this is a medical_meeting record
                    $mcMeetingModel = new McMeeting();
                    $meetingData = $mcMeetingModel->first(['ID' => $meetingId]);
                    
                    if ($meetingData) {
                        // Update the meeting with prescription ID and status
                        $mcMeetingModel->update($meetingId, [
                            'Status' => 'completed',
                            'prescription_id' => $newId
                        ]);
                    } else {
                        // This might be a consultant_availability record
                        // Check if we need to create a medical_meeting for it
                        $availabilityModel = new McAvailabilityModel();
                        $bookingData = $availabilityModel->first(['id' => $meetingId]);
                        
                        if ($bookingData) {
                            // Create a medical_meeting entry for this booking if it doesn't exist
                            $booking = (object)$bookingData;
                            $meetingParams = [
                                'UserID' => $booking->client_id ?? null,
                                'ConsultantID' => $booking->consultant_id ?? null,
                                'Date' => $booking->date . ' ' . $booking->start_time,
                                'Status' => 'completed',
                                'prescription_id' => $newId
                            ];
                            
                            // Only create if we have a client ID
                            if (!empty($meetingParams['UserID'])) {
                                $newMeetingId = $mcMeetingModel->insert($meetingParams);
                                
                                // Link the booking to the meeting
                                if ($newMeetingId) {
                                    $availabilityModel->update($meetingId, [
                                        'meeting_id' => $newMeetingId
                                    ]);
                                }
                            }
                        }
                    }
                }
            } else {
                // Double-check if prescription was actually created
                if ($meetingId) {
                    $prescriptions = $prescriptionModel->getByMeetingId($meetingId);
                    if (!empty($prescriptions)) {
                        // Found prescriptions for this meeting, so the insert probably worked
                        $success = true;
                    }
                }
            }
        }
        
        $_SESSION[$success ? 'message' : 'error'] = $success ? 
            "Prescription " . ($prescriptionId ? "updated" : "saved") . " successfully!" : 
            "Failed to " . ($prescriptionId ? "update" : "save") . " prescription";
            
        redirect('MedicalConsultant/completedAppointment');
    }

    public function getConsultantInfo()
    {
        $consultantId = $_GET['id'] ?? null;
        
        if (!$consultantId) {
            $this->jsonResponse(['success' => false, 'message' => 'Consultant ID is required']);
            return;
        }
        
        $db = Database::newInstance();
        $consultant = $db->read(
            "SELECT mc.*, u.UserName, u.Email, u.ProfileImage 
            FROM medical_consultants mc
            JOIN users u ON mc.UserID = u.UserID
            WHERE mc.McID = :consultant_id AND u.RoleID = 4
            LIMIT 1", 
            ['consultant_id' => $consultantId]
        );
        
        $this->jsonResponse([
            'success' => !empty($consultant),
            'consultant' => !empty($consultant) ? (object)$consultant[0] : null
        ]);
    }

    public function populateTestData()
    {
        if (!isset($_GET['dev_mode']) || $_GET['dev_mode'] !== 'true') {
            $this->jsonResponse(['success' => false, 'message' => 'Not authorized']);
            return;
        }
        
        $consultantId = $_GET['consultant_id'] ?? null;
        if (!$consultantId) {
            $this->jsonResponse(['success' => false, 'message' => 'Consultant ID is required']);
            return;
        }
        
        $consultantModel = new MedicalConsultantModel();
        if (!$consultantModel->first(['McID' => $consultantId])) {
            $this->jsonResponse(['success' => false, 'message' => 'Consultant not found']);
            return;
        }
        
        $slots = [];
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $startTimes = ['09:00:00', '10:00:00', '11:00:00', '13:00:00', '14:00:00'];
        $endTimes = ['09:30:00', '10:30:00', '11:30:00', '13:30:00', '14:30:00'];
        
        $availabilityModel = new McAvailabilityModel();
        
        for ($i = 0; $i < 5; $i++) {
            $data = [
                'consultant_id' => $consultantId,
                'date' => $tomorrow,
                'start_time' => $startTimes[$i],
                'end_time' => $endTimes[$i],
                'is_booked' => 0
            ];
            
            $id = $availabilityModel->insert($data);
            if ($id) $slots[] = array_merge(['id' => $id], $data);
        }
        
        $this->jsonResponse([
            'success' => !empty($slots),
            'message' => 'Added ' . count($slots) . ' test time slots',
            'slots' => $slots
        ]);
    }

    public function getPrescription($meetingId = null)
    {
        // Check if user is logged in (any role)
        if(empty($_SESSION['USER'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        // If no meetingId provided in the URL, try to get it from GET parameter
        if (!$meetingId) {
            $meetingId = $_GET['meeting_id'] ?? null;
        }
        
        if (!$meetingId) {
            $this->jsonResponse(['success' => false, 'message' => 'Meeting ID is required']);
            return;
        }
        
        $prescriptionModel = new Prescription();
        
        // Try to get prescriptions for this meeting ID
        $prescriptions = $prescriptionModel->getByMeetingId($meetingId);
        
        // If no prescriptions were found directly, check if this is a medical_meeting with a prescription_id
        if (empty($prescriptions)) {
            $mcMeetingModel = new McMeeting();
            $meetingData = $mcMeetingModel->first(['ID' => $meetingId]);
            
            if ($meetingData && !empty($meetingData['prescription_id'])) {
                // Get the prescription using the ID from the meeting
                $prescription = $prescriptionModel->first(['id' => $meetingData['prescription_id']]);
                if ($prescription) {
                    $prescriptions = [$prescription];
                }
            }
        }
        
        if (empty($prescriptions)) {
            $this->jsonResponse(['success' => false, 'message' => 'No prescriptions found']);
            return;
        }
        
        if (count($prescriptions) === 1) {
            $this->jsonResponse(['success' => true, 'prescription' => $prescriptions[0]]);
        } else {
            $this->jsonResponse(['success' => true, 'prescriptions' => $prescriptions]);
        }
    }

    // New method to handle meeting cancellation
    public function cancelMeeting($meetingId = null)
    {
        $this->checkAuth();
        
        if (!$meetingId) {
            $_SESSION['error'] = "Meeting ID is required to cancel a meeting";
            redirect('MedicalConsultant/allConsultations');
            return;
        }
        
        $mcMeetingModel = new McMeeting();
        $meetingData = $mcMeetingModel->first(['ID' => $meetingId]);
        
        if (!$meetingData) {
            $_SESSION['error'] = "Meeting not found";
            redirect('MedicalConsultant/allConsultations');
            return;
        }
        
        // Convert to object if it's an array
        $meeting = is_array($meetingData) ? (object)$meetingData : $meetingData;
        
        $consultant = $this->getConsultant();
        if (!$consultant || $meeting->ConsultantID != $consultant->McID) {
            $_SESSION['error'] = "You do not have permission to cancel this meeting";
            redirect('MedicalConsultant/allConsultations');
            return;
        }
        
        // Update the meeting status to cancelled
        $success = $mcMeetingModel->update($meetingId, ['Status' => 'cancelled']);
        
        // Also update the availability slot if there's a corresponding one
        $availabilityModel = new McAvailabilityModel();
        $availabilityModel->where([
            'meeting_id' => $meetingId
        ], function($slots) use ($availabilityModel) {
            if ($slots) {
                foreach ($slots as $slot) {
                    $availabilityModel->update($slot->id, [
                        'is_booked' => 0,
                        'client_id' => null,
                        'meeting_id' => null
                    ]);
                }
            }
        });
        
        $_SESSION[$success ? 'message' : 'error'] = $success 
            ? "Meeting cancelled successfully" 
            : "Failed to cancel meeting";
            
        redirect('MedicalConsultant/allConsultations');
    }
}
