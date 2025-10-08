<?php
class Backend extends CI_Controller
{
 public function city()
    {
        $id= $this->input->post('id');
        $wh['parent']=$id;
        $city= $this->md->my_select('tbl_location','*',$wh);
        
        echo '<option value="">Select City</option>';
        foreach ($city as $data)
        {?>
        <option value="<?php echo $data->location_id; ?>"  ><?php echo $data->name; ?></option>
        <?php
        }
   
    }
    
    public function area()
    {
        $id= $this->input->post('id');
        $wh['parent']=$id;
        $area= $this->md->my_select('tbl_location','*',$wh);
        
        echo '<option value="">Select Area</option>';
        foreach ($area as $data)
        {?>
        <option value="<?php echo $data->location_id; ?>" ><?php echo $data->name; ?></option>
        <?php
        }
   
    }
    
    public function sub_category()
    {
        $id= $this->input->post('id');
       
        
        $wh['parent']=$id;
        $sub_category= $this->md->my_select('tbl_category','*',$wh);
        
        echo '<option value="">Select Category</option>';
        foreach ($sub_category as $data)
        {?>
        <option value="<?php echo $data->category_id; ?>" ><?php echo $data->category; ?></option>
        <?php
        }
   
    }
    
    
     public function add_subscriber()
    {
        $email= $this->input->post('email');
        
        $count= $this->md->my_query("SELECT COUNT(*) AS c FROM `tbl_subscriber` WHERE `email` = '".$email."'")[0]->c;
        
        if($count==0)
        {
            $in['email']=$email;
            $result= $this->md->my_insert('tbl_subscriber',$in);
            echo $result;
        }
         else 
        {
             echo 2;
        }
    }
    
    
}