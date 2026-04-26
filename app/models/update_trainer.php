<?php

class Update_trainer
{
    use Model;

    protected $table = "users"; // Assuming the trainer data is stored in the 'users' table

    protected $allowedColumns = [
        'UserName',
        'Email',
        'Password',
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
}
