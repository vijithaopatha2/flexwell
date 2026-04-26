<?php

trait Controller
{

	public function view($name, $data = [])
	{
		if(!empty($data))
			extract($data);
		
		$filename = "../app/views/{$name}.view.php";
		if(file_exists($filename))
		{
			require $filename;
		}else{

			$filename = "../app/views/404.view.php";
			require $filename;
		}
	}

	protected function checkUserRole($requiredRole)
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if(empty($_SESSION['USER'])) {
            redirect('Login');
            exit();
        }

        // Check if user has the required role
        if($_SESSION['USER']->RoleID != $requiredRole) {
            redirect('Login');
            exit();
        }
    }
}
