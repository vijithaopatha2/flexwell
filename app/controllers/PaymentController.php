<?php

class PaymentController {
    use Controller;

    public function __construct() {
        // Check if user is logged in
        if(empty($_SESSION['USER'])) {
            // Respond with JSON for AJAX requests
            if($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '' === 'XMLHttpRequest') {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Authentication required', 'redirect' => ROOT . '/login']);
                exit;
            }
            // Redirect to login for normal requests
            redirect('login');
        }
    }

    public function process() {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Invalid request method']);
            return;
        }

        // Generate order ID (you might want to use a more sophisticated method)
        $user = $_SESSION['USER'];
        $order_id = uniqid('ORDER_');
        $payment_id = uniqid('PAY_');

        error_log("Processing payment for user: {$user->UserID}");

         // Get client ID
        $client = new Client();
        $clientResult = $client->getClientByUserID($user->UserID);
        
        if (!$clientResult || !isset($clientResult[0]->ClientID)) {
            throw new Exception('Client profile not found');
        }
        
        $clientID = $clientResult[0]->ClientID;
        error_log("Found client ID: " . $clientID);

        // Create order record
        $order = new Order();
        $orderCreated = $order->create([
            'user_id' => (int)$user->UserID,
            'client_id' => (int)$clientID,
            'order_id' => $order_id,
            'package_id' => (int)$_POST['package_id'],
            'amount' => (float)$_POST['price'],
            'status' => 'pending',
            'payment_id' => $payment_id
        ]);

        $assignment = new Assignments();
        $trainers = $assignment->getLeastCountTrainer();
        $trainerID = $trainers[0]->TrainerID;
        error_log("Trainers : " . print_r($trainers,true));
        $assData = [
            'ClientID'=>(int)$clientID,
            'TrainerID'=>$trainerID
        ];
        $assignment->create($assData);

        // Get trainer's user ID from the trainer ID
        $trainer = new Trainer();
        $trainerUser = $trainer->getTrainerWithUser($trainerID);
        $trainerUserID = $trainerUser ? $trainerUser->UserID : 0;
        
        // Create notification for trainer about new client assignment
        $notificationData = [
            'UserID' => $trainerUserID,
            'Title' => 'New Client Assignment',
            'Body' => "New client {$user->UserName} has been assigned to you",
            'CreatedAt' => date('Y-m-d H:i:s'),
            'IsRead' => 0
        ];

        // Use the notification model directly
        $notification = new Notification();
        $notification->createNotification($notificationData);

        // $chat = new ChatModel();
        // $userid = $user->UserID;
        // $chat->newTrainerChat($trainerUserID, $userid);   


        error_log("Created Order:  " . $orderCreated);

        if (!$orderCreated) {
            error_log("[Payment Process] Failed to create order");
            echo json_encode(['error' => 'Failed to create order']);
            return;
        }
        
        // Get configuration from config file
        $merchant_id = PAYHERE_MERCHANT_ID;
        $merchant_secret = PAYHERE_SECRET;
        
        $name = $_POST["name"];
        $price = $_POST["price"];
        $currency = PAYHERE_CURRENCY;

        error_log(print_r($name,true));

        // Generate hash
        $hash = strtoupper(
            md5(
                $merchant_id .
                $order_id .
                number_format($price, 2, '.', '') .
                $currency .
                strtoupper(md5($merchant_secret))
            )
        );

        $response = [
            'order_id' => $order_id,
            'merchant_id' => $merchant_id,
            'name' => $name,
            'price' => $price,
            'currency' => $currency,
            'hash' => $hash,
            'client_id' => $clientID,
        ];

        error_log("Payment processing response: " . print_r($response, true));

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    public function notify() {
        error_log("PayHere Notify Called - Starting verification");
        
        // Verify payment notification
        $merchant_secret = PAYHERE_SECRET;
        error_log("PayHere Notification Data: " . print_r($_POST, true));
        
        // Check if required fields exist
        if (!isset($_POST['merchant_id'], $_POST['order_id'], $_POST['payment_id'], $_POST['status_code'], $_POST['md5sig'], $_POST['custom_1'])) {
            error_log("Missing required PayHere notification fields");
            return;
        }

        $merchant_id = $_POST['merchant_id'];
        $order_id = $_POST['order_id'];
        $payment_id = $_POST['payment_id'];
        $status_code = $_POST['status_code'];
        $package_id = $_POST['custom_1'];


        error_log("Payment ID: {$payment_id}, Status Code: {$status_code}");

        
        $local_md5sig = strtoupper(
            md5(
                $merchant_id . 
                $order_id . 
                $payment_id . 
                $status_code . 
                strtoupper(md5($merchant_secret))
            )
        );

        error_log("Local Hash: {$local_md5sig}");
        error_log("Received Hash: {$_POST['md5sig']}");

        if ($local_md5sig === $_POST['md5sig'] ) {
            error_log("[PayHere Notify] Hash verified successfully");
            if($status_code == 2) {
                try{
                error_log("Payment successful");
                $order = new Order();
                $orderDetails = $order->getByOrderId($order_id);
                
                if (!$orderDetails) {
                    throw new Exception("[PayHere Notify] Order not found: {$order_id}");
                }

                // Create subscription
                $subscriptions = new Subscriptions();
                $result = $subscriptions->create(
                    $package_id,
                    $orderDetails->client_id
                );

                if ($result) {
                    // Update order status
                    $order->updateStatus($order_id, 'completed', $payment_id);
                    error_log("[PayHere Notify] Subscription created successfully");
                } else {
                    throw new Exception("[PayHere Notify] Failed to create subscription");
                }
            }
            catch(Exception $e) {
                error_log("[PayHere Notify] Error: " . $e->getMessage());
            }
        }else {
            error_log("[PayHere Notify] Payment not successful. Status: {$status_code}");
        }
    }
    else {
        error_log("[PayHere Notify] Hash verification failed");
    }
    }   

    
}