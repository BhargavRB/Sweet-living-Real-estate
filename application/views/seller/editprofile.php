<!DOCTYPE html>
<html lang="en">



    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Seller Edit Profile || Sweet Living</title>
        <?php
        $this->load->view('seller/head');
        ?>
        <!-- Favicon -->

    </head>

    <body>
        <div class="app">
            <div class="layout">
                <!-- Header START -->
                <?php
                $this->load->view('seller/header');
             
                ?>
                <!-- Header END -->

                <!-- Side Nav START -->
                <?php
                $this->load->view('seller/sidebar');
                ?>
                <!-- Side Nav END -->

                <!-- Page Container START -->
                <div class="page-container">

                    <div class="main-content">
                        <div class="page-header">
                            <!--                        <h2 class="header-title">Change Password</h2>-->

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                   
                                    <div class="card-header">
                                        <h4 class="card-title">Edit Profile</h4>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" enctype="multipart/form-data">
                                        <div class="media align-items-center">
                                            <div class="avatar avatar-image  m-h-10 m-r-15" style="height: 130px; width: 130px">
                                             <img id="showimg"  alt="no pic" src="<?php
                                             echo base_url();
                                             if($editdata[0]->profile_pic)
                                            {
                                                echo $editdata[0]->profile_pic;
                                            
                                            }
                                            else
                                            {
                                               echo 'seller-assets/images/usericon.png';
                                               
                                            }?>" >
                                            </div>
                                            <div class="m-l-20 m-r-20">
                                                <h5 class="m-b-5 font-size-18">Change Avatar</h5>
                                                <p class="opacity-07 font-size-13 m-b-0">
