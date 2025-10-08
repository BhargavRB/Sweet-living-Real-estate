<!doctype html>
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Contact Us || Sweet Living</title>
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
               
                <img src="<?php echo base_url(); ?>assets/images/banner/contact.jpg" alt="banner" class="mapping">
                <!--<div class="mapping"></div>-->
                <!-- Banner Inner -->
                <div class="page-title slideimage">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Contact</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container ">
                            
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Contact Us</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->

            <!-- contact-detail -->
            <div id="contact-detail" class="contact-detail">
                <div class="container">
                    <!-- contact-address-section -->
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="contact-logo-box">
                            <img src="<?php echo base_url(); ?>assets/images/logo.png" alt="logo" width="" style="" >						
                        </div>	
                        <div class="contact-address" >
                            <p>
                                <i class="fa fa-map-marker"></i>
                                <span>416, Angel Square, Behind Royal Square, Near Anand Petrol Pump, VIP Circle, Utran, Surat - 394105.</span>
                            </p>
                            <p>
                                <i class="fa fa-phone"></i>
                                <span> +91 75675 80754</span>
                            </p>
                            <p>
                                <i class="fa fa-mobile"></i>
                                <span> 0261 2496478</span>
                            </p>
                            <p>
                                <i class="fa fa-print"></i>
                                <span> 305 555 4555</span>
                            </p>
                            <p>
                                <i class="fa fa-envelope-o"></i>
                                <a title="mailto" href="mailto:sweetliving2288@gmail.com" style="text-decoration: none;">sweetliving2288@gmail.com</a>
                            </p>
                        </div>
                        <ul class="contact-social-icon">
                            <li><a href="<?php echo base_url(); ?>https://www.facebook.com/" target="_new"><i class="fa fa-facebook socialicon1"></i></a></li>
                            <li><a href="<?php echo base_url(); ?>https://in.pinterest.com/" target="_new"><i class="fa fa-pinterest socialicon1"></i></a></li>
                            <li><a href="<?php echo base_url(); ?>https://twitter.com/login?lang=en" target="_new"><i class="fa fa-twitter socialicon1"></i></a></li>
                            <li><a href="<?php echo base_url(); ?>https://in.linkedin.com/" target="_new"><i class="fa fa-linkedin socialicon1"></i></a></li>
                            <li><a href="<?php echo base_url(); ?>https://www.instagram.com/sweetliving228/" target="_new"><i class="fa fa-instagram socialicon1"></i></a></li>

                        </ul>
                    </div><!---contact-address-section/- -->
                    <!-- contact-feedback-form-section -->
                    <div class="col-md-9 col-sm-6 col-xs-12" style="">
                        <div class="contact-feedback-form">
                            <h3>Send us a message</h3>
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
                            ?>" />
                                    <div class="er"><?php echo form_error('email');?></div>
                                </div>
                                <div class="col-md-6 col-xs-12 txt1">
                                    <input type="text"  name="contact" placeholder="Contact Number" value="<?php 
                                if(!isset($success) && set_value('contact'))
                                {
                                echo set_value('contact');
                                }
                            ?>"/>
                                <div class="er"><?php echo form_error('contact');?></div>
                                </div>
                                <div class="col-md-6 col-xs-12 txt1">
                                    <input type="text"  name="subject" placeholder="Subject" value="<?php 
                                if(!isset($success) && set_value('subject'))
                                {
                                echo set_value('subject');
                                }
                            ?>"/>
                                <div class="er"><?php echo form_error('subject');?></div>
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
                                <div class=" col-xs-12 ">
                                    <button type="submit" name="submit"  value="Submit" class="btn dfltbtn">Send</button>
                                </div>
<!--                                <div class="col-md-12 col-sm-12">
                                    <div id="alert-msg" class="alert-msg"></div>
                                </div>-->
                            </form>
                        </div>						
                    </div><!-- contact-feedback /- -->

                    <div class="contact-address row-border">
                        <div class="col-md-4 col-sm-4 p_l_z">
                            <h3>Office Address 1</h3>
                            <p>
                                <i class="fa fa-map-marker"></i>
                                <span>416, Angel Square, Behind Royal Square, Near Anand Petrol Pump, VIP Circle, Utran, Surat - 394105.</span>
                            </p>
                            <p>
                               
                                    <i class="fa fa-phone"></i>
                                    <span > +91 75676 80754</span>
                               
                            </p>
                            <p>
                                <i class="fa fa-print"></i>
                                <span> 305 555 4555</span>
                            </p>
                            <p>
                                <i class="fa fa-envelope-o"></i>
                                <a title="mailto" href="mailto:sweetliving2288@gmail.com" style="text-decoration: none;">sweetliving2288@gmail.com</a>
                            </p>
                        </div>

                        <div class="col-md-4 col-sm-4 p_l_z">
                            <h3>Office Address 2</h3>
                            <p>
                                <i class="fa fa-map-marker"></i>
                                <span>06 A, Royal Square,behind Angle square, Near Anand Petrol Pump, VIP Circle, Utran, Surat - 394105.</span>
                            </p>
                            <p>
                                
                                    <i class="fa fa-phone"></i>
                                    <span > +91 63548 18991</span>
                             

                            </p>
                            <p>
                                <i class="fa fa-print"></i>
                                <span> 305 555 4555</span>
                            </p>
                            <p>
                                <i class="fa fa-envelope-o"></i>
                                <a title="mailto" href="mailto:sweetliving2288@gmail.com" style="text-decoration: none;">sweetliving2288@gmail.com</a>
                            </p>
                        </div>

                        <div class="col-md-4 col-sm-4">
                            <h3>Office Address 3</h3>
                            <p>
                                <i class="fa fa-map-marker"></i>
                                <span>Sutex Bank College of Computer Applications & Science,Dilip Nagar, Amroli, Surat, Gujarat-394107</span>
                            </p>
                            <p>
                                
                                    <i class="fa fa-phone"></i>
                                    <span >+91 82002 20082</span>
                                

                            </p>
                            <p>
                                <i class="fa fa-print"></i>
                                <span> 305 555 4555</span>
                            </p>
                            <p>
                                <i class="fa fa-envelope-o"></i>
                                <a title="mailto" href="mailto:sweetliving2288@gmail.com" style="text-decoration: none;">sweetliving2288@gmail.com</a>
                            </p>
                        </div>
                    </div>
                </div><!-- container /- -->
            </div><!-- contact-detail /- -->
            <!-- contact-address-group-section/- -->
        </div><!-- Page Content -->

        <!-- Footer Section -->

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.9424094431747!2d72.86207421441077!3d21.234132186112525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f1a6f801b9f%3A0xf9141eda48610fdb!2sNova%20One%20Click%20Solution!5e0!3m2!1sen!2sin!4v1576306810063!5m2!1sen!2sin" class="footermap" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>

        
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