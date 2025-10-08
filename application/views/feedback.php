<!doctype html>
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>FeedBack || Sweet Living</title>
        <?php
        $this->load->view('head');
        ?>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->
        <?php
        $this->load->view('header');
        ?>
        <!-- Page Content -->
        <div class="page-content ">
            <!-- Banner Section -->
            <div id="page-banner-section" class="page-banner-section container-fluid p_z ">
                <!--<img src="<?php echo base_url(); ?>assets/images/aa-listing/banner.jpg" alt="banner">-->
                <img class="mapping" src="<?php echo base_url(); ?>assets/images/banner/feedback.jpg">
                <!-- Banner Inner -->
                <div class="page-title slideimage">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Feedback</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container ">
                            
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Feedback</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->

            <!-- contact-detail -->
            <div id="contact-detail" class="contact-detail">
                <div class="container">
                    <!-- contact-address-section -->
                    <!---contact-address-section/- -->
                    <!-- contact-feedback-form-section -->
                    <div class="col-md-12 col-sm-6 col-xs-12">
                        <div class="contact-feedback-form">
                            <h3>Send us a feedback</h3>
                            <form method="post">
                                <div class="col-md-6 col-xs-12 txt1">
                                    <input type="text"  name="name" placeholder="Your Name" value="<?php 
                                if(!isset($success) && set_value('name'))
                                {
                                echo set_value('name');
                                }
                            ?>"/>
                                    <div class="er"><?php echo form_error('name');?></div>
                                </div>
                                <div class="col-md-6 col-xs-12 txt1">
                                    <input type="email"  name="email" placeholder="Your Email ID" value="<?php 
                                if(!isset($success) && set_value('email'))
                                {
                                echo set_value('email');
                                }
                            ?>"/>
                                    <div class="er"><?php echo form_error('email');?></div>
                                </div>
                                
                                <div class="col-md-12 col-xs-12 txt1" >
                                    <textarea rows="3"  name="message" placeholder="Message" ><?php 
                                if(!isset($success) && set_value('message'))
                                {
                                echo set_value('message');
                                }
                            ?></textarea>
                                    <div class="er"><?php echo form_error('message');?></div>
                                </div>
                                <div class="col-md-12 col-xs-12 ">
                                     <button type="submit" name="submit"  value="Submit" class="btn dfltbtn">Send Feedback</button>
                                </div>
<!--                                <div class="col-md-12 col-sm-12">
                                    <div id="alert-msg" class="alert-msg"></div>
                                </div>-->
                            </form>
                        </div>						
                    </div><!-- contact-feedback /- -->

                    
                </div><!-- container /- -->
            </div><!-- contact-detail /- -->
            <!-- contact-address-group-section/- -->
        </div><!-- Page Content -->

        <!-- Footer Section -->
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

        <?php
        $this->load->view('footer');
        $this->load->view('footerscript');
        ?>

    </body>

</html>