<?php

namespace App\Controllers;
use App\Models\AdminModel;
use App\Models\CommonModel;
use CodeIgniter\Files\File;
use CodeIgniter\Controller;


class Admin extends BaseController
{
    public function __construct()
    {
    // Load session service
    $this->session = \Config\Services::session();
    // Load the "general" helper
    helper('general');
    // Create an instance of the CommonModel
    $this->commonModel = new CommonModel();
    $this->loginid=session()->get('id');
    }

    public function login()
    {
        helper(['form']);
        $data['metatitle']="Admin Login";
        return view('admin/login',$data);
    } 
    
    public function adminLogin()
    {
        $session = session();
        $userModel = new AdminModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $password=md5($password);
        $arr=array();
         $data = $this->commonModel->fs('aurus_admin',array('email'=>$email));
        if($data){
            $pass = $data->password;
           
            if($pass==$password ){
                $ses_data = [
                    'id' => $data->id,
                    'email' => $data->email,
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                $arr['status']=1;
                $arr['msg']='Login Successful';
                // return redirect()->to(base_url('admin/dashboard'));
            
            }else{
                $arr['status']=0;
                $arr['msg']='Incorrect Password';
            }
        }else{
            $arr['status']=0;
            $arr['msg']='Email ID not registered';
        }
        echo json_encode($arr);
    }
    
    public function dashboard()
    {
        $data['metatitle']="Dashboard";
          $hostels = $this->commonModel->allFetch(
                'aurus_hostels',
                ['status' => 'Active']
            );

    $data['totelHostels'] = is_array($hostels) ? count($hostels) : 0; 
    return view('/admin/dashboard',$data);
    } 
    
    
   
    
    public function logout(){
         if( session()->has('isLoggedIn') ){
            session()->remove('isLoggedIn');
            return  redirect()->to(base_url('admin/'));
         }
    }
    
}
