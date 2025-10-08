<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Forgot Pasword || Sweet Living</title>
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
                    <span><h1 style="font-family: Comic Sans MS">Sweet Living</h1></span>
                </div>
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="m-t-20">Recover Password</h2>
                                    <!--<p class="m-b-30">Enter your credential to get access</p>-->
                                    <form method="post">
                                        <div class="form-group">
                                            <label class="font-weight-semibold" for="userName">Username:</label>
                                            <div class="input-affix">
                                                <i class="prefix-icon anticon anticon-user"></i>
                                                <input type="text" name="email" class="form-control" id="userName" placeholder="Enter Email" value="<?php
                                                            if(!isset($success) && set_value('email'))
                                                            {
                                                                echo set_value('email');
                                                            }?>">
                                                <div class="er"><?php echo form_error('email');?></div>
                                            </div>
                                        </div>
                                       
                                        <div class="form-group">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span >
                                                    <a class="font-size-15 text-muted" href="<?php echo base_url();?>Seller-Authentication">
                                                    Back to Login  
                                                     </a>
                                                </span>
                                                <input type="submit" name="submit" value="Submit" class="btn btn-primary">
                                            </div>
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

    <?php
    
                $this->load->view('seller/footerscript');
    ?>
    
   
</body>


</html>