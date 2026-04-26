<?php

/**
 * Home class
 */
class Home			
{
    use Controller;


    public function index()
    {
        $data = [];
        $data['username'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $data['is_logged_in'] = $this->isLoggedIn();
        $article = new Article();
        $data['articles'] = $article->getFirstFourArticles();
        $this->view('home', $data);
    }

    // Helper function to check login status
    private function isLoggedIn()
    {
        return isset($_SESSION['USER']) && !empty($_SESSION['USER']);
    }
    

    
}