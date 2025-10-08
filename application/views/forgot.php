<!doctype html>
<!--Visitor Side-->
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content=""> 
        <title>Forgot Password || Sweet Living </title>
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
        <div class="page-content" > 
            <!-- Banner Section -->
            <div id="page-banner-section" class="page-banner-section container-fluid p_z">
                <img src="<?php echo base_url(); ?>assets/images/banner/contact.jpg" alt="banner" class="mapping">
                <!-- Banner Inner -->
                <div class="page-title">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>FORGOT PASSWORD</h2>
                        </div>
                    </div>

                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->
            <div id="rent-and-sale-section2" class="rent-and-sale-section2 container-fluid p_z">
                <!-- col-md-6 -->
                <div class="col-md-5 col-sm-5 p_z rent-left">
                    <img src="<?php echo base_url(); ?>assets/images/rent-sale/rent-bg.jpg" alt="rent" />
                </div><!-- col-md-6 /- -->
                <!-- col-md-6 -->
                <div class="col-md-7 col-sm-7 p_z sale-right">
                    <img src="<?php echo base_url(); ?>assets/images/rent-sale/sale-bg.jpg" alt="sale" />
                </div><!-- col-md-6 /- -->

                <!-- Rent And Sale -->
                <div class="rent-and-sale">
                    <!-- container -->
                    <div class="container">
                        <div id="rent-and-sale-one-row" class="rent-and-sale-one-row">

                            <div class="item">
                                <!-- col-md-5 -->
                                <div class="col-md-5 col-sm-5">
                                    <div>
                                        <div class="section-line ">

                                            <p>Let's Help</p>
                                        </div>
                                    </div>
                                    <div class="col-md-7 logtext">
                                        <p>Enter your personal details to help you.</p>
                                    </div>


                                </div><!-- col-md-5 -->
                                <div class="col-md-2 col-sm-2"></div>
                                <!-- col-md-5 -->
                                <div class="col-md-5 col-sm-5">
                                    <div class="col-md-12 p_l_z">
                                        <div class="section-header">


                                            <h3 >Forgot Password</h3>
                                            </div>
                                            <br>
                                            <div class="property-profile-block"style="border-radius: 20px;">
                                                
                                                <form method="post">
                                                    <div >


                                                        <div >

                                                            <div class="txt1">
                                                               
                                                                <!--<label>Name</label>-->
                                                                <input type="email" name="email" check_control="email"  placeholder="Enter Email"  value="<?php
                                                            if(!isset($success) && set_value('email'))
                                                            {
                                                                echo set_value('email');
                                                            }?>">
                                                                 <div class="er"><?php echo form_error('email');?></div>
                                                                <br>

                                                            </div>
                                                            <br>

                                                        </div>
                                                        <div class="form-group pad10">
                                                            <input type="submit" value="Submit" name="submit" class="btn float-right dfltbtn">

                                                        </div>
                                                
                                                <div class="card-footer input-group" >
                                                    <a href="<?php echo base_url(); ?>Login" class="loglink">Back To Login  </a>
                                                </div>
                                            </div></form>

                                        
                                    </div>
                                </div>                




                            </div>
                        </div>

                    </div><!-- col-md-5 -->
                </div><!-- item /- -->
            </div><!-- rent-and-sale-one-row /- -->
        </div><!-- container /- -->
    </div><!-- Rent And Sale /- -->
</div><!-- Property Rent And Sale Section /- -->
<?php
        if ($this->input->post('submit')) {

            if (isset($success)) {
                ?>
                <div class="my-alert animated bounceInUp">
                    <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
                    <b>
                        <?php
                        echo $success;
                    }
                    ?>
                </b>
            </div>
            <?php if (isset($err)) { ?>
                <div class="my-alert2 animated bounceInUp">
                    <i class="fa fa-warning"></i>&nbsp;&nbsp;
                    <b>
                        <b>
                            <?php
                            echo $err;
                        }
                        ?>
                    </b>
            </div><?php } ?>

<!-- contact-detail -->
<!--            <div id="contact-detail" class="contact-detail">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <h1>Login</h1>
                        </div>
                        <div class="col-md-6">
                            <h1>Login</h1>
                            <hr />
                            dfd
                        </div>
                    </div>
                </div> container /- 
            </div> contact-detail /- -->
<!-- contact-address-group-section/- -->
</div><!-- Page Content -->

<!-- Footer Section -->



<?php
$this->load->view('footer');
$this->load->view('footerscript');
?>

</body>

</html>