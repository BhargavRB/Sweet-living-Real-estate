<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login || Sweet Living</title>
    <?php
       $this->load->view('seller/head');
    ?>
    <!-- Favicon -->

</head>

<body>
     <div class="app">
        <div class="container-fluid">
            <div class="d-flex full-height p-v-15 flex-column justify-content-between">
                <div class="d-none d-md-flex p-h-40">
<!--                    <span><h1 style="font-family: Comic Sans MS">Sweet Living</h1></span>-->
                </div>
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="m-t-20">Sign In</h2>
                                    <p class="m-b-30">Enter your credential to get access</p>
                                    <form method="post">
                                        <div class="form-group">
                                            <label class="font-weight-semibold" for="userName">Username:</label>
                                            <div class="input-affix">
                                                <i class="prefix-icon anticon anticon-user"></i>
                                                <input type="text" class="form-control" id="userName" placeholder="Enter Email" name="email" value="<?php 
                                                        if(!isset($success) && set_value('email'))
                                                        {
                                                             echo set_value('email');
                                                        }
                                                        ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-semibold" for="password">Password:</label>
                                            <a class="float-right font-size-15 text-muted" href="<?php echo base_url();?>S-Forgot-Password">Forget Password?</a>
                                            <div class="input-affix m-b-10">
                                                <i class="prefix-icon anticon anticon-lock"></i>
                                                <input type="password" class="form-control" id="password" name="pass" placeholder="Enter Password" showpass>
                                                 <i class="suffix-icon fa fa-eye-slash" title="Show Password" passbtn></i>
                                            </div>
                                        </div>
                                         <div class="checkbox">
                                             <input id="checkbox2" type="checkbox" name="sup">
                                            <label for="checkbox2">Remember Me</label>
                                         </div><br>
<!--                                            <div class="er"><?php if(isset($error))
                                            {echo $error;}?></div>-->
                                        <div class="form-group">
                                            <div class="d-flex align-items-center justify-content-between">
                                               
                                                <input type="submit" value="Sign In" name="login" class="btn btn-primary">
                                            </div>
                                            <br>
                                            <a class="float-left font-size-15 text-muted" href="<?php echo base_url();?>Sign-Up">Don't Have An Account?</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="offset-md-1 col-md-6 d-none d-md-block">
                            <img class="img-fluid" src="<?php echo base_url();?>seller-assets/images/others/login-2.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="d-none d-md-flex  p-h-40 justify-content-between">
                   
                </div>
            </div>
        </div>
    </div>
<!--Alert-->
<!--    <div class="my-alert animated bounceInUp">
            <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
            <b>This is Success alert
            </b>
        </div>-->
<?php if($this->input->post('login'))
{if(isset($error)){?>
        <div class="my-alert2 animated bounceInUp">
            <i class="anticon anticon-warning"></i>&nbsp;&nbsp;
<b><?php echo $error;}}?>
            </b>
        </div>
    <?php
    
                $this->load->view('seller/footerscript');
    ?>
    
   
</body>


</html>