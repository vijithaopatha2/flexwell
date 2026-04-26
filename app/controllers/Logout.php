<?php 

/**
 * logout class
 */
class Logout
{
	use Controller;

	public function index()
	{

		if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        
        // Clear any existing session cookies
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time()-3600, '/');
        }

        redirect('Home');
	}

}