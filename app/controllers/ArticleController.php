<?php

class ArticleController
{
    use Controller;

    public function index()
    {
        
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        // Ensure data is not empty before passing to view
        if (empty($data['articles'])) { 
            $data['errorMessage'] = 'No articles found.';
        }
        $trainer = new Trainer();
        $trainerID = $trainer->getTrainerIdByUserID($_SESSION['USER']->UserID);
        $article = new Article();
        $data['articles'] =$article->findByTrainerId($trainerID);
        error_log("data: " . print_r($data,true));
        $this->view('trainer/myarticles', $data);
    }
    public function FirstFourArticles()
    {
        // Ensure data is not empty before passing to view
        if (empty($data['articles'])) { 
            $data['errorMessage'] = 'No articles found.';
        }
        $article = new Article();
        $data['articles'] = $article->getFirstFourArticles();
        error_log("data: " . print_r($data,true));
        $this->view('/resource', $data);
    }

    public function FullArticle($id)
    {
        
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        // Ensure data is not empty before passing to view
        if (empty($data['articles'])) { 
            $data['errorMessage'] = 'No articles found.';
        }
        $article = new Article();
        $data['article'] = $article->findById($id);

        $this->view('/fullarticle', $data);
    }

    public function create()
    {
        $trainer = new Trainer();
        $trainerID = $trainer->getTrainerIdByUserID($_SESSION['USER']->UserID);
        // error_log("TrainerID: " . print_r($trainerID,true));
        // error_log("POST data: " . print_r($_POST,true));
        // error_log("FILES data: " . print_r($_FILES,true));

        $article = new Article();
        if(isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0){
            // error_log("Files in request: " . print_r($_FILES, true));
            $articleImage = $article->uploadImage($_FILES['cover_image']);
            // error_log(message: "Upload result: " . $articleImage);
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $article = new Article();
            $data =[
               'title' => $_POST['title'],
               'summary' => $_POST['summary'],
               'content' => $_POST['content'],
               'cover_image' =>$articleImage,
               'category' => ucfirst($_POST['category']),
               'status' => ($_POST['action'] === 'draft') ? 'draft' : 'published',
               'trainer_id' => $trainerID,
               'created_at' => date('Y-m-d H:i:s'),
               'updated_at' => date('Y-m-d H:i:s'),
               
            ];
            error_log("POST : " . print_r($_POST,true));
            $article->insert($data);
            redirect('ArticleController');
        } else {
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            $this->view('trainer/create_article', $data);
        }
    }

    public function edit($id)
{
    $trainer = new Trainer();
    $trainerID = $trainer->getTrainerIdByUserID($_SESSION['USER']->UserID);

    $article = new Article();
    $data['articles'] =$article->findByTrainerId($trainerID);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get existing article to retain old image if not updated
        $existingArticle = $article->findById($id);
        $articleImage = $existingArticle[0]->cover_image;

        // Check if a new image is uploaded
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0) {
            $articleImage = $article->uploadImage($_FILES['cover_image']);
        }

        // Prepare updated data
        $data = [
            'title' => $_POST['title'],
            'summary' => $_POST['summary'],
            'content' => $_POST['content'],
            'cover_image' => $articleImage,
            'category' => ucfirst($_POST['category']),
            'status' => ($_POST['action'] === 'draft') ? 'draft' : 'published',
            'trainer_id' => $trainerID,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Update article
        $article->updateArticle($id, $data);

        // Redirect after update
        redirect('ArticleController');
    } else {
        // Load form with existing article data
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['article'] = $article->findById($id);
        $this->view('trainer/edit_article', $data);
    }
}



    public function delete($id)
    {
        $article = new Article();
        $article->delete($id);
        redirect('ArticleController');
    }

}