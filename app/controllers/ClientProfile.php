<?php 

/**
 * clientProfile class
 */
class ClientProfile
{
	use Controller;

	public function __construct()
	{
		// Check if the user is logged in
		if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 5) {
            redirect('Logout');
            exit();
        }
	}

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;
        $data['edit_profile'] = isset($_GET['action']) && $_GET['action'] === 'edit_profile';
		$data['userID'] = $_SESSION['USER']->UserID;
		$user = new User();
		$userDetails = $user->getUser($data['userID']);
		$data['email'] = $userDetails[0]->Email;

		$client = new Client();
        $clientResult = $client->getClientByUserID($data['userID']);
		$data['clientID'] = $clientResult[0]->ClientID;

		$clientWeight = new ClientWeight();
		$weights = $clientWeight->getWeightByClientID($data['clientID']);
		$data['weights'] = $weights;
		$data['latestWeight'] = $clientWeight->getLatestWeightByClientID($data['clientID']);

		$clientHeight = new ClientHeight();
		$heights = $clientHeight->getHeightByClientID($data['clientID']);
		$data['heights'] = $heights;
		$data['latestHeight'] = $clientHeight->getLatestHeightByClientID($data['clientID']);

		$userResult = $user->getUser($data['userID']);
		$clientResult = $client->getClientByUserID($data['userID']);
		$data['clientInfo'] = $clientResult[0];
		$data['userInfo'] = $userResult[0];

		error_log("data: " . print_r($data,true));
		$this->view('client/client_profile',$data);
	}

	public function updateMeasurements($clientID){
		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;

		if( isset($_POST['weight']) && isset($_POST['height'])) {
			$clientWeight = new ClientWeight();
			$clientHeight = new ClientHeight();

			$weightData =[ 
				'ClientID'=> $clientID,
				'Weight'=>$_POST['weight'],
				'UpdatedDate'=>$_POST['date']
			];

			$heightData = [
				'ClientID'=> $clientID,
				'ClientHeight'=>$_POST['height'],
				'UpdatedDate'=>$_POST['date']
			];

			$clientWeight->create($weightData);
			$clientHeight->create($heightData);

			header('Location: ' . ROOT . '/ClientProfile');
			$_SESSION['success'] = "Measurements updated successfully.";
			exit;
		} else {
			// Handle error
			echo "Error updating measurements.";
			$_SESSION['error'] = "Error updating measurements.";
		}
	}

	public function EditProfile($clientID){
		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;
		$data['userID'] = $_SESSION['USER']->UserID;
		$data['email'] = $_SESSION['USER']->Email;

		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			$client = new Client();

			error_log("FILES IN REQUEST " . print_r($_FILES,true));

			if (isset($_FILES['profile-image-input']) && $_FILES['profile-image-input']['error'] === 0) {
				$profileImage = $client->uploadImage($_FILES['profile-image-input']);
				if ($profileImage) {
					// Update the image path in the database
					$client->update($clientID, ['Image' => $profileImage], 'ClientID');
					$_SESSION['success'] = "Profile image updated successfully.";
				} else {
					$_SESSION['error'] = "Failed to upload profile image.";
				}
			}

			$email = $_POST['email'];
			$dob = $_POST['birth_date'];
			$user = new User();
			error_log("POST :" . print_r($_POST,true));
			if(isset($_POST['email']) || isset($_POST['birth_date'])) {
				$user->updateUser($data['userID'], $email, $dob);
				$_SESSION['success'] = "Profile updated successfully.";
				header('Location: ' . ROOT . '/ClientProfile');
			} else {
				// Handle error
				echo "Error updating profile.";
				$_SESSION['error'] = "Error updating profile.";
			}
			if(!empty($_POST['current_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
				$currentPassword = $_POST['current_password'];
				$newPassword = $_POST['new_password'];
				$confirmPassword = $_POST['confirm_password'];

				$userdetails = $user->getUser($data['userID']);
				$password = $userdetails[0]->Password;

				if (password_verify($currentPassword, $password)) {
					// Update password
					$currentPassword = $_POST['current_password'];
					$newPassword = $_POST['new_password'];
					$confirmPassword = $_POST['confirm_password'];

					$user = new User();
        			$userDetails = $user->getUser($data['userID']);

					if ($userDetails && password_verify($currentPassword, $userDetails[0]->Password)) {
						if ($newPassword === $confirmPassword) {
							// Hash the new password
							$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
			
							// Update the password in the database
							$user->updatePassword($data['userID'], $hashedPassword);
			
							$_SESSION['success'] = "Password changed successfully.";
							header('Location: ' . ROOT . '/ClientProfile');
							exit;
						} else {
							$_SESSION['error'] = "New password and confirm password do not match.";
							header('Location: ' . ROOT . '/ClientProfile');
						}
					} else {
						$_SESSION['error'] = "Current password is incorrect.";
						header('Location: ' . ROOT . '/ClientProfile');

					}
				} else {
					// Handle error
					echo "Error updating password.";
					$_SESSION['error'] = "Error updating password.";
					header('Location: ' . ROOT . '/ClientProfile');

				}
			}
			//$existingData = $client->getClientByID($clientID);

			if(isset($_POST['activity_level']) || isset($_POST['fitness_goals']) || isset($_POST['target_weight']) || isset($_POST['gender'])){
				$clientData=[
					'Fname'=>$_POST['first_name'],
					'Lname'=>$_POST['last_name'],
					'CliContactNo'=>$_POST['phone'],
					'ActivityLevel'=>$_POST['activity_level'] ?? null,
					'CliFitnessGoal'=>$_POST['fitness_goals'] ?? null,
					'TargetWeight'=>is_numeric($_POST['target_weight']) ? $_POST['target_weight'] : null,
					'Gender' => $_POST['gender'] ?? null
				];

				$client = new Client();
				$client->update($clientID, $clientData,'ClientID');
			}

			// Redirect to the client profile page
			$_SESSION['success'] = "Profile updated successfully.";
			header('Location: ' . ROOT . '/ClientProfile');
			error_log("SESSION: " . print_r($_SESSION,true));
			error_log("POST :" . print_r($_POST,true));

		} else {
			// Handle GET request
			$client = new Client();
			$user = new User();
			$userResult = $user->getUser($data['userID']);
			$clientResult = $client->getClientByUserID($data['userID']);
			$data['clientInfo'] = $clientResult[0];
			$data['userInfo'] = $userResult[0];
			$data['clientID'] = $clientResult[0]->ClientID;
			$data['edit_profile'] = true;

			$clientWeight = new ClientWeight();
			$weights = $clientWeight->getWeightByClientID($data['clientID']);
			$data['weights'] = $weights;
			$data['latestWeight'] = $clientWeight->getLatestWeightByClientID($data['clientID']);

			$clientHeight = new ClientHeight();
			$heights = $clientHeight->getHeightByClientID($data['clientID']);
			$data['heights'] = $heights;
			$data['latestHeight'] = $clientHeight->getLatestHeightByClientID($data['clientID']);
			error_log("DATA :" . print_r($data,true));
			$this->view('client/client_profile',$data);
		}
	}

	public function deleteWeight($weightID){
		$clientWeight = new ClientWeight();
		$clientWeight->delete($weightID);
		$SESSION['success'] = "Weight deleted successfully.";
		header('Location: ' . ROOT . '/ClientProfile');
		exit;
	}
	public function deleteHeight($heightID){
		$clientHeight = new ClientHeight();
		$clientHeight->delete($heightID);
		$SESSION['success'] = "Height deleted successfully.";
		header('Location: ' . ROOT . '/ClientProfile');
		exit;
	}

}
