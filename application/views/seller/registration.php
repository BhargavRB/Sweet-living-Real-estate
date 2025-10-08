<!DOCTYPE html>
<html lang="en">



    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Sign Up || Sweet Living</title>
        <?php
        $this->load->view('seller/head');
        ?>
        <!-- Favicon -->

    </head>

    <body>
        <div class="app">
            <div class="container-fluid">
                <div class="d-flex full-height p-v-20 flex-column justify-content-between">
                    <div class="d-none d-md-flex p-h-40">
                        <!--<img src="<?php echo base_url();?>seller-assets/images/logo/logo.png" alt="">-->
                    </div>
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6 d-none d-md-block">
                                <img class="img-fluid" src="<?php echo base_url();?>seller-assets/images/others/sign-up-2.png" alt="">
                            </div>
                            <div class="m-l-auto col-md-5">
                                <div class="card">
                                    <div class="card-body">
                                        <h2 class="m-t-20">Sign Up</h2>
                                        <p class="m-b-30">Enter your credential to get access</p>
                                        <form method="post">
                                            <div class="form-group er">
                                                <label class="font-weight-semibold" for="userName">Company Name:</label>
                                                <input type="text" class="form-control" name="name" id="userName" placeholder="Enter Company Name" value="<?php 
                                                if(!isset($success) && set_value('name'))
                                                {
                                                    echo set_value('name');
                                                }
                                                ?>">
                                                <?php echo form_error('name'); ?>
                                            </div>
                                            <div class="form-group er">
                                                <label class="font-weight-semibold" for="email">Email:</label>
                                                <input type="email" class="form-control" name="email" id="email"  check_control="email" placeholder="Enter Email" value="<?php 
                                                if(!isset($success) && set_value('email'))
                                                {
                                                    echo set_value('email');
                                                }
                                                ?>">
                                                <?php echo form_error('email');
                                                if(isset($email_err))
                                                {echo "<p>".$email_err."</p>";}?>
                                            </div>
                                            <div class="form-group er">
                                                <label class="font-weight-semibold" >Mobile No:</label>
                                                <input type="text" class="form-control" name="number" check_control="number" placeholder="Enter Mobile no" value="<?php 
                                                if(!isset($success) && set_value('number'))
                                                {
                                                    echo set_value('number');
                                                }
                                                ?>">
                                                <?php echo form_error('number'); ?>
                                            </div>
                                            <div class="form-group er">
                                                <label class="font-weight-semibold" for="password">Password:</label>
                                                <div class="input-affix m-b-10">
                                                <input type="password" class="form-control" name="pass"  placeholder="Enter Password"  showpass>
                                               
                                                <i class="fa fa-eye-slash suffix-icon" title="Show Password" passbtn></i>
                                                    
                                                </div>
                                                 <?php echo form_error('pass'); ?>
                                            </div>

                                            <div class="form-group er">
                                                <div class="d-flex align-items-center justify-content-between p-t-15">
                                                    <div class="checkbox">
                                                        <input id="checkbox" name="check" type="checkbox">
                                                        <label for="checkbox"><span>I have read the <a href="<?php echo base_url();?>Terms-and-Conditions" target="_NEW">Terms & condition </a></span></label>
                                                    </div>
                                                    <input type="submit" name="submit" value="Sign Up" class="btn btn-primary">
                                                    
                                                </div>
                                                <?php echo form_error('check');?>
                                                <br>
                                                <a class="float-left font-size-15 text-muted" href="<?php echo base_url();?>Seller-Authentication">Already Have An Account?</a>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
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
                    <i class="anticon anticon-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div><?php }?>


        <?php
        $this->load->view('footerscript');
        ?>

    </body>


</html>