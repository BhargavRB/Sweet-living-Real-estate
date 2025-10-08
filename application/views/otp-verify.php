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
                background-image :url('images/blue-curve2.png');
                width: 100%;
                background-size: cover;
                background-repeat: no-repeat;

            }
            
        </style>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->

        <!-- Page Content -->
<!--        <div >
                <img src="<?php echo base_url(); ?>assets/images/ud.png" style="float: right;position:relative;height: 400px; width: 400px;">
            </div>-->
        <div class="container">
            <!-- Banner Section -->
            <!-- Banner Section /- -->
            
            
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-4 col-md-offset-4 otpbox" style="margin-top:11%;">
                        <div style=""  >;
                            <center>
                                
                                <img src="<?php echo base_url(); ?>assets/images/phone-verification-success.gif" width="80%">
                                <h3>Mobile Verification</h3>
                                <p class="text-justify">We will send you a One Time Password on your mobile number.</p>
                            </center>  
                            <form>
                                
                                    
                                <input type="text" title="10 Digit only" value="+91 &nbsp;" maxlength="15" placeholder="Enter Mobile Number" pattern="[0-9][9]" class="form-control" style="height: 42px;" >
                                
                                <br>
                            <!--<input type="submit" value="GET OTP" class="btn btnotp myarrow"><br>-->
                            <button class="mybtn mybtn1 mybtn1c myarrow">get otp</button><br><br>
                            <a href="<?php echo base_url(); ?>Email-Verify" >Verify  via G-mail?</a>
                            </form>
                        </div> 
                        <br>
                        
                    </div>
                    
                </div>
                    
            </div>
            
        </div>
        
        <!-- contact-detail 
        <!-- contact-detail /- -->
        <!-- contact-address-group-section/- -->
    </div><!-- Page Content -->
    <img src="<?php echo base_url(); ?>assets/images/ud.png" style="float: right;position:initial;height:40%; width:40%; margin-top: 200px;">
    <!-- Footer Section -->



    <?php
    
    $this->load->view('footerscript');
    ?>

</body>

</html>