<?php

class Pages extends CI_Controller {

    function __construct() {
        parent::__construct();

        /*
         * PayPal and database configuration 
         */

// PayPal configuration 
        define('PAYPAL_ID', 'sb-gpgb81920362@business.example.com');

        define('PAYPAL_SANDBOX', TRUE); //TRUE or FALSE 
        define('PAYPAL_RETURN_URL', 'http://localhost/Sweetliving/Payment-Success');
        define('PAYPAL_CANCEL_URL', 'http://localhost/Sweetliving/Payment-Fail');
        define('PAYPAL_NOTIFY_URL', 'http://localhost/Sweetliving/Payment-Notify');

        define('PAYPAL_CURRENCY', 'INR');

// Change not required 
        define('PAYPAL_URL', (PAYPAL_SANDBOX == true) ? "https://www.sandbox.paypal.com/cgi-bin/webscr" : "https://www.paypal.com/cgi-bin/webscr");

        date_default_timezone_set('Asia/Kolkata');
    }

    public function index() {
        $data = array();
//        
//       
//        die;
        $data['rent'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and property_id between 500 and 508");

        $data['sale'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Sale' and property_id between 70 and 78 ");
        $data['feature']= $this->md->my_query("select * from tbl_add_property where property_id between 50 and 61 ");
        $data['state'] = $this->md->my_select('tbl_location', '*', array('label' => 'state'));

        if ($this->input->post('search')) {
            $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
            $this->form_validation->set_rules('city', ' ', 'required', array('required' => 'Please Select City'));
            $this->form_validation->set_rules('type', ' ', 'required', array('required' => 'Please Select Any Type'));
            if ($this->form_validation->run() == TRUE) {

                if ($this->input->post('type') == 'Buy') {
                    $location = $this->input->post('city');
                    redirect('Buy-Property/' . $location);
                } else {

                    $location = $this->input->post('city');
                    redirect('Rent-Property/' . $location);
                }
            }
        }
        
        
        $this->load->view('index', $data);
    }

    public function login() {

        $data = array();
        if ($this->input->post('login')) {
            $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));
//              $this->form_validation->set_rules('number', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please enter mobile no', 'numeric' => 'Enter valid number', 'exact_length' => 'Enter valid number'));
            if ($this->form_validation->run() == TRUE) {
                $email = $this->input->post('email');
                $recordset = $this->md->my_select('tbl_registration', '*', array('email' => $email));
                $count = count($recordset);


                if ($count == 1) {
                    if ($recordset[0]->status == 1) {
                        $ps = $this->encryption->decrypt($recordset[0]->password);
                        if ($this->input->post('pass') == $ps) {
                            if ($this->input->post('sup')) {
                                $expire = 60 * 2;
                                set_cookie('user_email', $this->input->post('email'), $expire);
                                set_cookie('user_password', $this->input->post('pass'), $expire);
                            } else {
                                if ($this->input->cookie('user_email')) {
                                    set_cookie('user_email', ' ', -10);
                                    set_cookie('user_password', ' ', -10);
                                }
                            }
                            $id = $recordset[0]->reg_id;
                            $this->session->set_userdata('user', $id);
                            $this->session->set_userdata('user_lastlogin', date('Y-m-d h:i:s'));

                            redirect('Dashboard');
                        } else {
                            $data['error'] = "Invalid Email or Password";
                        }
                    } else {
                        $data['error'] = "Your Account Have Been Deactivated";
                    }
                } else {
                    $data['error'] = "Invalid Email or Password";
                }
            } else {
                $data['error'] = "Invalid Email or Password";
            }
        }
        $this->load->view('login', $data);
    }

    public function logout() {
        $data['lastlogin'] = $this->session->userdata(user_lastlogin);
        $wh['reg_id'] = $this->session->userdata('user');
        $this->md->my_update('tbl_registration', $data, $wh);
        $this->session->unset_userdata('user');
        $this->session->unset_userdata('user_lastlogin');
        redirect('Login');
    }

