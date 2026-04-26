<?php 

/**
 * Meeting class
 */
class Meeting
{
    use Controller;

    public function index()
    {
        $username = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $userId = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;

        $requestMeeting = new RequestMeeting();
        
        // Get all meetings for the current user
        $allMeetings = $requestMeeting->getAll(['UserName' => $username]);
        
        // Separate meetings by 'With' value
        $trainerMeetings = [];
        $mcMeetings = [];
        
        if ($allMeetings) {
            foreach ($allMeetings as $meeting) {
                if (isset($meeting->With) && $meeting->With === 'Mc') {
                    $mcMeetings[] = $meeting;
                } else {
                    $trainerMeetings[] = $meeting;
                }
            }
        }

        $data = [];
        $data['trainer_meetings'] = $trainerMeetings;
        $data['mc_meetings'] = $mcMeetings;
        
        // Get approved meetings for client
        $approvedMeetings = $this->getApprovedMeetingsForClient($userId);
        
        // Separate approved meetings by 'With' value if it exists
        $trainerApprovedMeetings = [];
        $mcApprovedMeetings = [];
        
        if ($approvedMeetings) {
            foreach ($approvedMeetings as $meeting) {
                if (isset($meeting->With) && $meeting->With === 'Mc') {
                    $mcApprovedMeetings[] = $meeting;
                } else {
                    $trainerApprovedMeetings[] = $meeting;
                }
            }
        }
        
        $data['trainer_approved_meetings'] = $trainerApprovedMeetings;
        $data['mc_approved_meetings'] = $mcApprovedMeetings;
        
        // Get medical consultant meetings from mcmeeting table
        $mcMeetingModel = new McMeeting();
        $mcUpcomingMeetings = $mcMeetingModel->getUpcomingMeetingsForClient($userId);
        
        // If there are meetings from mcmeeting table, add them to mc_approved_meetings
        if ($mcUpcomingMeetings && is_array($mcUpcomingMeetings)) {
            foreach ($mcUpcomingMeetings as $meeting) {
                // Add the With property to identify as Mc meeting
                $meeting->With = 'Mc';
                $data['mc_approved_meetings'][] = $meeting;
            }
        }
        
        // Get medical consultant availability
        $availabilityModel = new McAvailabilityModel();
        $data['upcomingBookings'] = $availabilityModel->getClientUpcomingBookings($userId);
        $data['pastBookings'] = $availabilityModel->getClientPastBookings($userId);
        
        // Get consultant information
        $consultantModel = new MedicalConsultantModel();
        $data['consultants'] = $consultantModel->getAllWithUserInfo();
        
        // Count consultant meetings for the client
        $consultantCounts = [];
        if ($data['pastBookings']) {
            foreach ($data['pastBookings'] as $booking) {
                $consultantId = $booking->consultant_id;
                
                if (!isset($consultantCounts[$consultantId])) {
                    $consultantCounts[$consultantId] = 1;
                } else {
                    $consultantCounts[$consultantId]++;
                }
            }
        }
        
        $data['consultantCounts'] = $consultantCounts;
        $data['username'] = $username;
        $data['show_new_meeting'] = isset($_GET['action']) && $_GET['action'] === 'request_meeting';
        $data['show_update_meeting'] = false;
        
        // Check which tab to display (medical practitioner or trainer)
        $tab = isset($_GET['tab']) ? $_GET['tab'] : '';
        
        if ($tab === 'mc') {
            // Show medical practitioner view
            $this->view('client/medical-practitioner-meeting', $data);
        } else {
            // Default to trainer view or check if specifically requested
            $this->view('client/trainer-meeting', $data);
        }
    }

    public function insertMeeting()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $userId = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        $data = [];

