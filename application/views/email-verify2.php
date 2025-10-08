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


    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation" >
        <!-- LOADER -->

        <!-- Page Content -->
        <div class="container">
            <!-- Banner Section -->
            <!-- Banner Section /- -->


            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-4 col-md-offset-4 otpbox"style=margin-top:7%; >
                        <div style=""  >
                            <center>
                                <img src="<?php echo base_url(); ?>assets/images/mail.gif" width="80%">
                                <h3>OTP Verification</h3>
                                <p class="text-justify">Enter the 4 digit OTP that was sent to <br>  abc********@gmail.com
                                    <a href="<?php echo base_url(); ?>Email-Verify">
                                        <i class="fa fa-pencil" style="font-size:20px;color:#003eff "></i>
                                    </a> 
                                </p>
                            </center>
                            <div class="txtbox">

                                <form>
                                    <center>
                                        <div class="otp">
                                            <input type="text" maxlength="1" class="form-control" autofocus="" id="otp1" required="" check_controlx="number">
                                            <input type="text" maxlength="1"  class="form-control" id="otp2" required="" check_controlx="number">
                                            <input type="text" maxlength="1" class="form-control" id="otp3" required="" check_controlx="number">
                                            <input type="text" maxlength="1"  class="form-control" id="otp4" required="" check_controlx="number">
                                        </div>                           

                                    </center>
                                </form>                                
                            </div>
                        <!--<input type="text" placeholder="Enter OTP" class="form-control" style="height: 42px;"maxlength="4" pattern="[0-9]" >-->
                            <br>
                            <button class="mybtn mybtn1 mybtn1c myarrow ">Verify</button><br><br>
                            <p class="text-left">Did't get the OTP?  &nbsp;&nbsp;<span id="timer" style="color:#0544d3; font-size:16px;"></span></p>
                         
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
    <img src="<?php echo base_url(); ?>assets/images/ud.png" style="float: right;position:initial;height:50%; width:50%; margin-top: 200px;">
    <!-- Footer Section -->



    <?php
   $this->load->view('footerscript');
    ?>
    <script>
    //    $('#otp1').keyup(function () {
    //    $(this).next().focus().keyup(function () {
    //        $(this).next().focus().keyup(function () {
    //            $(this).next().focus()
    //        });
    //    });
    //});
        $(".otp input").keyup(function () {
            if (this.value.length == this.maxLength) {
                $(this).next("input[type='text']").focus();
            }
        });
        $(".otp input").keyup(function () {
            var key = event.keyCode || event.charCode();
            if (key == 8 || key == 46)
            {
                $(this).prev("input[type='text']").focus();
            }

        });
       //set minutes for resend otp 
       var timeLeft = 10;
       var elem= document.getElementById('timer');
       var timerId= setInterval(countdown,1000);
       
       function countdown(){
           if(timeLeft==-1)
           {
               clearTimeout(timerId);
               elem.innerHTML= ' <a href="<?php echo base_url(); ?>#">Resend Again</a>'
           }
           else{
               elem.innerHTML= '00:' + timeLeft + ' seconds';
               timeLeft--;
           }
       }
    </script>
</body>

</html>