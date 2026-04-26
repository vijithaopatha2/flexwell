<?php
class McAvailability
{
    use Controller;
    private $mcAvailabilityModel;

    public function __construct()
    {
        $this->mcAvailabilityModel = new McAvailabilityModel();
    }

    private function getConsultantId()
    {
        $medicalConsultantModel = new MedicalConsultantModel();
        $medicalConsultant = $medicalConsultantModel->getMedicalConsultantByUserId($_SESSION['USER']->UserID);
        return 1;
    }

    public function index()
    {
        $data['UserName'] = $_SESSION['USER']->UserName ?? 'User';
        $data['availabilities'] = $this->mcAvailabilityModel
            ->getConsultantAvailabilities($this->getConsultantId());
        $this->view('mc/availability', $data);
    }

    public function add()
    {
        $result = ['success' => false];
        try {
            if (!$this->isPostRequest()) {
                return $this->outputJson($result + ['message' => 'Invalid request method']);
            }

            $required = ['date', 'start_time', 'end_time'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    return $this->outputJson($result + ['message' => 'Missing required fields']);
                }
            }

            $date = $this->normalizeDate($_POST['date']);
            $start = $this->validateTimeFormat($_POST['start_time']);
            $end = $this->validateTimeFormat($_POST['end_time']);

            if (!$date || !$start || !$end) {
                return $this->outputJson($result + ['message' => 'Invalid date/time format']);
            }

            if ($start >= $end) {
                return $this->outputJson($result + ['message' => 'Start must be before end time']);
            }

            $response = $this->mcAvailabilityModel->addAvailability([
                'consultant_id' => $this->getConsultantId(),
                'date' => $date,
                'start_time' => $start,
                'end_time' => $end
            ]);

            $result = match ($response['error'] ?? null) {
                'TIME_OVERLAP' => ['success' => false, 'message' => 'Time slot overlaps'],
                default => ['success' => true, 'id' => $response['id']]
            };

        } catch (Exception $e) {
            $result['message'] = 'Server error: ' . $e->getMessage();
        }

        $this->outputJson($result);
    }

    public function delete()
    {
        $result = ['success' => false];
        try {
            if (!$this->isPostRequest() || empty($_POST['id'])) {
                return $this->outputJson($result + ['message' => 'Invalid request']);
            }

            $success = $this->mcAvailabilityModel->deleteAvailability(
                $_POST['id']
            );

            $result['success'] = $success;
            $result['message'] = $success ? 'Deleted successfully' : 'Delete failed';

        } catch (Exception $e) {
            $result['message'] = 'Server error: ' . $e->getMessage();
        }

        $this->outputJson($result);
    }

    public function getForRange()
    {
        try {
            $startDate = $_GET['start_date'] ?? null;
            $endDate = $_GET['end_date'] ?? null;

            if (!$startDate || !$endDate) {
                return $this->outputJson(['success' => false, 'message' => 'Missing date parameters']);
            }

            // Normalize and validate dates
            try {
                $startDate = $this->normalizeDate($startDate);
                $endDate = $this->normalizeDate($endDate); 
            } catch (Exception $e) {
                return $this->outputJson(['success' => false, 'message' => 'Invalid date format']);
            }

            // Get availabilities for date range
            $availabilities = $this->mcAvailabilityModel->getAvailabilityByDateRange(
                $this->getConsultantId(),
                $startDate,
                $endDate
            );

            return $this->outputJson([
                'success' => true,
                'data' => $availabilities ?: []
            ]);

        } catch (Exception $e) {
            return $this->outputJson([
                'success' => false, 
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    private function normalizeDate($date)
    {
        return (new DateTime($date))->format('Y-m-d');
    }

    private function validateTimeFormat($time)
    {
        return preg_match('/^([0-1]\d|2[0-3]):([0-5]\d)$/', $time) ? $time : false;
    }

    private function isPostRequest()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    private function isGetRequest()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    private function outputJson($data)
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}