<?php


class Seller extends CI_Controller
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
             $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));
//              $this->form_validation->set_rules('number', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please enter mobile no', 'numeric' => 'Enter valid number', 'exact_length' => 'Enter valid number'));
          if($this->form_validation->run()==TRUE)
          {
            $email= $this->input->post('email');
            $recordset= $this->md->my_select('tbl_seller','*',array('email'=>$email));
            $count=count($recordset);
           
                if($count==1)
                {
                        if($recordset[0]->status=="1")
                        {
                        $ps= $this->encryption->decrypt($recordset[0]->password);
                        if($this->input->post('pass')==$ps)
                        {
                             if($this->input->post('sup'))
                            {
                            $expire = 60*2;
                            set_cookie('seller_email', $this->input->post('email'),$expire);
                            set_cookie('seller_password', $this->input->post('pass'), $expire);    
                            }
                            else
                            {
                                if($this->input->cookie('seller_email'))
                            {
                                set_cookie('seller_email',' ',-10);
                                set_cookie('seller_password',' ',-10);
                            }
                        }
                            $id=$recordset[0]->seller_id;
                            $this->session->set_userdata('seller',$id);
                            $this->session->set_userdata('seller_lastlogin',date('Y-m-d h:i:s '));
                            
                            redirect('Seller-Home');
                        }
                        else
                        {
                        $data['error']="invalid email or password";
                        }
                    }else
                    {
                        $data['error']="Your Account Have Been Deactivated";
                    }
                } else
                {
                    $data['error']="invalid email or password";
                }
            
        }else
        {
           $data['error']="invalid email or password";
        }
        }   
        $this->load->view('seller/index',$data);
    }
     public function logout()
    {
     $data['lastlogin']= $this->session->userdata(seller_lastlogin);
     $wh['seller_id']= $this->session->userdata('seller');
     $this->md->my_update('tbl_seller',$data,$wh);
     $this->session->unset_userdata('seller');
     $this->session->unset_userdata('seller_lastlogin');
     redirect('Seller-Authentication');
    }
    
    public function sign_up()
    {
        
        $data=array();
        if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('name', ' ', 'required', array('required' => 'Please enter Companyname'));
              $this->form_validation->set_rules('number', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please enter mobile no', 'numeric' => 'Enter valid number', 'exact_length' => 'Enter valid number'));
              $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));
              $this->form_validation->set_rules('pass', ' ', 'required|min_length[8]|max_length[16]', array('required' => 'Please enter password', 'min_length' => 'password must be 8 to 16 characters', 'max_length' => 'password must be 8 to 16 characters'));
              $this->form_validation->set_rules('check','','required',array('required'=>'Please Check Terms & Conditions'));
            if ($this->form_validation->run() == TRUE)
            {
                $data['emaildata'] = $this->md->my_select('tbl_seller', '*');
                $old_mail = $data['emaildata'][0]->email;
                 $new_mail = $this->input->post('email');
                if($old_mail != $new_mail)
                {
                    $in['company_name'] = $this->input->post('name');
                      $in['email']= $this->input->post('email');
                      $in['password']= $this->encryption->encrypt( $this->input->post('pass'));
                      $in['contact_no']= $this->input->post('number');
                       $in['status']="1";
                      $rs= $this->md->my_insert('tbl_seller',$in);

                      if($rs==1)
                      {
//                          $data['success']='Rgistartion Successful';
                          redirect('Package');
                          
                      }
                }else
                {$data['email_err']="Email Already Exist";}
            }
            else
            {
                $data['err']='Something went Wrong';
            }
         
        }
        
        
        $this->load->view('seller/registration',$data);
    }
    public function dashboard()
    {
        $this->security();
        $wh['status']="1";
        $wh['seller_id']= $this->session->userdata('seller');
        $data['active_property']= count($this->md->my_select("tbl_add_property ","*",$wh));
        $data['deactive_property']= count($this->md->my_select("tbl_add_property ","*",array('status'=>'0')));
        $data['request']= count($this->md->my_select('tbl_contact_property_dealer',"*",$wh));
         $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        
        $this->load->view('seller/dashboard',$data);
    }
    public function active_property()
    {
        $this->security();
        $data=array();
        $wh1['seller_id']= $this->session->userdata('seller');
        $wh1['status']= "1";
          
        $data['property']= $this->md->my_select('tbl_add_property','*',$wh1);
     
     
        $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        
         
        $this->load->view('seller/activeproperty',$data);
    }
    public function deactive_property()
    {        
        $this->security();
        $data=array();
        $wh1['seller_id']= $this->session->userdata('seller');
        $wh1['status']= "0";
          
        $data['property']= $this->md->my_select('tbl_add_property','*',$wh1);
        
         $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $this->load->view('seller/deactiveproperty',$data);
    }
    public function active_review()
    {
        $this->security();
         $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $this->load->view('seller/activereview',$data);
    }
    public function deactive_review()
    {
        $this->security();
         $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $this->load->view('seller/deactivereview',$data);
    }
    public function add_property()
    {
        $this->security();
        $data=array();
         $wh['seller_id']= $this->session->userdata('seller');
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $data['main_category']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
        $data['sub_category']= $this->md->my_select('tbl_category','*',array('label'=>'sub'));
        $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
        if($this->input->post('submit'))
        {
            
            $this->form_validation->set_rules('name', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter Name','regex_match'=>'Enter Valid Name'));
             $this->form_validation->set_rules('propertyfor', ' ', 'required', array('required' => 'Please Select Property For'));
              $this->form_validation->set_rules('main_category', ' ', 'required', array('required' => 'Please Select Main Category'));
              $this->form_validation->set_rules('sub_category', ' ', 'required', array('required' => 'Please Select Sub Category'));
              $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
              $this->form_validation->set_rules('city', ' ', 'required', array('required' => 'Please Select City'));
              $this->form_validation->set_rules('area', ' ', 'required', array('required' => 'Please Select Area'));
              $this->form_validation->set_rules('address', ' ', 'required', array('required' => 'Please Enter Address'));
              $this->form_validation->set_rules('cover_area', ' ', 'required', array('required' => 'Please Enter Cover Area'));
             
              $this->form_validation->set_rules('available', ' ', 'required', array('required' => 'Please Enter Date'));
              $this->form_validation->set_rules('property_status', ' ', 'required', array('required' => 'Please Select Status'));
              $this->form_validation->set_rules('expected_price', ' ', 'required|regex_match[/^[0-9a-zA-Z. ]+$/]', array('required' => 'Please Enetr Expected Price','regex_match'=>'Enter Valid Price'));
              $this->form_validation->set_rules('persqft_price', ' ', 'required|regex_match[/^[0-9]+$/]', array('required' => 'Please Enter Per Sqft Price','regex_match'=>'Enter Valid Price'));
              $this->form_validation->set_rules('maintenance_charge', ' ', 'required|regex_match[/^[0-9]+$/]', array('required' => 'Please Enter Maintenance Charge','regex_match'=>'Enter Valid Price'));
              $this->form_validation->set_rules('floor_no', ' ', 'required|regex_match[/^[0-9]+$/]', array('required' => 'Please Enter Floor No','regex_match'=>'Enter Valid Floor No'));
              if($this->input->post('main_category')==1)
              {
              $this->form_validation->set_rules('bhk','','required',array('required'=>'Please Select BHK Type'));
              }
              if($this->form_validation->run()==TRUE)
              {
                  $in['name']= $this->input->post('name');
                  $in['property_for']= $this->input->post('propertyfor');
                  $in['category_id']= $this->input->post('sub_category');
                  $in['location_id']= $this->input->post('area');
                  $in['address']= $this->input->post('address');
                  $in['covered_area']= $this->input->post('cover_area');
                  $in['available_from']= $this->input->post('available');
                  $in['property_status']= $this->input->post('property_status');
                  $in['expected_price']= $this->input->post('expected_price');
                  $in['per_sqft_price']= $this->input->post('persqft_price');
//                  $in['other_charges']= $this->input->post('other_charge');
                  $in['maintenance_price']= $this->input->post('maintenance_charge');
                  $in['status']="1";
                  $in['floor_no']= $this->input->post('floor_no');
                  $in['seller_id']=$this->session->userdata('seller');
                  
                  if($this->input->post('main_category')==1)
                  {
                      $in['bhk']=$this->input->post('bhk');
                  }
                  $len = strlen($_FILES['property_photo']['name'][0]);
                 
                if($len > 0)
                {
                    $count=count($_FILES['property_photo']['name']);                     
                    for($i=0;$i < $count;$i++)
                    {
                    $_FILES['single']['name']=$_FILES['property_photo']['name'][$i];
                    $_FILES['single']['type']=$_FILES['property_photo']['type'][$i];
                    $_FILES['single']['size']=$_FILES['property_photo']['size'][$i];
                    $_FILES['single']['tmp_name']=$_FILES['property_photo']['tmp_name'][$i];
                    $_FILES['single']['error']=$_FILES['property_photo']['error'][$i];
                    
                    $pro_id= $this->md->my_query("select max(property_id) as mx from tbl_add_property")[0]->mx;
                   
                    if($pro_id == "")
                    {
                        $pro_name="property_0_$i";
                    }else
                    {
                         $pro_name="property_0_".$pro_id."_".$i;
                    }
                     
                    $config['file_name']=$pro_name;
                    $config['upload_path']='./seller-assets/images/property/';
                    $config['allowed_types']='jpg|png|jpeg';
                    $config['max_size']= 1024 * 8;
                    
                   
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    
                    if($this->upload->do_upload('single'))
                    {
                        $j=1;
                    }
                    else
                    {
                        $data['error'][$i]="oops".$this->upload->display_errors();
                    }
                    $path[]='./seller-assets/images/property/'.$this->upload->data('file_name');
                    }
                    
                    $pname= implode(",",$path);
                    $in['photos']= $pname;
                    if($j==1)
                    {
                        $data['sucss'][$i]="Property Uploaded Successfully";
                    }
                   
                }else
                {
                    $data['er'] = "Select Atleast One File";
                }
               
                    $rs= $this->md->my_insert('tbl_add_property',$in);
                    if($rs==1)
                    {
                        $data['success']='Successfully Inserted property Details';
                    }
                    
                
               }else
                {
                   $data['err']="Somthing Wrong";
                }
       
        }
        $this->load->view('seller/addproperty',$data);
    }
    public function changepass()
    {
        $this->security();
        $data=array();
        $wh['seller_id']= $this->session->userdata('seller');
        $data['data']= $this->md->my_select('tbl_seller','*',$wh);
        $cur_pass= $this->encryption->decrypt($data['data'][0]->password);
   
//        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
       
        if($this->input->post('submit'))
        {
             $this->form_validation->set_rules('cur_pass', ' ', 'required', array('required' => 'Please enter Current Password'));
               $this->form_validation->set_rules('new_pass', ' ', 'required|min_length[8]|max_length[16]', array('required' => 'Please enter New Password', 'min_length' => 'Password must be 8 to 16 characters', 'max_length' => 'Password must be 8 to 16 characters'));
               $this->form_validation->set_rules('conf_pass', ' ', 'required|matches[new_pass]', array('required' => 'Please enter Confirm Password', 'matches' => 'Confirm Password does not match'));
               if($this->form_validation->run()==TRUE)
               {
                   $cur_pass1= $this->input->post('cur_pass');
                   $new_pass= $this->input->post('new_pass');
                   if($cur_pass1 != $cur_pass)
                   {
                       $data['pass_err']="Current Password does not match!";
                   }
                   else
                   {
                   if($cur_pass1 == $new_pass)
                       {
                           $data['new_err']="New And Current Password Should Not be Same";
                       }
                       else
                        {
                            $in['password'] = $this->encryption->encrypt($this->input->post('new_pass'));
                            $rs= $this->md->my_update('tbl_seller',$in,$wh);
                            if($rs==1)
                              {
                                  $data['success']='Successfully Updated';
                              }
                        }
                    }
               }else
               {
                   $data['err']='Password not update';
               }
        }
        $this->load->view('seller/changepass',$data);
    }
    public function edit_profile()
    {        
        $this->security();
        
         $wh['seller_id']= $this->session->userdata('seller');
        $data['editdata'] = $this->md->my_select('tbl_seller', '*', $wh);
        if($this->input->post('update'))
        {
             $this->form_validation->set_rules('name', ' ', 'required', array('required' => 'Please Enter Name'));
              $this->form_validation->set_rules('email', ' ', 'required', array('required' => 'Please Enter Email'));
              $this->form_validation->set_rules('mobile', ' ', 'required|exact_length[10]', array('required' => 'Please Enter Contact No.','exact_length'=>'Enter Valid Contact No.'));
              $this->form_validation->set_rules('pincode', ' ', 'required|exact_length[6]', array('required' => 'Please Enter Pincode','exact_length'=>'Enter Vlid Pincode'));
              $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
              $this->form_validation->set_rules('city', ' ', 'required', array('required' => 'Please Select City'));
              $this->form_validation->set_rules('area', ' ', 'required', array('required' => 'Please Select Area'));
              $this->form_validation->set_rules('address', ' ', 'required', array('required' => 'Please Enter Address'));
              $this->form_validation->set_rules('pan_no', ' ', 'required|regex_match[/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/]', array('required' => 'Please Enter Pan No.','regex_match'=>'Enter Valid Pan No.'));
              $this->form_validation->set_rules('tinvat_no', ' ', 'required', array('required' => 'Please Enter Tin/Vat No.'));
              $this->form_validation->set_rules('bank_bname', ' ', 'required', array('required' => 'Please Enter Bank-Brnificiery Name'));
              $this->form_validation->set_rules('ifsc_code', ' ', 'required|regex_match[/^[a-zA-Z]{4}\d{7}$/]', array('required' => 'Please Enter IFSC Code','regex_match'=>'Enter Valid IFSC Code.'));
              $this->form_validation->set_rules('bank_name', ' ', 'required', array('required' => 'Please Enter Bank Name'));
              $this->form_validation->set_rules('branch_name', ' ', 'required', array('required' => 'Please Enetr Branch Name'));
              $this->form_validation->set_rules('ac_no', ' ', 'required|regex_match[/^[0-9]+$/]|exact_length[12]', array('required' => 'Please Enter A/c No.','regex_match'=>'Enter Valid Account No.','exact_length'=>'Enter Valid A/c Number'));
              if ($this->form_validation->run() == TRUE)
              {
               
                        $in['company_name'] = $this->input->post('name');
                            $in['email'] = $this->input->post('email');
                            $in['contact_no'] = $this->input->post('mobile');
                            $in['pincode'] = $this->input->post('pincode');
                            $in['address'] = $this->input->post('address');
                            $in['location_id']= $this->input->post('area');
                            $in['pan'] = $this->input->post('pan_no');
                            $in['tin_vat_no'] = $this->input->post('tinvat_no');
                            $in['bank_banificiary_name'] = $this->input->post('bank_bname');
                            $in['ifsc_code'] = $this->input->post('ifsc_code');
                            $in['bank_name'] = $this->input->post('bank_name');
                            $in['branch_name'] = $this->input->post('branch_name');
                            $in['account_no'] = $this->input->post('ac_no');
                            
                                    
                            $ans = $this->md->my_update('tbl_seller', $in, $wh);
                            if($ans == 1)
                            {
     
                                 redirect('Seller-Home');
                            }
                        //upload
                        
                }
                else
                {
                    $data['err']="Somthing Wrong";
                }
                
                
              
        }
        if($this->input->post('updatephoto'))
        {
                    $output= $this->md->my_query("SELECT MAX(`seller_id`) as mx FROM `tbl_seller` ");
                        $output=$output[0]->mx;
                        if($output=="")
                        {
                            $name="profile_0";
                        }
                        else
                        {
                            $name="profile_".$output;
                        }
                        $config['file_name']=$name;
                        $config['upload_path']='./seller-assets/images/profile/';
                        $config['allowed_types']='jpg|png';
                        $config['max_size']= 1024 * 4;
                        $config['overwrite']= TRUE;

                        $this->load->library('upload',$config);
                        if($this->upload->do_upload('pro_pic'))
                        {
                           
                             $in['profile_pic']="seller-assets/images/profile/".$this->upload->data('file_name');

                                   
                            $ans = $this->md->my_update('tbl_seller', $in, $wh);
                            if($ans == 1)
                            {
                               $data['success']="Successfully Updated";
                                 
                            }
                          
                            else
                            {
                                $data['error']= $this->upload->display_error();
                            } 
                        
                        }

        }
        $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $wh1['location_id']=$data['data'][0]->location_id;
        $data['area_edit']= $this->md->my_select('tbl_location','*',$wh1);
        
        $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
        $data['city']= $this->md->my_select('tbl_location','*',array('label'=>'city'));
        $this->load->view('seller/editprofile',$data);
    }
    public function forgotpass()
    {
        $data = array();
        $data['password_data']= $this->md->my_select('tbl_registration','password');
     
        if ($this->input->post('submit'))
        {
            $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));

            if ($this->form_validation->run() == TRUE) 
            {
                $email= $this->input->post('email');
                $output= $this->md->my_query("SELECT count(*)AS c from `tbl_seller` WHERE `email` = '".$email."'");
                $count=$output[0]->c;
                if($count == 1)
                {
                    $ps['password']= $this->md->my_select('tbl_seller','password',array('email'=>$email));
                   
                    $ps= $this->encryption->decrypt($ps['password'][0]->password);
                    
                
                $subject="Password Recovery";
                $msg = "<h1>Password Recover</h1><p>Hello User, <Br/> Your Password is :  <mark>".$ps."</mark></p>";
                $to=$email;
                $result=$this->md->mailer($to,$subject,$msg);
                    if($result == 1)
                    {
                        redirect('Seller-Authentication');
                    }
                    else
                    {
                        $data['err']="Somthing is Wrong Try Again!";
                    }
                    
                }
                else
                {
                    $data['err']="Somthing is Wrong Try Again!";
                }
            }
        }

        $this->load->view('seller/forgotpass');
    }
    
    public function package()
    {
        $data=array();
        $wh1['seller_id']= $this->session->userdata('seller');
        
        $where= $this->md->my_select('tbl_seller','*',$wh1);
        $wh2['package_id']=$where[0]->package_id;
        
        $data['package']= $this->md->my_select('tbl_package','*',$wh2);
        
         $wh['seller_id']= $this->session->userdata('seller');
         $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $this->load->view('seller/package',$data);
    }
    
    public function contact()
    {
        $data=array();
        $data['contact']= $this->md->my_select('tbl_contact_property_dealer','*');
        
         $wh['seller_id']= $this->session->userdata('seller');
         $data['data'] = $this->md->my_select('tbl_seller', '*', $wh);
        $this->load->view('seller/contact',$data);
    }
    
    
    public function security()
    {
     if(!$this->session->userdata('seller'))
     {
         redirect('Seller-Authentication');
     }
    }
    public function active()
    {
        $table = $this->uri->segment(2);
        if($table=="acproperty")
        {
             $wh['property_id'] = $this->uri->segment(3);
                 $in['status']="1";
                  $this->md->my_update('tbl_add_property',$in, $wh);
                   redirect('Manage-Active-Property');
        }
    }
    
     public function deactive()
    {
        $table = $this->uri->segment(2);
        if($table=="deproperty")
        {
             $wh['property_id'] = $this->uri->segment(3);
                 $in['status']="0";
                  $this->md->my_update('tbl_add_property',$in, $wh);
                   redirect('Manage-Deactive-Property');
        }
    }
    public function response()
    {
        $table= $this->uri->segment(2);
        if($table=="user_response")
        {
            $wh['con_id']= $this->uri->segment(3);
            $in['status']="1";
            $this->md->my_update('tbl_contact_property_dealer',$in,$wh);
            redirect('Manage-Contact');
        }
    }
}