    public function signup() {

        $data = array();

        if ($this->input->post('submit')) {

            $this->form_validation->set_rules('name', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter Name', 'regex_match' => 'Enter valid Name'));
            $this->form_validation->set_rules('number', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please enter mobile no', 'numeric' => 'Enter valid number', 'exact_length' => 'Enter valid number'));
            $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));
            $this->form_validation->set_rules('pass', ' ', 'required|min_length[8]|max_length[16]', array('required' => 'Please enter password', 'min_length' => 'password must be 8 to 16 characters', 'max_length' => 'password must be 8 to 16 characters'));

            if ($this->form_validation->run() == TRUE) {
                $data['emaildata'] = $this->md->my_select('tbl_registration', '*');
                $old_mail = $data['emaildata'][0]->email;
                $new_mail = $this->input->post('email');

                if ($old_mail != $new_mail) {
                    $in['name'] = $this->input->post('name');
                    $in['email'] = $this->input->post('email');
                    $in['password'] = $this->encryption->encrypt($this->input->post('pass'));
                    $in['mobile'] = $this->input->post('number');
                    $in['status'] = "1";
                    $rs = $this->md->my_insert('tbl_registration', $in);

                    if ($rs == 1) {
                        redirect('Profile-Success');
                    }
                } else {
                    $data['email_err'] = "Email Already Exist";
                }
            } else {
                $data['err'] = 'Something went Wrong';
            }
        }

        $this->load->view('signup', $data);
    }

