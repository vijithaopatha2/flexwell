<?php 

/**
 * workoutanddietplans class
 */
class ClientPlansController
{
	use Controller;

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;

		$this->view('workoutdietplans',$data);
	}


	public function getWorkoutPricing()
    {
		$packages = new ClientPackages;

		$workoutPackages = $packages->getPackagesByType("Workout");
		error_log("Workout   1".print_r($workoutPackages,true));

		$data['workoutPackages'] = [];
		if (!empty($workoutPackages)) {
			foreach ($workoutPackages as $package) {

				$description = $package->Description;
            if (strlen($description) > 200) { // Limit to 100 characters
                $description = substr($description, 0,200) . '...';
            }

				$data['workoutPackages'][] = [
					'id' => $package->PackageID,
					'name' => $package->PackageName,
					'description' => $description,
					'price' => $package->Price,
					'duration' => $package->Duration,
					'durationUnit' => $package->DurationUnit,
					'features' => [
						'24/7 online consultation available',
						$package->Duration . ' ' . $package->DurationUnit . ' program',
						'Customized workout plan'
					]
				];
			}
		}

		error_log("workout Package details" . print_r($data['workoutPackages'],true));
        // Return the workout pricing partial view
        $this->view('workout-pricing', $data);
    }

    // Add method to handle AJAX requests for diet pricing
    public function getDietPricing()
    {
		$packages = new ClientPackages;
		$dietPackages = $packages->getPackagesByType("Diet");
		error_log(print_r($dietPackages,true));

		$data['dietPackages'] = [];
		if(!empty($dietPackages)){
			foreach ($dietPackages as $package) {
				$data['dietPackages'][] = [
					'id' => $package->PackageID,
					'name' => $package->PackageName,
					'description' => $package->Description,
					'price' => $package->Price,
					'duration' => $package->Duration,
					'durationUnit' => $package->DurationUnit,
					'features' => [
						'24/7 online consultation available',
						$package->Duration . ' ' . $package->DurationUnit . ' program',
						'Customized diet plan'
					]
				];
			}
		}
		error_log("Diet Package details" . print_r($data['dietPackages'],true));

        // Return the diet pricing partial view
        $this->view('diet-pricing', $data);
    }

	public function paymentSuccess(){
		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;

		$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
		$package_id = isset($_GET['package_id']) ? $_GET['package_id'] : null;
		$client_id = isset($_GET['client_id']) ? $_GET['client_id'] : null;

		error_log("Payment Success - Order ID: " . $order_id);
		error_log("Payment Success - Package ID: " . $package_id);
		error_log("Payment Success - Client ID: " . $client_id);

		if ($order_id && $package_id && $client_id) {
			try {
				$subscriptions = new ClientSubscriptions();
				$result = $subscriptions->create($client_id, $package_id, $order_id);
				
				if ($result) {
					error_log("Subscription created successfully");
				} else {
					error_log("Failed to create subscription");
				}
			} catch (Exception $e) {
				error_log("Error creating subscription: " . $e->getMessage());
			}
		} else {
			error_log("Missing required parameters for subscription creation");
		}
	

		// Store these IDs in your data array if needed
		$data['order_id'] = $order_id;
		$data['package_id'] = $package_id;
		$data['client_id'] = $client_id;


		$this->view('paysuccess',$data);
	}

	public function paymentCancelled(){
		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;

		$this->view('payerror',$data);
	}
}