<!--                                                    Recommended Dimensions: <br>
                                                    120x120 Max fil size: 5MB-->
                                                </p>
                                            </div>
                                            <div>
                                                <input type="file" name="pro_pic" id="imginp" class="btn btn-tone btn-primary">
                                                 <input type="submit" value="Update Photo" name="updatephoto" class="btn  btn-primary">
                                            </div>
                                        </div>
                                            </form>
                                         <form method="post">
                                        <hr class="m-v-25">
                                       
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label class="font-weight-semibold" for="userName">Company Name:</label>
                                                    <input type="text" name="name" class="form-control" id="userName" placeholder="Enter Company Name" value="<?php 
                                                    if(!isset($success) && set_value('name'))
                                                    {
                                                    echo set_value('name');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->company_name;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('name'); ?></div>
                                                </div>

                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label class="font-weight-semibold" for="email">Email:</label>
                                                    <input type="email" name="email" class="form-control" id="email" placeholder=" Enter email" value="<?php 
                                                    if(!isset($success) && set_value('email'))
                                                    {
                                                    echo set_value('email');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->email;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('email'); ?></div>
                                                </div>

                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Contact No</label>
                                                    <input type="text" name="mobile" class="form-control"  placeholder="Enetr Contact no" value="<?php 
                                                    if(!isset($success) && set_value('mobile'))
                                                    {
                                                    echo set_value('mobile');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->contact_no;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('mobile'); ?></div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Pincode</label>
                                                    <input type="text" name="pincode" class="form-control"  placeholder="Enter Pincode" value="<?php 
                                                    if(!isset($success) && set_value('pincode'))
                                                    {
                                                    echo set_value('pincode');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->pincode;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('pincode'); ?></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label class="font-weight-semibold" >Address</label>
                                                    <textarea class="form-control " name="address" rows="3"  placeholder="Enter Address" ><?php 
                                                    if(!isset($success) && set_value('address'))
                                                    {
                                                    echo set_value('address');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->address;
                                                    }
                                                ?></textarea>
                                                    <div class="er"><?php echo form_error('address'); ?></div>
                                                </div>

                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >State</label>
                                                    <select name="state" class="form-control" onchange="set_combo('city',this.value);" id="state">
                                                       <option value="">
                                                           Select State
                                                       </option>
                                                       <?php foreach ($state as $data)
                                                       {?>
                                                       <option value="<?php echo $data->location_id;?>" <?php
                                                       if (!isset($success) && set_select('state',$data->location_id))
                                                        {
                                                            echo set_select('state',$data->location_id);
                                                        }
                                                        else
                                                        {
                                                            $cityrecord=$this->md->my_select("tbl_location","*",array('location_id'=>$area_edit[0]->parent));
                                                            if($cityrecord[0]->parent == $data->location_id)
                                                            {
                                                                echo 'selected';
                                                            }
                                                        }?>>
                                                        <?php echo $data->name; ?></option>
                                                       <?php }?>
                                                    </select>
                                                   <div class="er"><?php echo form_error('state'); ?></div>

                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >City</label>
                                                    <select name="city" class="form-control" onchange="set_combo('area',this.value);" id="city">
                                                        <option value="" >Select City</option>
                                                        <?php
                                                       $wh['location_id']=$area_edit[0]->parent;
                                                       $wh['label']='city';
                                                       $ct=$this->md->my_select('tbl_location','*',$wh);
                                                       foreach ($ct as $city)
                                                       {
                                                           ?>
                                                         <option value="<?php echo $city->location_id;?>" <?php 
                                                         if (!isset($success) && $this->input->post('state'))
                                                        {
                                                            echo set_select('city',$data->location_id);
                                                        } else
                                                        {
                                                            if($area_edit[0]->parent==$city->location_id)
                                                            {
                                                                echo 'selected';   
                                                            }
                                                        }
                                                        ?>><?php echo $city->name;?></option>
                                                       <?php
                                                       }?>
                                                        
                                                        
                                                    </select>
                                                    <div class="er"><?php echo form_error('city'); ?></div>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Area</label>
                                                     <select name="area" class="form-control"  id="area">
                                                        <option selected="" disabled="" value="">Select area</option>
                                                        <?php
                                                       $wh['location_id']=$area_edit[0]->location_id;
                                                       $wh['label']='area';
                                                       $ar=$this->md->my_select('tbl_location','*',$wh);
                                                       foreach ($ar as $area)
                                                       {
                                                           ?>
                                                         <option value="<?php echo $area->location_id;?>" <?php 
                                                         if (!isset($success) && $this->input->post('city'))
                                                        {
                                                            echo set_select('area',$data->location_id);
                                                        } else
                                                        {
                                                            if($area->location_id)
                                                            {
                                                                echo 'selected';   
                                                            }
                                                        }
                                                        ?>><?php echo $area->name;?></option> 
                                                       <?php
                                                       }?>
                                                    </select>
                                                   <div class="er"><?php echo form_error('area'); ?></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Pan No</label>
                                                    <input type="text" name="pan_no" class="form-control"  placeholder="Enter Pan no" value="<?php 
                                                    if(!isset($success) && set_value('pan_no'))
                                                    {
                                                    echo set_value('pan_no');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->pan;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('pan_no'); ?></div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Tin/Vat No</label>
                                                    <input type="text"  name="tinvat_no" class="form-control"  placeholder="Enter tin/vat no" value="<?php 
                                                    if(!isset($success) && set_value('tinvat_no'))
                                                    {
                                                    echo set_value('tinvat_no');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->tin_vat_no;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('tinvat_no'); ?></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Bank Benificiary Name</label>
                                                    <input type="text" name="bank_bname" class="form-control"  placeholder="Enter A/C Name" value="<?php 
                                                    if(!isset($success) && set_value('bank_bname'))
                                                    {
                                                    echo set_value('bank_bname');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->bank_banificiary_name;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('bank_name'); ?></div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >IFSC Code</label>
                                                    <input type="text" name="ifsc_code" class="form-control"  placeholder=" Enter IFSC code" value="<?php 
                                                    if(!isset($success) && set_value('ifsc_code'))
                                                    {
                                                    echo set_value('ifsc_code');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->ifsc_code;
                                                    }
                                                ?>" >
                                                    <div class="er"><?php echo form_error('ifsc_code'); ?></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label class="font-weight-semibold" >Bank Name</label>
                                                    <input type="text" name="bank_name" class="form-control"  placeholder="Enter Bank Name" value="<?php 
                                                    if(!isset($success) && set_value('bank_name'))
                                                    {
                                                    echo set_value('bank_name');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->bank_name;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('bank_name'); ?></div>
                                                </div>

                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Branch Name</label>
                                                    <input type="text" name="branch_name" class="form-control"  placeholder="Enter Branch Name" value="<?php 
                                                    if(!isset($success) && set_value('branch_name'))
                                                    {
                                                    echo set_value('branch_name');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->branch_name;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('branch_name'); ?></div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >A/C No</label>
                                                    <input type="text" name="ac_no" class="form-control"  placeholder="Enter A/C No" value="<?php 
                                                    if(!isset($success) && set_value('ac_no'))
                                                    {
                                                    echo set_value('ac_no');
                                                    }
                                                    else
                                                    {
                                                        echo $editdata[0]->account_no;
                                                    }
                                                ?>">
                                                    <div class="er"><?php echo form_error('ac_no'); ?></div>
                                                </div>
                                            </div>
                                            <div>
                                                <input type="submit" value="Update Profile" name="update" class="btn  btn-primary">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="reset" value="Clear" class="btn  btn-default">

                                            </div>
                                        </form>
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>






                    </div>
                    <!-- Content Wrapper START -->

                    <!-- Content Wrapper END -->
                    <!--Alert-->
                <?php
                      
                           if(isset($success))
                           {?>
                            <div class="my-alert animated bounceInUp">
                             <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
                            <b>
                          <?php echo $success;
                           
                           }
                           ?>
                            </b>
                </div>
                <?php if(isset($err)){?>
                <div class="my-alert2 animated bounceInUp">
                    <i class="anticon anticon-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div>
                    <!-- Footer START -->
                    <?php
                    $this->load->view('seller/footer');
                    ?>
                    <!-- Footer END -->

                </div>
                <!-- Page Container END -->

                <!-- Search Start-->

                <!-- Search End-->

                <!-- Quick View START -->

                <!-- Quick View END -->
            </div>
        </div>

        <?php
        $this->load->view('seller/footerscript');
        ?>
        <!-- Core Vendors JS -->
        <script>
            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#showimg').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#imginp").change(function () {
                readURL(this);
            });
        </script>
    </body>


</html>