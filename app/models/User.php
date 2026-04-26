<?php 

/**
 * User class
 */
class User
{
	
	use Model;

	protected $table = 'Users';

	protected $allowedColumns = [

		'UserID',
		'UserName',
		'Password',
		'Email',
		'RoleID',
		'DOB'
	];

	public function validate($data)
	{
		$this->errors = [];

		if(empty($data['UserName']))
		{
			$this->errors['UserName'] = "Username is required";
		}

		if(empty($data['Email']))
		{
			$this->errors['Email'] = "Email is required";
		}else
		if(!filter_var($data['Email'],FILTER_VALIDATE_EMAIL))
		{
			$this->errors['Email'] = "Email is not valid";
		}
		
		if(empty($data['Password']))
		{
			$this->errors['Password'] = "Password is required";
		}

		if(empty($data['confirm_password']))
		{
			$this->errors['confirm_password'] = "Confirm Password is required";
		}
		elseif ($data['Password'] != $data['confirm_password']) 
		{
			$this->errors['confirm_password'] = "Passwords do not match";
		}

		if(empty($this->errors))
		{
			return true;
		}

		return false;
	}

	public function insertUser($data)
    {
        // Hash the password before saving
        if (isset($data['Password'])) {
            $data['Password'] = password_hash($data['Password'], PASSWORD_BCRYPT);
        }

        // Remove confirm_password before saving
        unset($data['confirm_password']);
		$data['RoleID'] = 5;

        // Call the insert method from the Model trait
        return $this->insert($data);
    }
	public function findById($userID)
	{
		$query = "SELECT * FROM {$this->table} WHERE UserID = :userID";
		$params = ['userID'=>$userID];
		return $this->query($query,$params);
	}

	public function getAllUsers()
	{
		$query = "SELECT * FROM {$this->table} WHERE RoleID != 1";
		return $this->query($query);
	}

	public function updateUser($userID, $email, $dob)
	{
		// Prepare the data for update
		$data = [
			'Email' => $email,
			'DOB' => $dob
		];

		// Call the update method from the Model trait
		return $this->update($userID, $data,'UserID');
	}

	public function getUser($userID){
		$query = "SELECT * FROM {$this->table} WHERE UserID = :userID";
		$params = ['userID'=>$userID];
		return $this->query($query,$params);
	}

	public function getUserswithRoleID($roleID){
		$query = "SELECT * FROM {$this->table} WHERE RoleID = :roleID";
		$params = ['roleID'=>$roleID];
		return $this->query($query,$params);
	}

	public function updatePassword($userID, $hashedPassword) {
		$query = "UPDATE Users SET Password = :password WHERE UserID = :userID";
		$params = [
			'password' => $hashedPassword,
			'userID' => $userID
		];
		return $this->query($query, $params);
	}
}