        if (isset($_POST['slot_id']) && isset($_POST['trainer_id'])) {
            $availabilityModel = new TrainerAvailability();
            $slot = $availabilityModel->first(['id' => $_POST['slot_id']]);
            
            if (!$slot) {
                $_SESSION['error'] = "Selected time slot is no longer available";
                redirect("meeting");
                return;
            }
            
            $availabilityModel->markAsBooked($_POST['slot_id']);
            
            // Only include required fields for request_meeting table
            $data = [
                'UserId' => $userId,
                'Date' => $slot->date,
                'Time' => $slot->start_time
            ];
            
            // Store additional data in separate table if needed
            // For now, we're ignoring Title, Description and TrainerId
        } else {
            $data = [
                'UserId' => $userId,
                'Date' => $_POST['meeting_date'],
                'Time' => $_POST['meeting_time']
            ];
        }

        $RequestMeeting = new RequestMeeting();
        $RequestMeeting->insertRequestMeeting($data);

        redirect("meeting");
    }
    
    public function cancelMeeting($meeting_id)
    {
        (new RequestMeeting())->cancelMeeting($meeting_id);
        redirect("meeting");
        exit();
    }

    public function cancelMeeting2($meeting_id)
    {
        (new TrainerMeeting())->cancelMeeting($meeting_id);
        redirect("meeting");
        exit();
    }

    /**
     * Cancel a medical consultant meeting
     * 
     * @param int $meeting_id ID of the medical meeting to cancel
     */
    public function cancelMcMeeting($meeting_id)
    {
        if (!isset($_SESSION['USER'])) {
            redirect("login");
            exit();
        }
        
        $mcMeetingModel = new McMeeting();
        $meeting = $mcMeetingModel->first(['ID' => $meeting_id]);
        
        // Verify that the meeting exists and belongs to the current user
        if ($meeting && $meeting->UserID == $_SESSION['USER']->UserID) {
            // Update the meeting status to 'cancelled'
            $mcMeetingModel->updateStatus($meeting_id, 'cancelled');
            
            // If meeting is linked to an availability slot, free it up
            $availabilityModel = new McAvailabilityModel();
            $slot = $availabilityModel->first(['meeting_id' => $meeting_id]);
            if ($slot) {
                // Clear booking data from the slot
                $availabilityModel->freeSlot($slot->id);
            }
        }
        
        redirect("meeting?tab=mc");
        exit();
    }

    public function updateMeeting($Meeting_Id = null)
    {
        if ($Meeting_Id) {
            $requestMeeting = new RequestMeeting();
            $meeting = $requestMeeting->first(['Meeting_Id' => $Meeting_Id]);
            if ($meeting) {
                $data['meeting'] = $meeting;
                $data['show_update_meeting'] = true;
                $data['show_new_meeting'] = false;
                
                // Determine which view to load based on meeting type
                if (isset($meeting->With) && $meeting->With === 'Mc') {
                    // Medical practitioner meeting
                    $this->view('client/medical-practitioner-meeting', $data);
                } else {
                    // Default to trainer meeting
                    $this->view('client/trainer-meeting', $data);
                }
            } else {
                echo "Meeting not found";
            }
        } else {
            echo "No meeting specified";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        if (empty($_POST['meeting_id']) || empty($_POST['meeting_date']) || empty($_POST['meeting_time'])) {
            echo "Missing required fields";
            return;
        }

        $meetingId = $_POST['meeting_id'];
        $date = $_POST['meeting_date'];
        $time = $_POST['meeting_time'];

        // Validate time format (e.g., HH:MM)
        if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
            echo "Invalid time format";
            return;
        }

        // If slot_id is provided, mark it as booked
        if (!empty($_POST['slot_id'])) {
            $availabilityModel = new TrainerAvailability();
            $slot = $availabilityModel->first(['id' => $_POST['slot_id']]);
            
            if (!$slot) {
                $_SESSION['error'] = "Selected time slot is no longer available";
                redirect("meeting");
                return;
            }
            
            $availabilityModel->markAsBooked($_POST['slot_id']);
            // Use the date and time from the selected slot
            $date = $slot->date;
            $time = $slot->start_time;
        }

        $requestMeeting = new RequestMeeting();
        $data = [
            'Meeting_Id' => $meetingId,
            'Date' => $date,
            'Time' => $time
        ];
        
        if ($requestMeeting->updateRequestMeeting($data)) {
            redirect("meeting");
        } else {
            echo "Error updating meeting.";
        }
    }

    public function approveMeeting($meetingId)
    {
        if(!Auth::logged_in()) {
            $this->redirect('login');
        }

        $meeting = new RequestMeeting();
        $trainerMeeting = new TrainerMeeting();
        
        $requestedMeeting = $meeting->first(['Meeting_Id' => $meetingId]);
        
        if($requestedMeeting) {
            if($trainerMeeting->createFromRequest($requestedMeeting)) {
                $meeting->delete($meetingId);
                $this->sendMeetingApprovalEmails($requestedMeeting);
                $this->redirect('meetings');
                return;
            }
        }

        $_SESSION['error'] = "Could not approve meeting request";
        $this->redirect('meetings');
    }

    private function sendMeetingApprovalEmails($meeting)
    {
        $user = new User();
        $client = $user->first(['UserID' => $meeting->UserId]);
        $trainer = $user->first(['UserID' => $meeting->TrainerId]);

        $clientSubject = "Your Meeting Request has been Approved";
        $clientMessage = "Your meeting request for {$meeting->Date} at {$meeting->Time} has been approved.\n";
        $clientMessage .= "You can join the meeting using this link: " . $meeting->MeetingLink;

        $trainerSubject = "Meeting Confirmed";
        $trainerMessage = "Meeting with {$client->UserName} confirmed for {$meeting->Date} at {$meeting->Time}.\n";
        $trainerMessage .= "Join the meeting using this link: " . $meeting->MeetingLink;
    }

    private function getApprovedMeetingsForClient($clientId)
    {
        $query = "SELECT tm.*, u.UserName as TrainerName 
                 FROM trainer_meetings tm 
                 JOIN users u ON tm.TrainerId = u.UserID 
                 WHERE tm.ClientId = :client_id 
                 AND tm.Date >= CURDATE() 
                 ORDER BY tm.Date ASC, tm.Time ASC";
        
        return (new RequestMeeting())->query($query, ['client_id' => $clientId]);
    }
    
    public function new()
    {
        if (!isset($_SESSION['USER']) || $_SESSION['USER']->UserRole != 2) {
            redirect('login');
        }
        
        $data['UserName'] = $_SESSION['USER']->UserName;
        
        $clientId = $_SESSION['USER']->UserID;
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+30 days'));
        
        $availabilityModel = new TrainerAvailability();
        $trainerSlots = $availabilityModel->getAvailableSlotsForClient($clientId, $startDate, $endDate);
        
        $availabilityByDate = [];
        if (is_array($trainerSlots)) {
            foreach ($trainerSlots as $slot) {
                if (is_object($slot)) {
                    $date = $slot->date;
                    $time = substr($slot->start_time, 0, 5);
                    
                    if (!isset($availabilityByDate[$date])) {
                        $availabilityByDate[$date] = [];
                    }
                    
                    $availabilityByDate[$date][] = [
                        'id' => $slot->id,
                        'time' => $time,
                        'trainer_id' => $slot->trainer_id,
                        'trainer_name' => $slot->trainer_name
                    ];
                }
            }
        }
        
        $data['trainer_availability'] = $availabilityByDate;
        $this->view('meetings/new_meetings', $data);
    }
    
    public function getAvailableSlots()
    {
        if (ob_get_level()) ob_end_clean();
        ini_set('display_errors', 0);
        
        $date = $_GET['date'] ?? null;
        
        if (!$date) {
            $this->jsonResponse(['success' => false, 'message' => 'Date is required']);
            return;
        }
        
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD']);
            return;
        }
        
        $clientId = $_SESSION['USER']->UserID;
        error_log("GetAvailableSlots - Client ID: $clientId, Date: $date");
        
        try {
            $availabilityModel = new TrainerAvailability();
            $slots = $availabilityModel->getAvailableSlotsForClient($clientId, $date, $date);
            
            $formattedSlots = [];
            if (is_array($slots)) {
                foreach ($slots as $slot) {
                    if (is_object($slot)) {
                        $formattedSlots[] = [
                            'id' => $slot->id,
                            'time' => substr($slot->start_time, 0, 5),
                            'trainer_id' => $slot->trainer_id,
                            'trainer_name' => $slot->trainer_name
                        ];
                    }
                }
            }
            
            error_log("GetAvailableSlots - Found " . count($formattedSlots) . " slots for date: $date");
            $this->jsonResponse(['success' => true, 'slots' => $formattedSlots]);
        } catch (Exception $e) {
            error_log("Error in getAvailableSlots: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }
    
    public function request()
    {
        if (!isset($_SESSION['USER']) || $_SESSION['USER']->UserRole != 2) {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'));
        
        if (!isset($data->slot_id) || !isset($data->trainer_id) || !isset($data->title)) {
            $this->jsonResponse(['success' => false, 'message' => 'Missing required fields']);
            return;
        }
        
        $clientId = $_SESSION['USER']->UserID;
        
        $availabilityModel = new TrainerAvailability();
        $slot = $availabilityModel->first(['id' => $data->slot_id]);
        
        if (!$slot || !is_object($slot)) {
            $this->jsonResponse(['success' => false, 'message' => 'Selected time slot is no longer available']);
            return;
        }
        
        $availabilityModel->markAsBooked($data->slot_id);
        
        $requestMeeting = new RequestMeeting();
        $meetingData = [
            'UserId' => $clientId,
            'TrainerId' => $data->trainer_id,
            'Date' => $slot->date,
            'Time' => $slot->start_time,
            'Title' => $data->title,
            'Description' => $data->description ?? '',
            'With' => $data->with ?? 'Trainer'
        ];
        
        $meetingId = $requestMeeting->insertRequestMeeting($meetingData);
        
        if ($meetingId) {
            $this->jsonResponse(['success' => true, 'message' => 'Meeting request sent successfully']);
        } else {
            $availabilityModel->markAsAvailable($data->slot_id);
            $this->jsonResponse(['success' => false, 'message' => 'Failed to create meeting request']);
        }
    }
    
    public function getMcAvailability() 
    {
        // Return detailed error for debugging
        try {
            if (!isset($_SESSION['USER'])) {
                $this->jsonResponse(['success' => false, 'message' => 'Not logged in']);
                return;
            }
            
            if ($_SESSION['USER']->RoleID != 5) {
                $this->jsonResponse(['success' => false, 'message' => 'Unauthorized role: ' . $_SESSION['USER']->RoleID]);
                return;
            }
            
            // Get specialization parameter and trim it
            $specialization = isset($_GET['specialization']) ? trim($_GET['specialization']) : '';
            
            // Validate specialization more leniently
            $validSpecializations = ['exercise', 'nutrition', 'both'];
            $found = false;
            
            foreach ($validSpecializations as $valid) {
                if (strcasecmp($specialization, $valid) === 0) {
                    $specialization = $valid; // Normalize to correct case
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $this->jsonResponse([
                    'success' => false, 
                    'message' => 'Invalid specialization. Must be one of: exercise, nutrition, both',
                    'received' => $specialization
                ]);
                return;
            }
            
            $consultantModel = new MedicalConsultantModel();
            $availabilityModel = new McAvailabilityModel();
            
            // Get consultants by specialization
            $consultants = $consultantModel->getBySpecializationWithUserInfo($specialization);
            
            if (!$consultants) {
                $this->jsonResponse(['success' => false, 'message' => 'No consultants found with this specialization']);
                return;
            }
            
            // Get client's previous consultations to highlight repeat consultants
            $clientId = $_SESSION['USER']->UserID;
            $pastBookings = $availabilityModel->getClientPastBookings($clientId);
            
            $consultantCounts = [];
            if ($pastBookings) {
                foreach ($pastBookings as $booking) {
                    $consultantId = $booking->consultant_id;
                    
                    if (!isset($consultantCounts[$consultantId])) {
                        $consultantCounts[$consultantId] = 1;
                    } else {
                        $consultantCounts[$consultantId]++;
                    }
                }
            }
            
            // Add previous meeting count to consultant data
            foreach ($consultants as &$consultant) {
                $consultant->previous_meetings = $consultantCounts[$consultant->McID] ?? 0;
                $consultant->is_repeat = isset($consultantCounts[$consultant->McID]);
            }
            
            $this->jsonResponse(['success' => true, 'consultants' => $consultants]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false, 
                'message' => 'Server error: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    public function bookMcConsultation()
    {
        // Process booking request
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // --- Model Instantiation ---
            $availabilityModel = new McAvailabilityModel();
            $mcMeetingModel = new McMeeting(); // Instantiate the new model
            // --- End Model Instantiation ---

            // --- Retrieve data from POST ---
            $slotId = isset($_POST['slot_id']) ? intval($_POST['slot_id']) : 0;
            $consultantId = isset($_POST['consultant_id']) ? intval($_POST['consultant_id']) : 0;
            $specialization = isset($_POST['specialization']) ? trim($_POST['specialization']) : '';
            $notes = isset($_POST['description']) ? trim($_POST['description']) : ''; // Get notes from description field
            $clientId = $_SESSION['USER']->UserID;
            $clientName = $_SESSION['USER']->UserName ?? 'Client';
            // --- End Retrieve data ---

            // --- Fetch and Validate the Slot --- 
            $slot = $availabilityModel->first(['id' => $slotId]);
            
            // Combine date and start_time from slot into a single DateTime object
            $dateTimeString = $slot->date . ' ' . $slot->start_time;
            $dateTime = new DateTime($dateTimeString);
            $formattedDateTime = $dateTime->format('Y-m-d H:i:s');

            // --- Generate Google Meet Link ---
            // Get consultant information for the meeting title
            $consultantModel = new MedicalConsultantModel();
            $consultant = $consultantModel->first(['McID' => $consultantId]);
            $userModel = new User();
            $consultantUser = $userModel->first(['UserID' => $consultant->UserId]);
            $consultantName = $consultantUser->UserName ?? 'Consultant';
            
            // Generate the meeting link
            $meetLink = $this->generateMeetLink([
                'UserId' => $clientId,
                'UserName' => $clientName,
                'Date' => $slot->date,
                'Time' => $slot->start_time,
                'ConsultantName' => $consultantName,
                'Specialization' => $specialization
            ]);
            // --- End Generate Google Meet Link ---

            // If API fails, return error message and don't proceed
            if ($meetLink === null) {
                $this->jsonResponse([
                    "success" => false, 
                    "message" => "Google Calendar API failed to generate meeting link. Please try again later."
                ]);
                return;
            }

            // Create a meeting record using the McMeeting model
            $meetingData = [
                'UserID' => $clientId,
                'ConsultantID' => $consultantId,
                'Date' => $formattedDateTime, // Use combined date/time from slot
                'Status' => 'pending',        // Default status
                'Specialization' => $specialization,
                'Notes' => $notes,
                'link' => $meetLink          // Add the generated meeting link
            ];
            
            // --- Use McMeeting Model to Insert ---
            $meetingId = $mcMeetingModel->insert($meetingData);
            // --- End Use McMeeting Model ---

            // Update availability status using the fetched slot ID
            $availabilityModel->bookSlot($slot->id, [
                'client_id' => $clientId, 
                'meeting_id' => $meetingId,
                'client_name' => $clientName
            ]);

            redirect('meeting');
            exit;
            $this->jsonResponse([
                "success" => true, 
                "message" => "Consultation booked successfully", 
                "meeting_id" => $meetingId
            ]);
        }
        
        $this->jsonResponse(["success" => false, "message" => "Invalid request method"]);
    }
    
    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Generate a Google Meet link for a medical consultation
     * 
     * @param array|object $meetingInfo Meeting information
     * @return string|null Google Meet link or null if API fails
     */
    private function generateMeetLink($meetingInfo)
    {
        try {
            // Ensure helper files are loaded correctly
            require_once __DIR__ . '/../../vendor/autoload.php'; // Composer autoloader
            require_once __DIR__ . '/../helpers/GoogleApiHelper.php'; // Your API helper class

            // Ensure session is started if needed by the helper
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            // Get values with support for both array and object with flexible property names
            if (is_array($meetingInfo)) {
                $userName = $meetingInfo['UserName'] ?? $meetingInfo['userName'] ?? 'Client';
                $consultantName = $meetingInfo['ConsultantName'] ?? $meetingInfo['consultantName'] ?? 'Consultant';
                $specialization = $meetingInfo['Specialization'] ?? $meetingInfo['specialization'] ?? '';
                $date = $meetingInfo['Date'] ?? $meetingInfo['date'] ?? date('Y-m-d');
                $time = $meetingInfo['Time'] ?? $meetingInfo['time'] ?? date('H:i');
                $userId = $meetingInfo['UserId'] ?? $meetingInfo['UserID'] ?? $meetingInfo['userId'] ?? $meetingInfo['userID'] ?? 'user';
            } else {
                // For objects, check multiple possible property names
                $userName = $this->getPropertySafe($meetingInfo, ['UserName', 'userName'], 'Client');
                $consultantName = $this->getPropertySafe($meetingInfo, ['ConsultantName', 'consultantName'], 'Consultant');
                $specialization = $this->getPropertySafe($meetingInfo, ['Specialization', 'specialization'], '');
                $date = $this->getPropertySafe($meetingInfo, ['Date', 'date'], date('Y-m-d'));
                $time = $this->getPropertySafe($meetingInfo, ['Time', 'time'], date('H:i'));
                $userId = $this->getPropertySafe($meetingInfo, ['UserId', 'UserID', 'userId', 'userID', 'ID'], '31');
            }

            // Prepare event details for the Google Calendar API
            $eventTitle = "Flexwell Medical Consultation: {$consultantName} with {$userName}";
            $eventDescription = "Medical consultation ({$specialization}) scheduled for {$date} at {$time}";

            // Instantiate the Google API Helper
            $googleApiHelper = new GoogleApiHelper();
            
            // Check if there was an error initializing the API helper
            if ($googleApiHelper->getLastError()) {
                error_log("Google API initialization error: " . $googleApiHelper->getLastError());
                return null; // Return null if API initialization fails
            }

            // Call the method to create the event and get the Meet link
            $apiLink = $googleApiHelper->createMeetEvent(
                $eventTitle,
                $eventDescription,
                $date,
                $time,
                60 // Default duration of 60 minutes
            );

            // Check for API errors
            if ($googleApiHelper->getLastError()) {
                error_log("Google API error creating meeting: " . $googleApiHelper->getLastError());
                return null; // Return null if API call fails
            }

            // Validate the returned link
            if ($apiLink && is_string($apiLink) && preg_match('/https:\/\/meet\.google\.com\/[a-z]{3}-[a-z]{4}-[a-z]{3}/', $apiLink)) {
                return $apiLink; // Return the valid link from the API
            } else {
                // Log the issue and return null
                error_log("Invalid Google Meet link format received from API for user ID: " . $userId);
                return null;
            }

        } catch (Exception $e) {
            // Catch any exceptions thrown during the API call process
            error_log('Error generating Google Meet link: ' . $e->getMessage());
            error_log($e->getTraceAsString());
            return null;
        }
    }
    
    /**
     * Helper method to safely get a property from an object, trying multiple possible names
     * 
     * @param object $object The object to get property from
     * @param array $propertyNames Array of possible property names
     * @param mixed $default Default value if property not found
     * @return mixed The property value or default
     */
    private function getPropertySafe($object, $propertyNames, $default = null)
    {
        if (!is_object($object)) {
            return $default;
        }
        
        foreach ($propertyNames as $prop) {
            if (isset($object->$prop)) {
                return $object->$prop;
            }
        }
        
        return $default;
    }

    // Check if a booking is being made with sufficient notice
    private function isSameDayBooking($dateTimeString) {
        $bookingDate = new DateTime($dateTimeString);
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        
        $bookingDay = clone $bookingDate;
        $bookingDay->setTime(0, 0, 0);
        
        // Check if booking is for today
        return $today == $bookingDay;
    }
    
    // Helper function to check if a user is logged in
    private function isLoggedIn() {
        return isset($_SESSION['USER']);
    }

    /**
     * Get past medical meetings with prescription data for a client
     * 
     * @return void
     */
    public function getPastMedicalMeetings()
    {
        // Check if user is logged in
        if (!isset($_SESSION['USER'])) {
            redirect('login');
        }

        $userId = $_SESSION['USER']->UserID;
        $meetings = [];
        
        // Use McMeeting model
        $meetingsModel = new McMeeting();
        
        // Get all past medical meetings with correctly named fields to match the view
        $query = "SELECT m.ID as id, 
                         m.ConsultantID,
                         DATE_FORMAT(m.Date, '%Y-%m-%d') as date,
                         DATE_FORMAT(m.Date, '%H:%i:%s') as start_time,
                         m.Status as status, 
                         m.Notes as notes,
                         m.Specialization as specialization,
                         u.UserName as consultant_name
                  FROM medical_meetings m 
                  JOIN users u ON m.ConsultantID = u.UserID
                  WHERE m.UserID = :client_id AND m.Status = 'completed'
                  ORDER BY m.Date DESC";
        
        $meetings = $meetingsModel->query($query, ['client_id' => $userId]);
        
        // Log information for debugging
        error_log("Past meetings query returned " . (is_array($meetings) ? count($meetings) : 0) . " results for user ID: $userId");
        
        // Check for prescriptions for each meeting
        if ($meetings) {
            $prescriptionModel = new Prescription();
            foreach ($meetings as &$meeting) {
                // Set default value for has_prescription
                $meeting->has_prescription = '0';
                
                // Check if meeting has prescriptions
                $prescriptions = $prescriptionModel->getByMeetingId($meeting->id);
                error_log("Checking prescription for meeting ID: {$meeting->id}. Found: " . (is_array($prescriptions) && !empty($prescriptions) ? 'Yes' : 'No'));
                
                if (is_array($prescriptions) && !empty($prescriptions)) {
                    $meeting->has_prescription = '1';
                }
            }
        }
        
        $data['meetings'] = $meetings;
        $this->view('client/past-medical-consultations', $data);
    }

    /**
     * Displays past medical consultations for the logged-in client
     */
    public function pastMedicalConsultations()
    {
        $client = $this->checkSession();
        
        if ($client->role != 'client') {
            $this->redirect('login');
        }
        
        // Get past medical meetings for the client
        $meetingsModel = new MedicalMeeting();
        $meetings = $meetingsModel->where(['client_id' => $client->id, 'status' => 'completed']);
        
        // Get prescriptions for meetings if they exist
        if ($meetings) {
            $prescriptionModel = new Prescription();
            foreach ($meetings as &$meeting) {
                $prescriptions = $prescriptionModel->where(['meeting_id' => $meeting->id]);
                $meeting->prescriptions = $prescriptions ? $prescriptions : [];
                $meeting->has_prescription = !empty($meeting->prescriptions) ? '1' : '0';
            }
        }
        
        $data['meetings'] = $meetings;
        $data['title'] = "Past Medical Consultations";
        
        $this->view('client/past-medical-consultations', $data);
    }
}

