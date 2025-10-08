<?php
class Edit extends CI_Controller{
        
public function state()
{
    $data = array();
        $wh['location_id'] = $this->uri->segment(3);
         $data['state_data']= $this->md->my_select('tbl_location','location_id,name',array('label'=>'state'));
         $err['name']= $this->input->post('state');
        if ($this->input->post('update'))
        {
            $this->form_validation->set_rules('state', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter state', 'regex_match' => 'Enter valid state'));
             
            if ($this->form_validation->run() == TRUE)
            {
              $in['name'] = $this->input->post('state');
             $in['parent']= '0';
             $in['label']= 'state';
             
             $rs = $this->md->my_update('tbl_location', $in,$wh);
                if($rs == 1)
               {
                    redirect('Manage-State');
               }

            }else
            {
                $data['err']="Something wrong";
            }

        }
        $data['state_edit']= $this->md->my_select('tbl_location','*',$wh);
        $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-state',$data);
}

public function city()
{
    $data = array();
        $wh['location_id'] = $this->uri->segment(3);
        $data['city_data']=$this->md->my_query("SELECT st.name as state,ct.* from tbl_location as st,tbl_location as ct where st.location_id = ct.parent AND st.label='state'");
         $data['state']= $this->md->my_select('tbl_location','location_id,name',array('label'=>'state'));
         
        if ($this->input->post('update'))
        {
            $this->form_validation->set_rules('city', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter state', 'regex_match' => 'Enter Valid Ctiy'));
            $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please enter state'));
             
            if ($this->form_validation->run() == TRUE)
            {
              $in['name'] = $this->input->post('city');
             $in['parent']= $this->input->post('state');
             $in['label']= 'city';
             
             $rs = $this->md->my_update('tbl_location', $in,$wh);
                if($rs == 1)
               {
                    redirect('Manage-City');
               }

            }else
            {
                $data['err']="Something wrong";
            }

        }
        $data['city_edit']= $this->md->my_select('tbl_location','*',$wh);
        $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-city',$data);
}
public function area() 
    {
        $data=array();
        $wh['location_id'] = $this->uri->segment(3);
         $data['area_data']=$this->md->my_query("SELECT st.name as state,ct.name as city ,ar.* from tbl_location as st,tbl_location as ct,tbl_location as ar where st.location_id = ct.parent AND ct.location_id = ar.parent");
         $data['state']= $this->md->my_select('tbl_location','*',array('label'=>'state'));
         $data['city']= $this->md->my_select('tbl_location','*',array('label'=>'city'));
         if($this->input->post('update'))
        {
             $this->form_validation->set_rules('state', ' ', 'required', array('required' => 'Please Select State'));
             $this->form_validation->set_rules('city', ' ', 'required', array('required' => 'Please Select City'));
             $this->form_validation->set_rules('area', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please enter area', 'regex_match' => 'Enter valid area'));
              $this->form_validation->set_rules('pincode', ' ', 'required|regex_match[/^[0-9]+$/]|exact_length[6]', array('required' => 'Please enter pincode', 'regex_match' => 'Enter valid pincode','exact_length'=>'Enter Valid Pincode'));
             
            if ($this->form_validation->run() == TRUE)
            {
                $in['name'] = $this->input->post('area');
                $in['parent']= $this->input->post('city');
                $in['label']= 'area';
                $in['pincode']=$this->input->post('pincode');

            
              $rs = $this->md->my_update('tbl_location', $in,$wh);
               if($rs == 1)
                {
                   redirect('Manage-Area');
                }
        }else
            {
            $data['err']="Something wrong";

            }
        }
        $data['area_edit']= $this->md->my_select('tbl_location','*',$wh);
        $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-area',$data);
    }

public function main_category() 
    {
         $data = array();
          $wh['category_id'] = $this->uri->segment(3);
         $data['main_category_data']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
        if ($this->input->post('update'))
        {
            $this->form_validation->set_rules('main_category', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter Category', 'regex_match' => 'Enter Valid Category'));
             
            if ($this->form_validation->run() == TRUE)
            {
             $in['category'] = $this->input->post('main_category');
             $in['parent']= '0';
             $in['label']= 'main';
             
             $rs = $this->md->my_update('tbl_category', $in,$wh);
         if($rs == 1)
        {
             redirect('Manage-Main-Category');
            
        }
        }
        else
        {
            $data['err']="Something wrong";
        }
        }
        $data['main_category_edit']= $this->md->my_select('tbl_category','*',$wh);
        $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-main_category',$data);
    }

public function sub_category() 
    {
         $data = array();
          $wh['category_id'] = $this->uri->segment(3);
         $data['main_category']= $this->md->my_select('tbl_category','*',array('label'=>'main'));
         $data['sub_category_data']=$this->md->my_query("SELECT mn.category as main,sb.* from tbl_category as mn,tbl_category as sb where mn.category_id = sb.parent AND mn.label='main'");
        if ($this->input->post('update'))
        {
            $this->form_validation->set_rules('main_category', ' ', 'required', array('required' => 'Please Select Category'));
             $this->form_validation->set_rules('sub_category', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter Categoey', 'regex_match' => 'Enter Valid Category'));
            if ($this->form_validation->run() == TRUE)
            {
             $in['category'] = $this->input->post('sub_category');
             $in['parent']= $this->input->post('main_category');
             $in['label']= 'sub';
             
             $rs = $this->md->my_update('tbl_category', $in,$wh);
         if($rs == 1)
        {
             redirect('Manage-Sub-Category');
            
        }
        }
        else
        {
            $data['err']="Something wrong";
        }
        }
        $data['sub_category_edit']= $this->md->my_select('tbl_category','*',$wh);
        $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-sub_category',$data);
    }
    
//    public function banner()
//    {
//         $data=array();
//         $wh['banner_id'] = $this->uri->segment(3);
//          $data['banner']= $this->md->my_select('tbl_banner','*');
//          $data['name']=substr($data['banner'][0]->path,24);
//
//        if($this->input->post('update'))
//        {
//             $this->form_validation->set_rules('title', ' ', 'required|regex_match[/^[a-zA-Z ]+$/]', array('required' => 'Please Enter Title','regex_match','Enter Valid Title'));
////              $this->form_validation->set_rules('photo', ' ', 'required', array('required' => 'Please Select Photo'));
//              
//             
//            if ($this->form_validation->run() == TRUE)
//            {
//                 $in['title'] = $this->input->post('title');
//
////                  
//                 $name=$data['name'];
//                 
//                  $config['file_name']=$name;
//                  $config['upload_path']='./admin-assets/img/banner/';
//                  $config['allowed_types']='jpg|png';
//                  $config['max_size']= 1024 * 4;
//                  $config['overwrite']= TRUE;
//
//                  $this->load->library('upload',$config);
//
//            //upload
//            if($this->upload->do_upload('photo'))
//            {
//               
//                $in['path']="admin-assets/img/banner/".$this->upload->data('file_name');
//             
//                $rs= $this->md->my_update('tbl_banner',$in,$wh);
//            
//                if($rs==1)
//                {
//                    redirect('Manage-Banner');
//
//                } else
//                {
//                    $data['error']= $this->upload->display_error();
//                }
//            }
//            
//            }else
//            {
//                $data['err']='Something went Wrong';
//            }
//            
//        }
//       $data['banner_edit']= $this->md->my_select('tbl_banner','*',$wh);
//       $where['admin_login_id']= $this->session->userdata('admin');
//        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
//        $this->load->view('admin/banner',$data);
//    }
    
    
    public function package()
    {
         $data=array();
          $wh['package_id'] = $this->uri->segment(3);
       $data['pack']= $this->md->my_select('tbl_package','*');
        if($this->input->post('update'))
        {
             $this->form_validation->set_rules('package_name', ' ', 'required', array('required' => 'Please enter Package Name'));
              $this->form_validation->set_rules('duration', ' ', 'required', array('required' => 'Please enter Duration'));
              $this->form_validation->set_rules('amt', ' ', 'required', array('required' => 'Please enter Amount'));
              $this->form_validation->set_rules('description', ' ', 'required', array('required' => 'Please enter Discription'));
             
            if ($this->form_validation->run() == TRUE)
            {
            $in['pack_name'] = $this->input->post('package_name');
              $in['duration']= $this->input->post('duration');
              $in['amount']= $this->input->post('amt');
              $in['description']= $this->input->post('description');
              $rs= $this->md->my_update('tbl_package',$in,$wh);
              
              if($rs==1)
              {
                  redirect('Manage-Package');
              }
            }
            else
            {
                $data['err']='Something went Wrong';
            }
         
        }
         $data['pack_edit']= $this->md->my_select('tbl_package','*',$wh);
        
         $where['admin_login_id']= $this->session->userdata('admin');
        $data['data'] = $this->md->my_select('tbl_admin_login', '*', $where);
        $this->load->view('admin/manage-package',$data);
    }
}