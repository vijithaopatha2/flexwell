<?php 

/**
 * resource class
 */
class Resource
{
	use Controller;

	public function index()
	{

        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
		$article = new Article();
        $data['articles'] = $article->getAll();
		error_log("data: " . print_r($data,true));
        $this->view('resource', $data);
	}

}