<?php
class ClientPackage{
    use Controller;

    public function index()
    {
        // Load the admin announcements view
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $this->view('admin/package',$data);
    }
    public function getPackages() {
        $package = new ClientPackages();
        $packages = $package->getAll();
    
        header('Content-Type: application/json');
        echo json_encode($packages);
        exit;   
    }
    public function getPackagesByType($type){
        $package = new ClientPackages();
        $packages = $package->getPackagesByType($type);
    
        header('Content-Type: application/json');
        echo json_encode($packages);
        exit;   
    }
    public function getPackageById($id){
        $package = new ClientPackages();
        $data = $package->getById($id);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    public function create(){
        error_log("POST data: " . print_r($_POST,true));
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $package = new ClientPackages();
        $data = [
            'PackageName' => $_POST['PackageName'],
            'PackageType' => $_POST['PackageType'],
            'Price' => floatval($_POST['Price']), // Use floatval here
            'Duration'=> intval($_POST['Duration']),
            'DurationUnit' =>$_POST['DurationUnit'],
            'Description'=>$_POST['Description'],
            'Status' =>ucfirst($_POST['Status']),
            'CreatedOn'=> date('Y-m-d H:i:s'),
            'CreatedBy' =>$_SESSION['USER']->UserID,
            'ModifiedOn' => date('Y-m-d H:i:s'),
            'ModifiedBy'=>$_SESSION['USER']->UserID,
            ];
            $package->create($data);
            $_SESSION['flash'] = 'Package Created Successfully';
            redirect('ClientPackage');
        } else {
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            $this->view('admin/package', $data);
        }
   
    }
    public function edit($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $package = new ClientPackages();
            $data = [
                'PackageName' => $_POST['PackageName'],
                'PackageType' => $_POST['PackageType'],
                'Price' => floatval($_POST['Price']), // Use floatval here
                'Duration'=> intval($_POST['Duration']),
                'DurationUnit' =>$_POST['DurationUnit'],
                'Description'=>$_POST['Description'],
                'Status' =>ucfirst($_POST['Status']),
                'ModifiedOn' => date('Y-m-d H:i:s'),
                'ModifiedBy'=>$_SESSION['USER']->UserID,
            ];
            $package->edit($data,$id);
            $_SESSION['flash'] = 'Package Updated Successfully';
            redirect('ClientPackage');
        }else{
            $package = new ClientPackages();
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            $data['package'] = $package->getById($id);
            $this->view('admin/package/edit', $data);
        }
    }

}