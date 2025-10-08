<?php

class Authorize extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
    }
    public function index() 
    {
        $data=array();
        if($this->input->post('login'))
        {
            $email= $this->input->post('email');
            $recordset= $this->md->my_select('tbl_admin_login','*',array('email'=>$email));
            $count=count($recordset);
           
            if($count==1)
            {
                $ps=$recordset[0]->password;
                if($this->input->post('pass')==$ps)
                {
                     if($this->input->post('sup'))
                    {
                    $expire = 60*2;
                    set_cookie('admin_email', $this->input->post('email'),$expire);
                    set_cookie('admin_password', $this->input->post('pass'), $expire);    
                    }
                    else
                    {
                        if($this->input->cookie('admin_email'))
                    {
                        set_cookie('admin_email',' ',-10);
                        set_cookie('admin_password',' ',-10);
                    }
                }
                    $id=$recordset[0]->admin_login_id;
                    $this->session->set_userdata('admin',$id);
                    $this->session->set_userdata('admin_lastlogin',date('Y-m-d h:i:s'));
                 
                    redirect('Admin-Home');
                }
                else
                {
                $data['err']="invalid email or password";
                }
            }
            else
             {
            $data['err']="invalid email or password";
            }
           
        }
        
        $this->load->view('admin/index',$data);
    }
     public function logout()
    {
     $data['lastlogin']= $this->session->userdata(admin_lastlogin);
     $wh['admin_login_id']= $this->session->userdata('admin');
     $this->md->my_update('tbl_admin_login',$data,$wh);
     $this->session->unset_userdata('admin');
     $this->session->unset_userdata('admin_lastlogin');
     redirect('Admin-Authentication');
    }
    
    public function dashboard() 
    {
        $this->security();
        $data=array();
        
        $data['contact']= count($this->md->my_select("tbl_contact_us ","*"));
        $data['feedback']= count($this->md->my_select("tbl_feedback ","*"));
        $data['state']= count($this->md->my_select("tbl_location ","*",array('label'=>'state'))); 
        $data['city']= count($this->md->my_select("tbl_location ","*",array('label'=>'city'))); 
        $data['area']= count($this->md->my_select("tbl_location ","*",array('label'=>'area'))); 
        $data['email']= count($this->md->my_select("tbl_subscriber ","*")); 
        $data['active_user']= count($this->md->my_select("tbl_registration ","*",array('status'=>'1'))); 
        $data['deactive_user']= count($this->md->my_select("tbl_registration ","*",array('status'=>'0'))); 
        $data['active_dealer']= count($this->md->my_select("tbl_seller ","*",array('status'=>'1'))); 
        $data['deactive_dealer']= count($this->md->my_select("tbl_seller","*",array('status'=>'0'))); 
        
   
        
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        
        $this->load->view('admin/dashboard',$data);
    }
    
    public function changepassword() 
    {
        $this->security();
        $data=array();
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data']= $this->md->my_select('tbl_admin_login','*',$wh);
        $cur_pass= $data['data'][0]->password;
        
       
        if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('cur_pass', ' ', 'required', array('required' => 'Please enter Current Password'));
               $this->form_validation->set_rules('new_pass', ' ', 'required|min_length[8]|max_length[16]', array('required' => 'Please enter New Password', 'min_length' => 'password must be 8 to 16 characters', 'max_length' => 'password must be 8 to 16 characters'));
               $this->form_validation->set_rules('conf_pass', ' ', 'required|matches[new_pass]', array('required' => 'Please enter Confirm Password', 'matches' => 'Confirm Password does not match'));
               if($this->form_validation->run()==TRUE)
               {
                   $cur_pass1= $this->input->post('cur_pass');
                   if($cur_pass1 != $cur_pass)
                   {
                       $data['pass_err']="Current Password does not match!";
                   }
                   else
                   {
                    $in['password'] = $this->encryption->encrypt($this->input->post('new_pass'));
                    $rs= $this->md->my_update('tbl_admin_login',$in,$wh);
                    if($rs==1)
                      {
                          $data['success']='Successfully Updated';
                      }
                    }
               }else
               {
                   $data['err']='Password not update';
               }
        }
        
        $this->load->view('admin/changepass',$data);
    }
    public function forgotpassword() 
    {
        $this->load->view('admin/forgotpass');
    }
    public function banner() 
    {
        $this->security();
        $data=array();
        if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('title', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]|is_unique[tbl_banner.title]', array('required' => 'Please Enter Title','regex_match','Enter Valid Title'));
//              $this->form_validation->set_rules('photo', ' ', 'required', array('required' => 'Please Select Photo'));
              
             
            if ($this->form_validation->run() == TRUE)
            {
                 $in['title'] = $this->input->post('title');
                $output= $this->md->my_query("SELECT MAX(`banner_id`) as mx FROM `tbl_banner`");
                $output=$output[0]->mx;
                  if($output=="")
                  {
                      $name="banner_0";
                  }
                  else
                  {
                      $name="banner_".$output;
                  }
                  
                  $config['file_name']=$name;
                  $config['upload_path']='./admin-assets/data/banner/';
                  $config['allowed_types']='jpg|png';
                  $config['max_size']= 1024 * 4;
                  $config['overwrite']= TRUE;

                  $this->load->library('upload',$config);

            //upload
            if($this->upload->do_upload('photo'))
            {
               
                $in['path']="admin-assets/data/banner/".$this->upload->data('file_name');
             
                $rs= $this->md->my_insert('tbl_banner',$in);
            
                if($rs==1)
                {
                    $data['success']='Successfully Added Banner';

                } else
                {
                    $data['error']= $this->upload->display_error();
                }
            }
            
            }else
            {
                $data['err']='Something went Wrong';
            }
            
        }
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
       $data['banner']= $this->md->my_select('tbl_banner','*');
        $this->load->view('admin/banner',$data);
    }
    
    public function contact() 
    {
        $this->security();
        $data['rs']= $this->md->my_select('tbl_contact_us','*');
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/contact',$data);
    }
    public function feedback() 
    {
        $data['rs']= $this->md->my_select('tbl_feedback','*');
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/feedback',$data);
    }
    public function manage_email() 
    {
        $this->security();
         $data=array();
         if($this->input->post('send')){
            $this->form_validation->set_rules('subject','','required',array('required'  => "Please Enter Subject "));
            $this->form_validation->set_rules('msg','','required',array('required'  => "Please Enter Message"));
            if($this->form_validation->run() == TRUE)
            {
                $cnt = count($this->input->post('receiver[]'));
                if($cnt > 0){
                    $subject = $this->input->post('subject');
                    $msg = $this->input->post('msg');
                    $receiver = $this->input->post('receiver[]');
                    foreach($receiver as $to){
                        $c = $this->md->mailer($to,$subject,$msg);
                        if($c == 1){
                            $data['success'] = "Mail Sent Successfully";
                        }
                        else{
                            $data['err'] = "Something is Wrong,Try Again!";
                        }
                    }
                }
                else{
                        $data['err'] = "Please Select At Least One Email Id!";
                }
            }else
            {
                        $data['err'] = "Please Select At Least One Email Id!";
            }
        }
        
         $data['email']= $this->md->my_select('tbl_subscriber','*');
         $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-email',$data);
    }
    public function manage_active_package() 
    {
        $this->security();
        $data=array();
        $data['package']= $this->md->my_select('tbl_package','*',array('status'=>'1'));
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-active-package',$data);
    }
    public function manage_package() 
    {
        $this->security();
        $data=array();
       $data['pack']= $this->md->my_select('tbl_package','*');
        if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('package_name', ' ', 'required|regex_match[/^[a-zA-Z]+$/]', array('required' => 'Please Enter Package Name','regex_match'=>'Enter only Alphabets'));
              $this->form_validation->set_rules('duration', ' ', 'required', array('required' => 'Please enter Duration'));
              $this->form_validation->set_rules('amt', ' ', 'required', array('required' => 'Please enter Amount'));
              $this->form_validation->set_rules('description', ' ', 'required', array('required' => 'Please enter Discription'));
             
            if ($this->form_validation->run() == TRUE)
            {
            $in['pack_name'] = $this->input->post('package_name');
              $in['duration']= $this->input->post('duration');
              $in['amount']= $this->input->post('amt');
              $in['description']= $this->input->post('description');
              $in['status']="1";
              $rs= $this->md->my_insert('tbl_package',$in);
              
              if($rs==1)
              {
                  $data['success']='Successfully Added Package';
                  $data['pack']= $this->md->my_select('tbl_package','*');
              }
            }
            else
            {
                $data['err']='Something went Wrong';
            }
         
        }
         $data['pack']= $this->md->my_select('tbl_package','*');
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-package',$data);
    }
    public function manage_active_user() 
    {
        $this->security();
        $data=array();
        $data['status']="1";
         $data['active_user']= $this->md->my_select('tbl_registration','*',$data);
         
          $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-active',$data);
    }
    public function manage_deactive_user() 
    {
        $this->security();
        $data=array();
        $data['status']="0";
         $data['deactive_user']= $this->md->my_select('tbl_registration','*',$data);
         
          $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-deactive',$data);
    }
    public function manage_active_dealer() 
    {
        $this->security();
        $data=array();
        $data['status']="1";
        $data['active_dealer']= $this->md->my_select('tbl_seller','*',$data);
         
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-active_dealer',$data);
    }
    public function manage_deactive_dealer() 
    {
        $this->security();
        $data=array();
        $data['status']="0";
        $data['deactive_dealer']= $this->md->my_select('tbl_seller','*',$data);
         
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-deactive_dealer',$data);
    }
    
    public function manage_area() 
    {
        $this->security();
        $data=array();
         $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
         if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
             $this->form_validation->set_rules('city', ' ', 'required', array('required' => 'Please Select City'));
             $this->form_validation->set_rules('area', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]|is_unique[tbl_location.name]', array('required' => 'Please enter area', 'regex_match' => 'Enter valid area'));
              $this->form_validation->set_rules('pincode', ' ', 'required|regex_match[/^[0-9]+$/]|exact_length[6]', array('required' => 'Please enter pincode', 'regex_match' => 'Enter valid pincode','exact_length'=>'Enter Valid Pincode'));
             
            if ($this->form_validation->run() == TRUE)
            {
                $in['name'] = $this->input->post('area');
                $in['parent']= $this->input->post('city');
                $in['label']= 'area';
                $in['pincode']=$this->input->post('pincode');

            
              $rs = $this->md->my_insert('tbl_location', $in);
               if($rs == 1)
                {
                $data['success']= "Successfully Added Area";
//              $data['record']= $this->md->my_select('tbl_location','*');
                 }
        }else
            {
            $data['err']="Something wrong";

            }
        }
         $data['area_data']=$this->md->my_query("SELECT st.name as state,ct.name as city ,ar.* from tbl_location as st,tbl_location as ct,tbl_location as ar where st.location_id = ct.parent AND ct.location_id = ar.parent");
         $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-area',$data);
    }
    public function manage_city() 
    {   
        $this->security();
        $data=array();
        $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
       $data['city']= $this->md->my_select('tbl_location','*',array('label'=>'city'));
      
        if($this->input->post('submit'))
        {
            $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
            $this->form_validation->set_rules('city', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter City', 'regex_match' => 'Enter Valid City'));
             
            if ($this->form_validation->run() == TRUE)
            {
            $in['name'] = $this->input->post('city');
              $in['parent']= $this->input->post('state');
             $in['label']= 'city';
             
            
              $rs = $this->md->my_insert('tbl_location', $in);
               if($rs == 1)
        {
            $data['success']= "Successfully Added City";
//            redirect('Manage-City');
        }
        }else{
        $data['err']="Something wrong";}
        }
       $data['city_data']=$this->md->my_query("SELECT st.name as state,ct.* from tbl_location as st,tbl_location as ct where st.location_id = ct.parent AND st.label='state'");
       $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-city',$data);
    }
    
    public function manage_state() 
    {
        $this->security();
        $data = array();
        
         $data['state_data']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
        if ($this->input->post('submit'))
        {
            $this->form_validation->set_rules('state', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]|is_unique[tbl_location.name]', array('required' => 'Please enter state', 'regex_match' => 'Enter valid state'));
             
            if ($this->form_validation->run() == TRUE)
            {
              $in['name'] = $this->input->post('state');
             $in['parent']= '0';
             $in['label']= 'state';
             
             $rs = $this->md->my_insert('tbl_location', $in);
         if($rs == 1)
        {
            $data['success']= "Successfully Added State";
             $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
        }
        
        }else{
            $data['err']="Something wrong";
        }
        
        }
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-state',$data);
    }
    
    
    public function manage_main_category() 
    {
        $this->security();
         $data = array();
         $data['main_category']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
        if ($this->input->post('submit'))
        {
            $this->form_validation->set_rules('main_category', ' ', 'required', array('required' => 'Please Enter Category'));
             
            if ($this->form_validation->run() == TRUE)
            {
             $in['category'] = $this->input->post('main_category');
             $in['parent']= '0';
             $in['label']= 'main';
             
             $rs = $this->md->my_insert('tbl_category', $in);
         if($rs == 1)
        {
            $data['success']= "Suucssfully Added Category";
           
        }
        }
        else
        {
            $data['err']="Something wrong";
        }
        }
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $data['main_category_data']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
        $this->load->view('admin/manage-main_category',$data);
    }
    public function manage_sub_category() 
    {
        $this->security();
        $data=array();
        $data['main_category']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
       $data['sub_category']= $this->md->my_select('tbl_category','*',array('label'=>'sub'));
     
        if($this->input->post('submit'))
        {
            $this->form_validation->set_rules('main_category', ' ', 'required', array('required' => 'Please Select Category'));
            $this->form_validation->set_rules('sub_category', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter category', 'regex_match' => 'Enter valid category'));
             
            if ($this->form_validation->run() == TRUE)
            {
            $in['category'] = $this->input->post('sub_category');
              $in['parent']= $this->input->post('main_category');
             $in['label']= 'sub';
             
            
              $rs = $this->md->my_insert('tbl_category', $in);
               if($rs == 1)
        {
            $data['success']= "Suucssfully Added Category";
        }
        }else
        {
            $data['err']="Something wrong";
        }
        }
        $data['sub_category_data']=$this->md->my_query("SELECT mn.category as main,sb.* from tbl_category as mn,tbl_category as sb where mn.category_id = sb.parent AND mn.label='main'");
        $wh['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $wh);
        $this->load->view('admin/manage-sub_category',$data);
    }
    
    public function delete()
     {
        
        $table = $this->uri->segment(2);
        if ($table == "state") 
        {
            $wh['location_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_location', $wh);
            redirect('Manage-State');
        }
        elseif ($table == "city") 
        {
            $wh['location_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_location', $wh);
            redirect('Manage-City');
        }
         elseif ($table == "area") 
        {
            $wh['location_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_location', $wh);
            redirect('Manage-Area');
        }
         elseif ($table == "mainc") 
        {
            $wh['category_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_category', $wh);
            redirect('Manage-Main-Category');
        }
         elseif ($table == "subc") 
        {
            $wh['category_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_category', $wh);
            redirect('Manage-Sub-Category');
        }
         elseif ($table == "contact") 
        {
            $wh['cid'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_contact_us', $wh);
            redirect('Manage-Contact-Us');
        }
         elseif ($table == "feedback") 
        {
            $wh['fid'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_feedback', $wh);
            redirect('Manage-Feedback');
        }
         elseif ($table == "banner") 
        {
            $wh['banner_id'] = $this->uri->segment(3);
            $record= $this->md->my_select('tbl_banner','*',$wh);
            $path=$record[0]->path;
            unlink("./".$path);
            $this->md->my_delete('tbl_banner', $wh);
            redirect('Manage-Banner');
        }
        elseif ($table == "package") 
        {
            $wh['package_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_package', $wh);
            redirect('Manage-Package');
        }
         elseif ($table == "email") 
        {
            $wh['email_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_subscriber', $wh);
            redirect('Manage-Email');
        }
    }
   
    public function active()
    {
        $table = $this->uri->segment(2);
        if($table=="acuser")
        {
             $wh['reg_id'] = $this->uri->segment(3);
                 $in['status']="1";
                  $this->md->my_update('tbl_registration',$in, $wh);
                   redirect('Manage-Active-User');
        }
        elseif ($table=="acdealer")
        {
         $wh['seller_id'] = $this->uri->segment(3);
                 $in['status']="1";
                  $this->md->my_update('tbl_seller',$in, $wh);
                   redirect('Manage-Active-Dealer');
        }
    }
    
    public function deactive()
    {
        $table = $this->uri->segment(2);
        if($table=="deuser")
        {
             $wh['reg_id'] = $this->uri->segment(3);
                 $in['status']="0";
                  $this->md->my_update('tbl_registration',$in, $wh);
                   redirect('Manage-Deactive-User');
        }
        elseif ($table=="dedealer")
        {
            $wh['seller_id'] = $this->uri->segment(3);
                 $in['status']="0";
                  $this->md->my_update('tbl_seller',$in, $wh);
                   redirect('Manage-Deactive-Dealer');
        }
        elseif ($table=="depackage")
        {
           
            $wh['package_id'] = $this->uri->segment(3);
            $in['status']="0";
            $this->md->my_update('tbl_package',$in, $wh);
            redirect('Manage-Active-Package');
        }
    }
    public function security()
    {
     if(!$this->session->userdata('admin'))
     {
         redirect('Admin-Authentication');
     }
    }
}