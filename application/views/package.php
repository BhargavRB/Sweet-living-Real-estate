<!doctype html>
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Packages || Sweet Living</title>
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
                <!--<img src="<?php echo base_url(); ?>assets/images/aa-listing/banner.jpg" alt="banner">-->
                <img class="mapping" src="<?php echo base_url(); ?>assets/images/banner/feedback.jpg">
                <!-- Banner Inner -->
                <div class="page-title slideimage">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Packages</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container ">

                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Packages</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->

            <!-- contact-detail -->
            <div id="contact-detail" class="contact-detail">
                <div class="container">
                    <!-- col-md-4 -->

                    <div class="pricing-plans">
                        <div class="wrap">
                            <!--					 	<div class="price-head">
                                                                                <h1>Packages</h1>
                                                                            </div>-->

                            <div class="pricing-grids">
                                <div class="pricing-grid1">
                                    <?php
                                    foreach ($package1 as $data) {
                                        $des = explode(",", $data->description);
                                        $count = count($des);
                                        ?>
                                        <div class="price-value">
                                            <h2><a href=""><?php echo $data->pack_name; ?></a></h2>
                                            <h5><span style="font-size:25px;">&#8377;<?php echo $data->amount; ?></span></h5>
                                            <h5><span><?php echo $data->duration; ?></span>&nbsp;&nbsp;<label> Days Validity</label></h5>
                                            <div class="sale-box">
                                                <span class="on_sale title_shop">new</span>
                                            </div>

                                        </div>
                                        <div class="price-bg">
                                            <ul>
                                                <?php
                                                for ($i = 0; $i < $count; $i++) {
                                                    ?>
                                                    <li><a><?php echo $des[$i]; ?> </a></li>
                                                <?php }
                                                ?>

                                            </ul>
                                            <div class="cart1">
                                                <?php
                                                ?>
                                                <form class="form_checkout" action="<?php echo PAYPAL_URL; ?>" method="post">
                                                    <input type="hidden" name="business" value="<?php echo PAYPAL_ID; ?>">

                                                    <!-- Specify a Buy Now button. -->
                                                    <input type="hidden" name="cmd" value="_xclick">

                                                    <!-- Specify details about the item that buyers will purchase. -->
                                                    <input type="hidden" name="item_name" value="<?php echo $data->pack_name; ?>">
                                                    <input type="hidden" name="item_number" value="<?php echo $data->package_id; ?>">
                                                    <input type="hidden" name="amount" value="<?php echo $data->amount; ?>">
                                                    <input type="hidden" name="currency_code" value="<?php echo PAYPAL_CURRENCY; ?>">

                                                    <!-- Specify URLs -->
                                                    <input type="hidden" name="return" value="<?php echo PAYPAL_RETURN_URL; ?>">
                                                    <input type="hidden" name="cancel_return" value="<?php echo PAYPAL_CANCEL_URL; ?>">

                                                    <!-- Display the payment button. -->
                                                    <input type="image" name="submit" onclick="package_id('<?php echo $data->package_id ;?>')" border="0" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif">
                                                </form>
                                                <?php
                                                ?>
                                            </div>
                                        </div>
                                    <?php }
                                    ?>
                                </div>
                                <div class="pricing-grid2">
                                    <?php
                                    foreach ($package2 as $data) {
                                        $des = explode(",", $data->description);
                                        $count = count($des);
                                        ?>
                                        <div class="price-value two">
                                            <h3 ><a href="#"><?php echo $data->pack_name; ?></a></h3>
                                            <h5><span style="font-size:25px;">&#8377;<?php echo $data->amount; ?></span></h5>
                                            <h5><span><?php echo $data->duration; ?></span>&nbsp;&nbsp;<label> Days Validity</label></h5>
                                            <div class="sale-box two">
                                                <span class="on_sale title_shop">NEW</span>
                                            </div>

                                        </div>
                                        <div class="price-bg">
                                            <ul>
                                                <?php
                                                for ($i = 0; $i < $count; $i++) {
                                                    ?>
                                                    <li><a><?php echo $des[$i]; ?> </a></li>
                                                <?php }
                                                ?>
                                            </ul>
                                            <div class="cart2">
                                                <form class="form_checkout" action="<?php echo PAYPAL_URL; ?>" method="post">
                                                    <input type="hidden" name="business" value="<?php echo PAYPAL_ID; ?>">

                                                    <!-- Specify a Buy Now button. -->
                                                    <input type="hidden" name="cmd" value="_xclick">

                                                    <!-- Specify details about the item that buyers will purchase. -->
                                                    <input type="hidden" name="item_name" value="<?php echo $data->pack_name; ?>">
                                                    <input type="hidden" name="item_number" value="<?php echo $data->package_id; ?>">
                                                    <input type="hidden" name="amount" value="<?php echo $data->amount; ?>">
                                                    <input type="hidden" name="currency_code" value="<?php echo PAYPAL_CURRENCY; ?>">

                                                    <!-- Specify URLs -->
                                                    <input type="hidden" name="return" value="<?php echo PAYPAL_RETURN_URL; ?>">
                                                    <input type="hidden" name="cancel_return" value="<?php echo PAYPAL_CANCEL_URL; ?>">

                                                    <!-- Display the payment button. -->
                                                    <input type="image" name="submit" onclick="package_id('<?php echo $data->package_id ;?>')" border="0" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif">
                                                </form>
                                            </div>
                                        </div>
                                    <?php }
                                    ?>
                                </div>
                                <div class="pricing-grid3">
                                    <?php
                                    foreach ($package3 as $data) {
                                        $des = explode(",", $data->description);
                                        $count = count($des);
                                        ?>
                                        <div class="price-value three">
                                            <h4><a href=""><?php echo $data->pack_name; ?></a></h4>
                                            <h5><span style="font-size:25px;">&#8377;<?php echo $data->amount; ?></span></h5>
                                            <h5><span><?php echo $data->duration; ?></span>&nbsp;&nbsp;<label> Days Validity</label></h5>
                                            <div class="sale-box three">
                                                <span class="on_sale title_shop">NEW</span>
                                            </div>

                                        </div>
                                        <div class="price-bg">
                                            <ul>
                                                <?php
                                                for ($i = 0; $i < $count; $i++) {
                                                    ?>
                                                    <li><a><?php echo $des[$i]; ?> </a></li>
                                                <?php }
                                                ?>
                                            </ul>
                                            <div class="cart3">
                                                <form class="form_checkout" action="<?php echo PAYPAL_URL; ?>" method="post">
                                                    <input type="hidden" name="business" value="<?php echo PAYPAL_ID; ?>">

                                                    <!-- Specify a Buy Now button. -->
                                                    <input type="hidden" name="cmd" value="_xclick">

                                                    <!-- Specify details about the item that buyers will purchase. -->
                                                    <input type="hidden" name="item_name" value="<?php echo $data->pack_name; ?>">
                                                    <input type="hidden" name="item_number" value="<?php echo $data->package_id; ?>">
                                                    <input type="hidden" name="amount" value="<?php echo $data->amount; ?>">
                                                    <input type="hidden" name="currency_code" value="<?php echo PAYPAL_CURRENCY; ?>">

                                                    <!-- Specify URLs -->
                                                    <input type="hidden" name="return" value="<?php echo PAYPAL_RETURN_URL; ?>">
                                                    <input type="hidden" name="cancel_return" value="<?php echo PAYPAL_CANCEL_URL; ?>">

                                                    <!-- Display the payment button. -->
                                                    <input type="image" name="submit" onclick="package_id('<?php echo $data->package_id ;?>')" border="0" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif">
                                                </form>
                                            </div>
                                        </div>
                                    <?php }
                                    ?>
                                </div>
                                <!--<div class="clear"> </div>-->
                                <!--pop-up-grid-->
                               
                                <!--pop-up-grid-->
                            </div>
                            
                            <!--<div class="clear"> </div>-->
                        </div>

                    </div>

                    <!-- col-md-4 -->


                    <!-- col-md-4 -->
                    
                </div>
                
            </div><!-- contact-detail /- -->
            <!-- contact-address-group-section/- -->
        </div><!-- Page Content -->
        <?php
        if(!$this->session->userdata('seller'))
        {
        ?>
        <a href="<?php echo base_url();?>S-Login" class="btn dfltbtn" style="margin-left: 44.55%;text-decoration: none;">Back to Login</a>
                
        <?php
        }
        else
        {
        ?>
        <a href="<?php echo base_url();?>Seller-Home" class="btn dfltbtn" style="margin-left: 44.55%;text-decoration: none;">My Dashboard</a>
        <?php    
        }
        ?>
        <!-- Footer Section -->
        <!--Alert-->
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
        $this->load->view('footer');
        $this->load->view('footerscript');
        ?>
        

    </body>

</html>