    public function change_password() {
        $this->security();
        $data = array();
        $wh['reg_id'] = $this->session->userdata('user');
        $data['data'] = $this->md->my_select('tbl_registration', '*', $wh);
        $cur_pass = $this->encryption->decrypt($data['data'][0]->password);

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('cur_pass', ' ', 'required', array('required' => 'Please enter Current Password'));
            $this->form_validation->set_rules('new_pass', ' ', 'required|min_length[8]|max_length[16]', array('required' => 'Please enter New Password', 'min_length' => 'password must be 8 to 16 characters', 'max_length' => 'password must be 8 to 16 characters'));
            $this->form_validation->set_rules('conf_pass', ' ', 'required|matches[new_pass]', array('required' => 'Please enter Confirm Password', 'matches' => 'Confirm Password does not match'));
            if ($this->form_validation->run() == TRUE) {
                $cur_pass1 = $this->input->post('cur_pass');
                $new_pass = $this->input->post('new_pass');
                if ($cur_pass1 != $cur_pass) {
                    $data['pass_err'] = "Current Password does not match!";
                } else {
                    if ($cur_pass1 == $new_pass) {
                        $data['new_err'] = "New And Current Password Should Not be Same";
                    } else {
                        $in['password'] = $this->encryption->encrypt($this->input->post('new_pass'));
                        $rs = $this->md->my_update('tbl_registration', $in, $wh);
                        if ($rs == 1) {
                            $data['success'] = 'Successfully Updated';
                        }
                    }
                }
            } else {
                $data['err'] = 'Password not update';
            }
        }
        $this->load->view('change-password', $data);
    }

    public function forgot_password() {
        $data = array();
        $data['password_data']= $this->md->my_select('tbl_registration','password');
     
        if ($this->input->post('submit'))
        {
            $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));

            if ($this->form_validation->run() == TRUE) 
            {
                $email= $this->input->post('email');
                $output= $this->md->my_query("SELECT count(*)AS c from `tbl_registration` WHERE `email` = '".$email."'");
                $count=$output[0]->c;
                if($count == 1)
                {
                    $ps['password']= $this->md->my_select('tbl_registration','password',array('email'=>$email));
                   
                    $ps= $this->encryption->decrypt($ps['password'][0]->password);
                    
                
                $subject="Password Recovery";
                $msg = "<h1>Password Recover</h1><p>Hello User, <Br/> Your Password is :  <mark>".$ps."</mark></p>";
                $to=$email;
                $result=$this->md->mailer($to,$subject,$msg);
                    if($result == 1)
                    {
                        redirect('Login');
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

        $this->load->view('forgot',$data);
    }

    public function about() {
        $this->load->view('about');
    }

    public function contact() {
        $data = array();

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter Name', 'regex_match' => 'Enter valid Name'));
            $this->form_validation->set_rules('message', ' ', 'required', array('required' => 'Please enter Message'));
            $this->form_validation->set_rules('email', ' ', 'required|valid_email|is_unique[tbl_contact_us.email]', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));
            $this->form_validation->set_rules('subject', ' ', 'required', array('required' => 'Please enter Subject'));
            $this->form_validation->set_rules('contact', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please enter mobile no', 'numeric' => 'Enter valid number', 'exact_length' => 'Enter valid number'));
            if ($this->form_validation->run() == TRUE) {
                $in['name'] = $this->input->post('name');
                $in['email'] = $this->input->post('email');
                $in['msg'] = $this->input->post('message');
                $in['subject'] = $this->input->post('subject');
                $in['contact'] = $this->input->post('contact');
                $rs = $this->md->my_insert('tbl_contact_us', $in);

                if ($rs == 1) {
                    $data['success'] = 'Successfully submiited';
                }
            } else {
                $data['err'] = 'Something went Wrong';
            }
        }
        $this->load->view('contact', $data);
    }

    public function feedback() {
        $data = array();
        if ($this->input->post('submit')) {

            $this->form_validation->set_rules('name', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter Name', 'regex_match' => 'Enter valid Name'));
            $this->form_validation->set_rules('message', ' ', 'required', array('required' => 'Please enter Message'));
            $this->form_validation->set_rules('email', ' ', 'required|valid_email|is_unique[tbl_feedback.email]', array('required' => 'Please enter Email', 'valid_email' => 'Enter valid Email'));

            if ($this->form_validation->run() == TRUE) {
                $in['fname'] = $this->input->post('name');
                $in['email'] = $this->input->post('email');
                $in['msg'] = $this->input->post('message');
                $rs = $this->md->my_insert('tbl_feedback', $in);

                if ($rs == 1) {
                    $data['success'] = 'Successfully submiited';
                }
            } else {
                $data['err'] = 'Something went Wrong';
            }
        }
        $this->load->view('feedback', $data);
    }

    public function terms_and_conditions() {
        $this->load->view('termsandcondition');
    }

    public function privacy_policy() {
        $this->load->view('privacypolicy');
    }

    public function services() {
        $this->load->view('services');
    }

//    public function rentsearch() {
//        $data = array();
//
//        if (!$this->uri->segment(2)) {
//            $data['rent'] = $this->md->my_select("tbl_add_property", "*", array("property_for" => "Rent"));
//        } else {
//            $count = count($this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")"));
//
//            if ($count == 0) {
//                $data['msg'] = "<img src='http://localhost/Sweetliving/assets/images/nodata.png' width:100%>";
//            } else {
//                $data['rent'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")");
//            }
//        }
//        $this->load->view('rent', $data);
//    }

     public function rent() {
        $data = array();

        if (!$this->uri->segment(2)) {
            $data['rent'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and status='1' limit 50 ");
        } else {
            $count = count($this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")"));
            if ($count == 0) {
                $data['msg'] = "<img src='http://localhost/Sweetliving/assets/images/nodata.png' width:100%>";
            } else {
                $data['rent'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Rent' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")");
            }
        }

//       $total_rows= $this->md->count_all('tbl_add_property');
//       $config=array();
//       $config['base_url']= base_url().'Pages/rent';
//       $config['total_rows']=$total_rows;
//       $config['per_page']=30;
//       $config['uri_segment']=3;
//       $config['num_links']=4;
//       
//       $this->pagination->initialize($config);
//        
//       $data['rent']= $this->md->get_all('tbl_add_property',$config['per_page'], $this->uri->segment(3));
//       
//        
        $this->load->view('rent', $data);
    }
    
    public function buy() {
        $data = array();

        if (!$this->uri->segment(2)) {
            $data['buy'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Sale' and status='1' limit 50 ");
        } else {
            $count = count($this->md->my_query("select * from tbl_add_property where property_for = 'Sale' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")"));
            if ($count == 0) {
                $data['msg'] = "<img src='http://localhost/Sweetliving/assets/images/nodata.png' width:100%>";
            } else {
                $data['buy'] = $this->md->my_query("select * from tbl_add_property where property_for = 'Sale' and location_id in(select location_id from tbl_location where parent=" . $this->uri->segment(2) . ")");
            }
        }

//       $total_rows= $this->md->count_all('tbl_add_property');
//       $config=array();
//       $config['base_url']= base_url().'Pages/buy';
//       $config['total_rows']=$total_rows;
//       $config['per_page']=30;
//       $config['uri_segment']=3;
//       $config['num_links']=4;
//       
//       $this->pagination->initialize($config);
//        
//       $data['buy']= $this->md->get_all('tbl_add_property',$config['per_page'], $this->uri->segment(3));
//       
        
        $this->load->view('buy', $data);
    }

    public function rent_property_detail() {
        $data = array();
        $wh['property_id'] = $this->uri->segment(2);
        $data['rent'] = $this->md->my_select("tbl_add_property", "*", $wh);
        $data['photo'] = explode(",", $data['rent'][0]->photos);

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('message', ' ', 'required', array('required' => 'Please enter Message'));

            if ($this->form_validation->run() == TRUE) {

                $in['email'] = $this->input->post('email');
                $in['message'] = $this->input->post('message');
                $in['property_id'] = $this->uri->segment(2);
                $in['seller_id'] = $data['rent'][0]->seller_id;
                $in['user_id'] = $this->session->userdata('user');
                $in['subject'] = $this->input->post('subject');
                $in['contact'] = $this->input->post('contact');
                $in['date'] = date('Y-m-d');
                $rs = $this->md->my_insert('tbl_contact_property_dealer', $in);

                if ($rs == 1) {
                    $data['success'] = 'Successfully submiited';
                }
            } else {
                $data['err'] = 'Something went Wrong';
            }
        }

        $where['seller_id'] = $data['rent'][0]->seller_id;
        $data['seller'] = $this->md->my_select('tbl_seller', '*', $where);


        $this->load->view('rentproperty-detail', $data);
    }

    public function buy_property_detail() {
        $data = array();

        $wh['property_id'] = $this->uri->segment(2);
        $data['buy'] = $this->md->my_select("tbl_add_property", "*", $wh);

        $data['photo'] = explode(",", $data['buy'][0]->photos);
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('message', ' ', 'required', array('required' => 'Please enter Message'));

            if ($this->form_validation->run() == TRUE) {

                $in['email'] = $this->input->post('email');
                $in['message'] = $this->input->post('message');
                $in['property_id'] = $this->uri->segment(2);
                $in['seller_id'] = $data['buy'][0]->seller_id;
                $in['user_id'] = $this->session->userdata('user');
                $in['subject'] = $this->input->post('subject');
                $in['contact'] = $this->input->post('contact');
                $in['date'] = date('Y-m-d');
                $rs = $this->md->my_insert('tbl_contact_property_dealer', $in);

                if ($rs == 1) {
                    $data['success'] = 'Successfully submiited';
                }
            } else {
                $data['err'] = 'Something went Wrong';
            }
        }
        $where['seller_id'] = $data['buy'][0]->seller_id;
        $data['seller'] = $this->md->my_select('tbl_seller', '*', $where);

        $this->load->view('buyproperty-detail', $data);
    }

    public function email_verify() {
        $this->load->view('email-verify');
    }

    public function email_otp() {
        $this->load->view('email-verify2');
    }

    public function mobile_otp() {
        $this->load->view('otp-verify2');
    }

    public function payment_success() {
        $data=array();
        
        $in['tra_type']="online";
        $in['status']="success";
        $this->md->my_insert('tbl_transaction_type',$in);
        
        $id= $this->md->my_query("select max(seller_id) as s from tbl_seller");
        $wh['seller_id']=$id[0]->s;
        $inn['package_id'] = $this->input->post('item_number');
        
        $this->md->my_insert('tbl_seller',$inn,$wh);
       
        
        $this->load->view('payment-success');
    }

    public function payment_fail() {
        $in['tra_type']="online";
        $in['status']="fail";
        $this->md->my_insert('tbl_transaction_type',$in);
        $this->load->view('payment-fail');
    }
    
    public function payment_notify() {

        /*
         * Read POST data 
          10
         * reading posted data directly from $_POST causes serialization 
          11
         * issues with array data in POST. 
          12
         * Reading raw POST data from input stream instead. 
          13
         */
        $raw_post_data = file_get_contents('php://input');
        $raw_post_array = explode('&', $raw_post_data);
        $myPost = array();
        foreach ($raw_post_array as $keyval) {
            $keyval = explode('=', $keyval);
            if (count($keyval) == 2)
                $myPost[$keyval[0]] = urldecode($keyval[1]);
        }
// Read the post from PayPal system and add 'cmd' 
        $req = 'cmd=_notify-validate';
        if (function_exists('get_magic_quotes_gpc')) {
            $get_magic_quotes_exists = true;
        }
        foreach ($myPost as $key => $value) {
            if ($get_magic_quotes_exists == true && get_magic_quotes_gpc() == 1) {
                $value = urlencode(stripslashes($value));
            } else {
                $value = urlencode($value);
            }
            $req .= "&$key=$value";
        }
        /*
          38
         * Post IPN data back to PayPal to validate the IPN data is genuine 
          39
         * Without this step, anyone can fake IPN data 
          40
         */
        $paypalURL = PAYPAL_URL;
        $ch = curl_init($paypalURL);
        if ($ch == FALSE) {
            return FALSE;
        }
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
        curl_setopt($ch, CURLOPT_SSLVERSION, 6);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
// Set TCP timeout to 30 seconds 
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Connection: Close', 'User-Agent: company-name'));
        $res = curl_exec($ch);
        /*
          61
         * Inspect IPN validation result and act accordingly 
          62
         * Split response headers and payload, a better way for strcmp 
          63
         */
        $tokens = explode("\r\n\r\n", trim($res));
        $res = trim(end($tokens));
        if (strcmp($res, "VERIFIED") == 0 || strcasecmp($res, "VERIFIED") == 0) {
// Retrieve transaction info from PayPal 
            $item_number = $_POST['item_number'];
            $txn_id = $_POST['txn_id'];
            $payment_gross = $_POST['mc_gross'];
            $currency_code = $_POST['mc_currency'];
            $payment_status = $_POST['payment_status'];
            
// Check if transaction data exists with the same TXN ID 
            $prevPayment = $this->md->my_query("SELECT payment_id FROM payments WHERE txn_id = '" . $txn_id . "'")->result();
            if ($prevPayment->num_rows > 0) {
                exit();
            } else {
// Insert transaction data into the database 
                $insert = $this->md->my_query("INSERT INTO payments(item_number,txn_id,payment_gross,currency_code,payment_status) VALUES('" . $item_number . "','" . $txn_id . "','" . $payment_gross . "','" . $currency_code . "','" . $payment_status . "')")->result();
            }
        }
    }
    
    public function profile_success() {
        $this->load->view('profile-success');
    }

    public function edit_profile() {
        $this->security();

        $wh['reg_id'] = $this->session->userdata('user');
        $data['editdata'] = $this->md->my_select('tbl_registration', '*', $wh);
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('name', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter Name', 'regex_match' => 'Enter Valid Name'));
            $this->form_validation->set_rules('email', ' ', 'required|valid_email', array('required' => 'Please Enter Email', 'valid_email' => 'Enter Valid Email'));
            $this->form_validation->set_rules('mobile', ' ', 'required|numeric|exact_length[10]', array('required' => 'Please Enter Mobile no', 'numeric' => 'Enter Valid Number', 'exact_length' => 'Enter valid number'));
            $this->form_validation->set_rules('gender', ' ', 'required', array('required' => 'Please Enter Gender'));
            $this->form_validation->set_rules('dob', ' ', 'required', array('required' => 'Please Enter Date of Birth'));
            $this->form_validation->set_rules('city', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter City', 'regex_match' => 'Enter Valid City'));
            if ($this->form_validation->run() == TRUE) {
               
                    $in['name'] = $this->input->post('name');
                    $in['email'] = $this->input->post('email');
                    $in['mobile'] = $this->input->post('mobile');
                    $in['gender'] = $this->input->post('gender');
                    $in['dob'] = $this->input->post('dob');
                    $in['location'] = $this->input->post('city');
                    $ans = $this->md->my_update('tbl_registration', $in, $wh);


                    if ($ans == 1) {

                        redirect('Dashboard');
                    } 
//               
            } else {
                $data['err'] = "Somthing Wrong";
            }
        }
         if ($this->input->post('updatephoto')) {
              $output = $this->md->my_query("SELECT MAX(`reg_id`) as mx FROM `tbl_registration` ");
                $output = $output[0]->mx;
                if ($output == "") {
                    $name = "profile_0";
                } else {
                    $name = "profile_" . $output;
                }
                $config['file_name'] = $name;
                $config['upload_path'] = './assets/images/profile/';
                $config['allowed_types'] = 'jpg|png';
                $config['max_size'] = 1024 * 4;
                $config['overwrite'] = TRUE;

                $this->load->library('upload', $config);

                //upload
                if ($this->upload->do_upload('pro_pic')) {
                    
                $in['profile_pic'] = "assets/images/profile/" . $this->upload->data('file_name');

                    $ans = $this->md->my_update('tbl_registration', $in, $wh);


                    if ($ans == 1) {

                        $data['success']="Photo Update Successfully";
                        
                    } else {
                        $data['error'] = $this->upload->display_error();
                    }
                }

         }
        $this->load->view('edit-profile', $data);
    }

    public function review() {
        $this->security();

        $this->load->view('review');
    }

    public function request() {
        $this->security();
        $data = array();
        $wh['user_id'] = $this->session->userdata('user');
        $data['request'] = $this->md->my_select('tbl_contact_property_dealer', '*', $wh);
        $this->load->view('request', $data);
    }

    public function wishlist() {
        $this->security();

        $data = array();
        $wh['user_id'] = $this->session->userdata('user');
        $wh['type'] = "sale";
        $data['sale_wishlist'] = $this->md->my_select('tbl_wishlist', '*', $wh);
        $whe['user_id'] = $this->session->userdata('user');
        $whe['type'] = "rent";
        $data['rent_wishlist'] = $this->md->my_select('tbl_wishlist', '*', $whe);

        $this->load->view('wishlist', $data);
    }

    public function dashboard() {
        $this->security();
        $wh['reg_id'] = $this->session->userdata('user');
        $data['data'] = $this->md->my_select('tbl_registration', '*', $wh);
        $this->load->view('dashboard', $data);
    }

    public function security() {
        if (!$this->session->userdata('user')) {
            redirect('Login');
        }
    }

    public function brochure() {
        $data = array();
        $wh['property_id'] = $this->uri->segment(2);
        $data['property'] = $this->md->my_select('tbl_add_property', '*', $wh);
        $this->load->view('brochure', $data);
    }
    
    public function package()
    {
        $data=array();
        $data['package1'] = $this->md->my_select('tbl_package', '*', array('pack_name' => 'BASIC'));
        $data['package2'] = $this->md->my_select('tbl_package', '*', array('pack_name' => 'STANDARD'));
        $data['package3'] = $this->md->my_select('tbl_package', '*', array('pack_name' => 'PREMIUM'));
         
       
        $this->load->view('package',$data);
    }
    public function pack()
    {
      
        
        
    }
    public function add_wishlist() {

        if (!$this->session->userdata('user')) {
            echo 'login';
        } else {
            $user_id = $this->session->userdata('user');

            $type_id = $this->input->post('prop_id');
            $type = $this->input->post('type');

            $arr = array(
                'user_id' => $user_id,
                'type_id' => $type_id,
                'type' => $type
            );
            $ins = $this->md->my_insert('tbl_wishlist', $arr);
            if (@$ins) {
                echo "success";
            } else {
                echo "error";
            }
        }
    }

    public function remove_wishlist() {


        $wh['wishlist_id'] = $this->input->post('wish_id');
        $ins = $this->md->my_delete('tbl_wishlist', $wh);
        if ($ins == 1) {
            echo "success";
        } else {
            echo "error";
        }
    }

    public function delete() {

        $table = $this->uri->segment(2);
        if ($table == "request") {
            $wh['con_id'] = $this->uri->segment(3);
            $this->md->my_delete('tbl_contact_property_dealer', $wh);
            redirect('Request');
        }
    }

}
