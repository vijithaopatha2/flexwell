<?php 

/**
 * home class
 */
class CategoryController	 		
{
	use Controller;

	public function __construct()
    {
        $this->checkUserRole(3); // Only allow users with RoleID 1 (Admin)
    }


	public function index()
	{

        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

		$this->view('trainer/categories',$data);
	}

    public function getCategories() {
        $category = new Category();
        $categories = $category->getAllCategories(); // Fetch from database
        header('Content-Type: application/json');
        echo json_encode($categories);
        exit;
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $category = new Category();
            
            $data = [
                'CategoryName' => $_POST['name'],
                'Description' => $_POST['description'],
            ];

            if (($category->isCateogryExist($data['CategoryName']))[0]->count > 0) {
                // Set a session variable to indicate success
                error_log("exist category " . print_r($category->isCateogryExist($data['CategoryName']), true)); // Debugging log
                $_SESSION['error'] = "Category already exists.";
            } else if($category->insertCategory($data)){
                // Optionally handle the case where the category already exists
                $_SESSION['success'] = "Category added successfully!";
            }else{
                // Optionally handle the error case
                $_SESSION['error'] = "Failed to add category.";
            }
            redirect('CategoryController');
        }
    }

    public function update($id){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $category = new Category();
            //echo "<script>console.log(" . json_encode($category) . ");</script>";
            $category->updateCategory($id, $_POST, 'CategoryID');
            $_SESSION['success'] = "Category updated successfully!";
            redirect('CategoryController');
        }
    }

}
