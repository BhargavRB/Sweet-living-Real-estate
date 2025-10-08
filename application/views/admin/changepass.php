<!DOCTYPE html>
<html lang="en">



<head>
    <title>Change Password || Sweet Living</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="Admin template that can be used to build dashboards for CRM, CMS, etc." />
    <meta name="author" content="Potenza Global Solutions" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- app favicon -->
    <?php
      $this->load->view('admin/head');
    ?>
</head>

<body>
    <!-- begin app -->
    <div class="app">
        <!-- begin app-wrap -->
        <div class="app-wrap">
            <!-- begin pre-loader -->
            <div class="loader">
                <div class="h-100 d-flex justify-content-center">
                    <div class="align-self-center">
                        <img src="<?php echo base_url(); ?>admin-assets/img/loader/loader.svg" alt="loader">
                    </div>
                </div>
            </div>
            <!-- end pre-loader -->
            <!-- begin app-header -->
            <?php
               $this->load->view('admin/header');
            ?>
            <!-- end app-header -->
            <!-- begin app-container -->
            <div class="app-container">
                <!-- begin app-nabar -->
                <?php
                    $this->load->view('admin/sidebar');
                ?>
                <!-- end app-navbar -->
                <!-- begin app-main -->
                <div class="app-main" id="main">
                    <!-- begin container-fluid -->
                    <div class="container-fluid">
                        <!-- begin row -->
                        <div class="row">
                            <div class="col-md-12 m-b-30">
                                <!-- begin page title -->
                                <div class="d-block d-sm-flex flex-nowrap align-items-center">
                                    <div class="page-title mb-2 mb-sm-0">
                                        <h1>Change Password</h1>
                                    </div>
                                    
                                </div>
                                <!-- end page title -->
                            </div>
                        </div>
                        <!-- end row -->
                        <!-- begin row -->
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card card-statistics">
                                   
                                    <div class="card-body">
                                        <form method="post">
                                            <div class="form-group">
                                                <label >Current Password</label>
                                                <div class="input-group">
                                                    <input type="password" name="cur_pass" class="form-control"  placeholder="Current Password" showpass value="<?php 
                                                    if(!isset($success) && set_value('cur_pass'))
                                                    {
                                                         echo set_value('cur_pass');
                                                                        }
                                                    ?>">
                                                    <span class="input-group-addon"  style="border-radius: 0px 5px 5px 0px; "><i class="fas fa-eye-slash" title="Show Password"passbtn></i></span>
                                                </div>
                                                <div class="er"><?php echo form_error('cur_pass');
                                                if(isset($pass_err))
                                                {echo "<p>".$pass_err."</p>";}?></div>

                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputPassword1">New Password</label>
                                                <div class="input-group">
                                                   
                                                    <input type="password" name="new_pass" class="form-control"  placeholder="New Password" showpass1 value="<?php 
                                                    if(!isset($success) && set_value('new_pass'))
                                                    {
                                                         echo set_value('new_pass');
                                                                        }
                                                    ?>">
                                                     <span class="input-group-addon"  style="border-radius: 0px 5px 5px 0px; "><i class="fas fa-eye-slash" title="Show Password" passbtn1></i></span>
                                                </div><div class="er"><?php echo form_error('new_pass');?></div>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputPassword1">Confirm Password</label>
                                                <div class="input-group">
                                                    
                                                    <input type="password" name="conf_pass" class="form-control"  placeholder="Confirm Password" showpass2>
                                                <span class="input-group-addon" style="border-radius: 0px 5px 5px 0px; "><i class="fas fa-eye-slash" title="Show Password" passbtn2></i></span>
                                                </div>
                                            </div>
                                            <input  type="submit" name="submit" value="Change Password" class="btn btn-primary">
                                            </div>
                                            
                                            
                                        </form>
                                    </div>
                                </div>
                            </div>
                           
                            
                            
                           

                           
                        </div>
                        <!-- end row -->
                    </div>
                    <!-- end container-fluid -->
                </div>
                <!-- end app-main -->
            </div>
            <!-- end app-container -->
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
               $this->load->view('admin/footer');
            ?>
            <!-- end footer -->
        </div>
        <!-- end app-wrap -->
     <!-- end app -->
<?php
       $this->load->view('admin/footerscript');
    ?>
    <!-- plugins -->
    
</body>



</html>