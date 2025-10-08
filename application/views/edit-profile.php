<!doctype html>
<html class=""> 
    <meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Edit Profile || Sweet Living</title>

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
                <img src="<?php echo base_url(); ?>assets/images/banner/feedback.jpg" alt="banner" class="mapping">
                <!-- Banner Inner -->
                <div class="page-title">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Edit Profile</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container">
                            <!-- Page breadcrumb -->
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Edit profile</li>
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
                                <h3><span>edit</span>profile</h3>
                            </div><!-- Section Header /- -->
                            <!-- Agent List -->
                            <!-- Agent List /- -->

                            <div class="property-profile-block" > 
                                
                                <form method="post" >
                                <div class="col-md-7">
                                   

                                        <div class="txt1">                                        
                                            <input type="text" name="name"  check_control="alpha" placeholder="Enter Name" value="<?php 
                                            if(!isset($success) && set_value('name'))
                                            {
                                            echo set_value('name');
                                            }
                                            else
                                            {
                                                echo $editdata[0]->name;
                                            }
                                        ?>">
                                                    </div>
                                         <div class="er"><?php echo form_error('name');?></div>
                                        <div class="txt1 ">
                                            <input type="text" name="email" check_control="email" placeholder="Enter Email" value="<?php 
                                            if(!isset($success) && set_value('email'))
                                            {
                                            echo set_value('email');
                                            }
                                            else
                                            {
                                                echo $editdata[0]->email;
                                            }
                                        ?>">
                                        </div>
                                          <div class="er"><?php echo form_error('email');
                                          if(isset($email_err))
                                          {
                                              echo "<p>".$email_err."</p>";
                                          }?></div>
                                        <div class="txt1">
                                            <input type="text" name="mobile" check_control="number" placeholder="Enter Mobile No" value="<?php 
                                            if(!isset($success) && set_value('mobile'))
                                            {
                                            echo set_value('mobile');
                                            }
                                            else
                                            {
                                                echo $editdata[0]->mobile;
                                            }
                                        ?>">

                                        </div>
                                           <div class="er"><?php echo form_error('mobile');?></div>
                                        <div class="">
                                            <label>Gender</label><br><br>
                                            <label><input type="radio" name="gender" value="Male" style="zoom: 1.2;" <?php 
                                            if(!isset($success) && set_radio('gender','Male'))
                                            {
                                                echo set_radio('gender','Male');
                                            }
                                            else
                                            {
                                                if($editdata[0]->gender=='Male')
                                                {
                                                    echo 'checked';
                                                }
                                            }
                                            ?>>&nbsp;&nbsp;Male&nbsp;&nbsp;</label>
                                            <label> <input type="radio" name="gender" value="Female" style="zoom: 1.2;" <?php 
                                            if(!isset($success) && set_radio('gender','Female'))
                                            {
                                                echo set_radio('gender','Female');
                                            }
                                            else
                                            {
                                                if($editdata[0]->gender=='Female')
                                                {
                                                    echo 'checked';
                                                }
                                            }
                                            ?>>&nbsp;&nbsp;Female</label>
                                        </div>
                                            <div class="er"><?php echo form_error('gender');?></div>
                                        <br>
                                         <div class="txt1">
                                             <label>Date of Birth</label><br>
                                             <input type="date" name="dob"  value="<?php 
                                            if(!isset($success) && set_value('dob'))
                                            {
                                            echo set_value('dob');
                                            }
                                            else
                                            {
                                                echo $editdata[0]->dob;
                                            }
                                        ?>">

                                        </div>
                                         <div class="er"><?php echo form_error('dob');?></div>
                                        <br>
                                        <div class="txt1">
                                            <label>Location</label><br>
                                            <input type="text" name="city"  placeholder="Enter City"  value="<?php 
                                            if(!isset($success) && set_value('city'))
                                            {
                                            echo set_value('city');
                                            }
                                            else
                                            {
                                                echo $editdata[0]->location;
                                            }
                                        ?>">
                                        </div>
                                        <div class="er"><?php echo form_error('city');?></div>
                                        <div class="">

                                            <input type="submit"  value="Update" name="update" class="btn dfltbtn">
                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="reset" name="reset" value="Clear" class="btn rst" style="border-radius:0px;border: 1px solid gray" >
                                        </div>

                                
                                </div>
                                    </form>
                                    <form enctype="multipart/form-data" method="post">
                                <div class="col-md-4 ">
                                    <!--<h4 style="margin-left:10px;">Your Profile Photo</h4>-->

                                    <div >
                                        <center>
                                            
                                            <label style="margin-left:10px">Profile Picture</label><br><br>
                                            <img id="showimg" name="profile" src="<?php
                                             echo base_url();
                                             if($editdata[0]->profile_pic)
                                            {
                                                echo $editdata[0]->profile_pic;
                                            
                                            }
                                            else
                                            {
                                               echo 'assets/images/usericon.png';
                                               
                                            }?>" class="avatarbox" >
                                          
                                            <br>
                                            <br>
                                        </center>
                                        <input type="file" name="pro_pic" accept="image/*" id="imginp" class="btn">
                                        <br><br>
                                        <input type="submit"  value="Update Photo" name="updatephoto" class="btn dfltbtn">
                                        <?php if(isset($error))
                                        {
                                            $error;
                                        }?>
                                        
                                       
                                    </div>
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
        <?php
                 if(isset($err)){?>
                <div class="my-alert2 animated bounceInUp">
                    <i class="fa fa-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div>
        <!-- Footer Section -->
        <?php $this->load->view('footer'); ?><!-- Footer Section -->

        <!-- jQuery Include -->
        <?php $this->load->view('footerscript'); ?>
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
            //
            

        </script>
    </body>


</html>