<!DOCTYPE html>
<html lang="en">



    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Change Password || Sweet Living</title>
        <?php
        $this->load->view('seller/head');
        ?>
        <!-- Favicon -->

    </head>

    <body>
        <div class="app">
            <div class="layout">
                <!-- Header START -->
                <?php
                $this->load->view('seller/header');
                ?>
                <!-- Header END -->

                <!-- Side Nav START -->
                <?php
                $this->load->view('seller/sidebar');
                ?>
                <!-- Side Nav END -->

                <!-- Page Container START -->
                <div class="page-container">

                    <div class="main-content">
                        <div class="page-header">
                            <h2 class="header-title">Change Password</h2>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card ">
                                    <div class="card-body">                          

                                        <div class="m-t-25" style="max-width: 500px">
                                            <form method="post" >
                                                <div class="form-group" >
                                                    <label >Current Password</label>
                                                    <div class="input-affix">
                                                        <i class="prefix-icon anticon anticon-lock"></i>
                                                        <input type="password" name="cur_pass" class="form-control"  placeholder="Current Password" showpass value="<?php 
                                                        if(!isset($success) && set_value('cur_pass'))
                                                        {
                                                             echo set_value('cur_pass');
                                                        }
                                                        ?>">
                                                        <i class="suffix-icon fa fa-eye-slash" title="Show Password" passbtn ></i>
                                                    </div>
                                                    <div class="er"><?php echo form_error('cur_pass');
                                                    if(isset($pass_err))
                                                    {echo "<p>".$pass_err."</p>";}?></div>
                                                </div>                                    
                                                <div class="form-group">

                                                    <label >New Password</label>
                                                    <div class="input-affix">
                                                        <i class="prefix-icon anticon anticon-lock"></i>
                                                        <input type="password" name="new_pass" class="form-control"  placeholder="New Password" showpass1 value="<?php 
                                                        if(!isset($success) && set_value('new_pass'))
                                                        {
                                                             echo set_value('new_pass');
                                                        }
                                                        ?>">
                                                        <i class="suffix-icon fa fa-eye-slash" title="Show Password" passbtn1></i>
                                                    </div>
                                                   <div class="er"><?php echo form_error('new_pass');
                                                    if(isset($new_err))
                                                    {echo "<p>".$new_err."</p>";}?></div>
                                                </div>
                                                <div class="form-group">
                                                    <label  >Confirm Password</label>
                                                    <div class="input-affix">
                                                        <i class="prefix-icon anticon anticon-lock"></i>
                                                        <input type="password" name="conf_pass" class="form-control"   placeholder="Confirm Password" showpass2>
                                                        <i class="suffix-icon fa fa-eye-slash" title="Show Password" passbtn2></i>
                                                    </div>
                                                <div class="er"><?php echo form_error('conf_pass');?></div>
                                                </div>
                                              
                                                <div class="form-group">
                                                    <div class="d-flex align-items-center justify-content-between">                                                
                                                        <input type="submit" name="submit" value="Change Password" class="btn btn-primary">                                                            
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>






                    </div>
                    <!-- Content Wrapper START -->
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
                    <!-- Content Wrapper END -->

                    <!-- Footer START -->
                    <?php
                    $this->load->view('seller/footer');
                    ?>
                    <!-- Footer END -->

                </div>
                <!-- Page Container END -->

                <!-- Search Start-->

                <!-- Search End-->

                <!-- Quick View START -->

                <!-- Quick View END -->
            </div>
        </div>

        <?php
        $this->load->view('seller/footerscript');
        ?>
        <!-- Core Vendors JS -->

    </body>


</html>