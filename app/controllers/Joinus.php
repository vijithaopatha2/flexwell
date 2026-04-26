<?php 

/**
 * Joinus class
 */
class Joinus
{
	use Controller;

	private $joinusModel;

	public function __construct()
	{
		$this->joinusModel = new JoinusModel();
	}

	public function index()
	{
		// Check for messages
		$data = [
			'error' => isset($_SESSION['error']) ? $_SESSION['error'] : '',
			'success' => isset($_SESSION['success']) ? $_SESSION['success'] : '',
			'username' => empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName
		];
		
		// Clear session messages
		unset($_SESSION['error']);
		unset($_SESSION['success']);
		
		$this->view('joinus', $data);
	}

	public function insertJoinus()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			redirect('joinus');
			return;
		}

		// Get form data
		$data = [
			'Email' => $_POST['email'],
			'FirstName' => $_POST['firstname'],
			'LastName' => $_POST['lastname'],
			'Profession' => $_POST['profession'],
			'Document' => ''
		];

		// Check if document was uploaded
		if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
			$_SESSION['error'] = "Document upload error: " . $this->getUploadErrorMessage($_FILES['document']['error'] ?? UPLOAD_ERR_NO_FILE);
			redirect('joinus');
			return;
		}

		// Upload to Google Drive
		$link = $this->uploadDocument($_FILES['document']);
		if (empty($link)) {
			// Error message already set in uploadDocument method
			redirect('joinus');
			return;
		}

		// Add document link to data
		$data['Document'] = $link;
		
		// Save to database
		$this->joinusModel->addJoinus($data);
		
		redirect('home');
	}

	/**
	 * Upload document to Google Drive
	 * 
	 * @param array $file File data from $_FILES
	 * @return string Document link or empty string on failure
	 */
	private function uploadDocument($file)
	{
		try {
			// Check if file is valid
			if (!is_uploaded_file($file['tmp_name']) || $file['size'] <= 0) {
				$_SESSION['error'] = "The uploaded file is invalid or empty.";
				return '';
			}

			// Load Google API client
			if (!file_exists('../vendor/autoload.php')) {
				$_SESSION['error'] = "Google API client not found. Please contact the administrator.";
				return '';
			}
			require_once '../vendor/autoload.php';

			// Create Google client
			$client = new Google_Client();
			$client->setApplicationName('Flexwell');
			$client->setScopes(Google_Service_Drive::DRIVE);
			
			// Set credentials
			$credentialsPath = $this->getCredentialsPath();
			if (!file_exists($credentialsPath)) {
				$_SESSION['error'] = "Google API credentials not found.";
				return '';
			}
			$client->setAuthConfig($credentialsPath);
			$client->setAccessType('offline');
			
			// Load token
			$tokenPath = $this->getTokenPath();
			if (file_exists($tokenPath)) {
				$accessToken = json_decode(file_get_contents($tokenPath), true);
				$client->setAccessToken($accessToken);
				
				// Refresh token if expired
				if ($client->isAccessTokenExpired() && $client->getRefreshToken()) {
					$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
					file_put_contents($tokenPath, json_encode($client->getAccessToken()));
				} elseif ($client->isAccessTokenExpired()) {
					$_SESSION['error'] = "Google API token has expired. Please run the authentication process again.";
					return '';
				}
			} else {
				$_SESSION['error'] = "Google API authentication required. Please run 'php generate_token.php' from the command line.";
				return '';
			}
			
			// Create Drive service
			$service = new Google_Service_Drive($client);
			
			// Upload file
			$fileMetadata = new Google_Service_Drive_DriveFile([
				'name' => $file['name'],
				'mimeType' => $file['type']
			]);
			
			$content = file_get_contents($file['tmp_name']);
			$uploadedFile = $service->files->create($fileMetadata, [
				'data' => $content,
				'mimeType' => $file['type'],
				'uploadType' => 'multipart',
				'fields' => 'id'
			]);
			
			// Make file publicly accessible
			$permission = new Google_Service_Drive_Permission([
				'type' => 'anyone',
				'role' => 'reader'
			]);
			$service->permissions->create($uploadedFile->getId(), $permission);
			
			// Return file link
			return "https://drive.google.com/file/d/" . $uploadedFile->getId() . "/view";
			
		} catch (Exception $e) {
			$_SESSION['error'] = "Error uploading to Google Drive: " . $e->getMessage();
			error_log("Google Drive upload error: " . $e->getMessage());
			return '';
		}
	}

	/**
	 * Get the path to the credentials file
	 * 
	 * @return string Path to credentials.json
	 */
	private function getCredentialsPath()
	{
		// Check multiple possible locations
		$possiblePaths = [
			'../credentials.json',
			'credentials.json',
			'../app/config/google/credentials.json',
			'app/config/google/credentials.json',
			'../app/controllers/credentials.json',
			'app/controllers/credentials.json'
		];
		
		foreach ($possiblePaths as $path) {
			if (file_exists($path)) {
				return $path;
			}
		}
		
		return '../credentials.json'; // Default path
	}
	
	/**
	 * Get the path to the token file
	 * 
	 * @return string Path to token.json
	 */
	private function getTokenPath()
	{
		// Check multiple possible locations
		$possiblePaths = [
			'../token.json',
			'token.json',
			'../app/data/token.json',
			'app/data/token.json'
		];
		
		foreach ($possiblePaths as $path) {
			if (file_exists($path)) {
				return $path;
			}
		}
		
		return '../token.json'; // Default path
	}
	
	/**
	 * Check Google Drive authentication status
	 */
	public function checkAuth()
	{
		// Only allow admins to access this page
		if (empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 1) {
			redirect('home');
			return;
		}
		
		$data = [
			'tokenPath' => $this->getTokenPath(),
			'credentialsPath' => $this->getCredentialsPath(),
			'tokenExists' => file_exists($this->getTokenPath()),
			'credentialsExist' => file_exists($this->getCredentialsPath()),
			'tokenValid' => false
		];
		
		// Check if token is valid
		if ($data['tokenExists']) {
			require_once '../vendor/autoload.php';
			$client = new Google_Client();
			$client->setApplicationName('Flexwell');
			$client->setScopes(Google_Service_Drive::DRIVE);
			
			if ($data['credentialsExist']) {
				$client->setAuthConfig($data['credentialsPath']);
				$accessToken = json_decode(file_get_contents($data['tokenPath']), true);
				$client->setAccessToken($accessToken);
				
				$data['tokenValid'] = !$client->isAccessTokenExpired();
			}
		}
		
		$this->view('admin/google_auth', $data);
	}

	/**
	 * Get upload error message
	 * 
	 * @param int $code PHP upload error code
	 * @return string Human-readable error message
	 */
	private function getUploadErrorMessage($code)
	{
		switch ($code) {
			case UPLOAD_ERR_INI_SIZE:
				return "The uploaded file exceeds the upload_max_filesize directive in php.ini";
			case UPLOAD_ERR_FORM_SIZE:
				return "The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form";
			case UPLOAD_ERR_PARTIAL:
				return "The uploaded file was only partially uploaded";
			case UPLOAD_ERR_NO_FILE:
				return "No file was uploaded";
			case UPLOAD_ERR_NO_TMP_DIR:
				return "Missing a temporary folder";
			case UPLOAD_ERR_CANT_WRITE:
				return "Failed to write file to disk";
			case UPLOAD_ERR_EXTENSION:
				return "File upload stopped by extension";
			default:
				return "Unknown upload error";
		}
	}
}