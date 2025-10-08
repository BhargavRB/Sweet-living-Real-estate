<!doctype html>
<html class=""> 
    <meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Dashboard || Sweet Living</title>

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
                            <h2>Dashboard</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container">
                            <!-- Page breadcrumb -->
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Dashboard</li>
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
                                <h3><span></span>Profile</h3>
                            </div><!-- Section Header /- -->
                            <!-- Agent List -->
                            <!-- Agent List /- -->

                            <div class="property-profile-block" > <form>
                                <div class="col-md-12 " >
                                    <center>
                                        <div >
                                       
                                            
                                            <h4 style="font-weight:bold;font-family: Times New Roman;">Profile Picture</h4 ><br>
                                            <img src="<?php
                                             echo base_url();
                                             if($data[0]->profile_pic)
                                            {
                                                echo $data[0]->profile_pic;
                                            
                                            }
                                            else
                                            {
                                               echo 'assets/images/usericon.png';
                                               
                                            }?>" class="avatarbox">
                                            <br>
                                            <br>
                                       
                                      
                                        <br><br>
                                       
                                    </div>
                                        </center>
                                    <div class="col-md-6" style="font-family: Times New Roman;">
                                        <div class="txt1">                                        
                                            <!--<input type="text" name="name"  check_control="alpha" placeholder="Enter Name">-->
                                            <h4 style="font-weight: bold;">Name :&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $data[0]->name;?></h4>
                                        </div>

                                        <div class="txt1 ">
                                           <h4 style="font-weight: bold;">Email :&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $data[0]->email;?> </h4>
                                        </div>
                                        <div class="txt1">
                                           
                                            <h4 style="font-weight: bold;">Mobile:&nbsp;&nbsp;&nbsp;<?php echo $data[0]->mobile;?> </h4>
                                        </div>
                                        <div class="txt1">
                                            <h4 style="font-weight: bold;">Gender:&nbsp;&nbsp;<?php if($data[0]->gender==""){echo 'Not Entered';}
                                           else{echo $data[0]->gender;}?> </h4>
                                        </div>
                                         <div class="txt1">
                                            <h4 style="font-weight: bold;">City:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php if($data[0]->location==""){echo 'Not Entered';}
                                           else{echo $data[0]->location;}?> </h4>
                                        </div>
                                            </div>
                                    <div class="col-md-6"style="font-family: Times New Roman;">
                                       
                                         <div class="txt1">
                                             <h4 style="font-weight: bold;">Date Of Birth:&nbsp;<?php if($data[0]->dob=="0000-00-00")
                                              {
                                                 echo 'Not Entered' ;
                                              }else
                                              { echo date('d:m:Y',strtotime($data[0]->dob));
                                              }?> </h4>

                                        </div>
                                        
                                        <div class="txt1">
                                            <h4 style="font-weight: bold;">Last Login:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo date('d:m:Y  h:i:s',strtotime($data[0]->lastlogin));?> </h4>
                                           
                                        </div>
                                        <div class="txt1">
                                            <h4 style="font-weight: bold;">Status: <?php  if($data[0]->status=1)
                                            {
                                                echo '<b style="color:#79b445;margin-left:16%;">Active</b>';
                                            }?> </h4>
                                           
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                        <a href="<?php echo base_url('Edit-Profile');?>" class="dfltbtn" style="text-decoration: none">Edit Profile</a>                                   
                                    
                                    </div>
                                     
                                </div>
<!--                                <div class="col-md-4 ">
                                    <h4 style="margin-left:10px;">Your Profile Photo</h4>

                                    <div >
                                        <center>
                                            
                                            <label style="margin-left:10px">Profile Picture</label><br><br>
                                            <img src="<?php
                                             echo base_url();
                                             if($data[0]->profile_pic)
                                            {
                                                echo $data[0]->profile_pic;
                                            
                                            }
                                            else
                                            {
                                               echo 'assets/images/usericon.png';
                                               
                                            }?>" class="avatarbox">
                                            <br>
                                            <br>
                                        </center>
                                      
                                        <br><br>
                                       </form>
                                    </div>
                                </div>-->
                            </div>
                        </div>

                        <?php
                        $this->load->view('sidebar');
                        ?><!-- col-md-3 /- -->
                    </div><!-- container fluid /- -->
                </div><!-- container /- -->
            </div><!-- Agent Detail Page /- -->
        </div><!-- Page Content -->
<!--        <div class="my-alert animated bounceInUp">
            <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
            <b>This is Success alert
            </b>
        </div>
        <div class="my-alert2 animated bounceInUp">
            <i class="fa fa-warning"></i>&nbsp;&nbsp;
            <b>This is fail alert... 
            </b>
        </div>-->
        <!-- Footer Section -->
        <?php $this->load->view('footer'); ?><!-- Footer Section -->

        <!-- jQuery Include -->
        <?php $this->load->view('footerscript'); ?>
        <script>
//            function readURL(input) {
//                if (input.files && input.files[0]) {
//                    var reader = new FileReader();
//
//                    reader.onload = function (e) {
//                        $('#showimg').attr('src', e.target.result);
//                    }
//
//                    reader.readAsDataURL(input.files[0]);
//                }
//            }
//
//            $("#imginp").change(function () {
//                readURL(this);
//            });
//            //
//            

        </script>
    </body>


</html>