<!doctype html>
<!--Visitor Side-->
<html class=""> 
    <meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Change Password|| Sweet Living</title>

        <?php $this->load->view('head'); ?>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->
        <?php
        $this->load->view('header');
        ?><!-- Header Section /- -->
        <!-- Page Content -->
        <div class="page-content">
            <!-- Banner Section -->
            <div id="page-banner-section" class="page-banner-section container-fluid p_z">
                <img src="<?php echo base_url(); ?>assets/images/banner/banner2.jpg" alt="banner" class="mapping"> 
                <!-- Banner Inner -->
                <div class="page-title">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Change Password</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container">
                            <!-- Page breadcrumb -->
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Change Password</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->

            <!-- Property Detail Page -->
            <div class="agent-listing">
                <!-- container -->
                <div class="container">
                    <!-- container fluid -->
                    <div class="container-fluid p_z">
                        <!-- col-md-9 -->

                        <div class="col-md-9 col-sm-6 p_l_z">
                            <!-- Section Header -->
                            <div class="section-header">
                                <h3><span>Change</span>Password</h3>
                            </div><!-- Section Header /- -->
                            <!-- Agent List -->
                            <!-- Agent List /- -->
                            <div class="property-profile-block" >
                                <form class="form-group" method="post">
                                    
                                    <div class="txt1 col-md-8 input-group">
<!--                                        <label>Current Password</label>-->
                                        <input type="password" name="cur_pass" class="" id="" showpass placeholder="Enter Current Password" value="<?php 
                                        if(!isset($success) && set_value('cur_pass'))
                                        {
                                             echo set_value('cur_pass');
                                                            }
                                        ?>">
                                        <span class="input-group-addon input-icon1"><i class="fa fa-eye-slash" title="Show Password" passbtn ></i></span>
                                    </div>
                                    <div class="er"><?php echo form_error('cur_pass');
                                    if(isset($pass_err))
                                    {echo "<p>".$pass_err."</p>";}?></div>
                                    
                                    <div class="txt1 col-md-8 input-group">
<!--                                        <label>New Password</label>-->
                                        <input type="password" name="new_pass" placeholder="Enter New Password" showpass1 value="<?php 
                                        if(!isset($success) && set_value('new_pass'))
                                        {
                                             echo set_value('new_pass');
                                                            }
                                        ?>">
                                        <span class="input-group-addon input-icon1" ><i class="fa fa-eye-slash"title="Show Password" passbtn1 ></i></span>
                                    </div>
                                    <div class="er"><?php echo form_error('new_pass');
                                    if(isset($new_err))
                                    {echo "<p>".$new_err."</p>";}?></div>
                                    
                                    <div class="txt1 col-md-8 input-group">
<!--                                        <label>Confirm Password</label>-->
                                        <input type="password"name="conf_pass" placeholder="Enter Confirm Password" showpass2>
                                        <span class="input-group-addon input-icon1" ><i class="fa fa-eye-slash" title="Show Password" passbtn2></i></span>   
                                    </div>
                                    <div class="er"><?php echo form_error('conf_pass');?></div>
                                    
                                    
                                    <div class="col-md-8">
                                        <br>
                                        <input type="submit" name="submit" value="Submit"  class=" btn dfltbtn ">
                                        &nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="reset"  value="Clear" class="btn rst" style="border-radius: 0px; border: 1px solid gray">
                                    </div>
                                    
                                    
                                    
                                </form>
                            </div>
                        </div>

                        <?php
                                $this->load->view('sidebar');
                        ?><!-- col-md-3 /- -->
                    </div><!-- container fluid /- -->
                </div><!-- container /- -->
            </div><!-- Agent Detail Page /- -->
        </div><!-- Page Content -->
        <!--Alert-->
       <?php if($this->input->post('submit'))
                { 
                      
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
                    <i class="fa fa-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div><?php }?>

        <!-- Footer Section -->
        <?php $this->load->view('footer'); ?><!-- Footer Section -->

        <!-- jQuery Include -->
        <?php $this->load->view('footerscript'); ?>
         
    </body>


</html>