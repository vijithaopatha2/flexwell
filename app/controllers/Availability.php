<?php
class Availability
{
    use Controller;
    private $trainerAvailabilityModel;

    public function __construct()
    {
        $this->trainerAvailabilityModel = new TrainerAvailability();
    }

    private function getTrainerId()
    {
        return $_SESSION['USER']->UserID ?? 'User';
    }

    public function index()
    {
        $data['UserName'] = $_SESSION['USER']->UserName ?? 'User';
        $data['availabilities'] = $this->trainerAvailabilityModel
            ->getTrainerAvailabilities($this->getTrainerId());
        $this->view('trainer/availability', $data);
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

            $response = $this->trainerAvailabilityModel->addAvailability([
                'trainer_id' => $this->getTrainerId(),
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

            $success = $this->trainerAvailabilityModel->deleteAvailability(
                $_POST['id'],
                $this->getTrainerId()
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
        $result = ['success' => false];
        try {
            if (!$this->isGetRequest() || 
                empty($_GET['start_date']) || 
                empty($_GET['end_date'])) {
                return $this->outputJson($result + ['message' => 'Invalid request']);
            }

            $startDate = $this->normalizeDate($_GET['start_date']);
            $endDate = $this->normalizeDate($_GET['end_date']);

            if (!$startDate || !$endDate) {
                return $this->outputJson($result + ['message' => 'Invalid date format']);
            }

            $availabilities = $this->trainerAvailabilityModel
                ->getAvailabilityByDateRange(
                    $this->getTrainerId(),
                    $startDate,
                    $endDate
                );

            $result = [
                'success' => true,
                'data' => $availabilities ?: []
            ];

        } catch (Exception $e) {
            $result['message'] = 'Server error: ' . $e->getMessage();
        }

        $this->outputJson($result);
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