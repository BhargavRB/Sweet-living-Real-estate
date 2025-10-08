<!doctype html>
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Verification || Sweet Living</title>
        <?php
        $this->load->view('head');
        ?>
        <style>
            body{
                background-image :url('images/pay3.jpg');
                width: 100%;
                background-size: cover;
                background-repeat: no-repeat;
                
            }
        </style>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->

        <!-- Page Content -->
        <div >
              <img src="<?php echo base_url(); ?>assets/images/payfail.jpg" style="position:absolute;width:40%; margin-top: 8%; margin-left: 10px;">
            </div>
        <div class="container">
            <!-- Banner Section -->
            <!-- Banner Section /- -->
            
            
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-4 col-md-offset-4 otpbox animated fadeInDownBig  " style="margin-top:11%;">
                        <div >
                            <center>
                                
                                <img src="<?php echo base_url(); ?>assets/images/payfail.png" width="50%" class="animated pulse infinite">
                            <h3>Oops!</h3><br>
                            <p>Your payment is Fail!</p><br>
                            <a href="<?php echo base_url(); ?>Package" ><button class="btn btnsucss" > Try again</button></a>
                            </center>
                        </div> 
                        <br>
                        
                    </div>
                    
                </div>
                    
            </div>
            
        </div>
        
        <!-- contact-detail -->
        <!-- contact-detail /- -->
        <!-- contact-address-group-section/- -->
    </div><!-- Page Content -->
    <!--<img src="<?php echo base_url(); ?>assets/images/ud.png" style="float: right;position:initial;height:40%; width:40%; margin-top: 200px;">-->
    <!-- Footer Section -->



    <?php
    
    $this->load->view('footerscript');
    ?>

</body>

</html>