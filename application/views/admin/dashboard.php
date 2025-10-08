<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Dashboard || Sweet Living</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <meta name="description" content="Admin template that can be used to build dashboards for CRM, CMS, etc." />
        <meta name="author" content="" />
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
                            <img src="<?php echo base_url(); ?>admin-assets/img/loader/loader.svg" alt="loader" >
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
                                    <div class="d-block d-lg-flex flex-nowrap align-items-center">
                                        <div class="page-title mr-4 pr-4 border-right">
                                            <h1>Dashboard</h1>
                                        </div>


                                    </div>
                                    <!-- end page title -->
                                </div>
                            </div>
                            <!-- Notification -->

                            <!-- end row -->
                            <!-- begin row -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card card-statistics">
                                        <div class="row no-gutters">
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Contact-Us">Total Contact</a>
                                                        <!--<a class="mb-0 ml-auto font-weight-bold" "> </a>-->
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-phone iconsize "></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $contact;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Feedback">Feedback</a>
                                                        
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-pencil iconsize "></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $feedback;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-State">State</a>
                                                        
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-location iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i><?php echo $state;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-City">City</a>
                                                        
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-location iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $city;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card card-statistics">
                                        <div class="row no-gutters">
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Area">Area</a>
                                                       
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-location iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $area;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Email">E-Mail</a>
                                                        
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-mail iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i><?php echo $email;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Active-Dealer">Active Dealer</a>
                                                      
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-thumbs-up iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i><?php echo $active_dealer;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-3 col-md-3">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Active-User">Active User</a>
                                                        <a class="mb-0 ml-auto font-weight-bold" href="<?php echo base_url(); ?>#"> </a>
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-thumbs-up iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $active_user;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                                 <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-statistics">
                                        <div class="row no-gutters">
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Deactive-Dealer">Deactive Dealer</a>
                                                       
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-thumbs-down iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i><?php echo $deactive_dealer;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6 ">
                                                <div class="p-20 border-lg-right border-bottom border-xxl-bottom-0">
                                                    <div class="d-flex m-b-10">
                                                        <a class="mb-0 font-regular text-muted font-weight-bold" href="<?php echo base_url(); ?>Manage-Deactive-User">Deactive User</a>
                                                        <a class="mb-0 ml-auto font-weight-bold" href="<?php echo base_url(); ?>#"> </a>
                                                    </div>
                                                    <div class="d-block d-sm-flex h-100 align-items-center">
                                                        <div class="">
                                                            <span><i class="dripicons dripicons-thumbs-down iconsize"></i></span>
                                                        </div>
                                                        <div class="statistics mt-3 mt-sm-0 ml-sm-auto text-center text-sm-right">
                                                            <h3 class="mb-0"><i class="icon-arrow-up-circle"></i> <?php echo $deactive_user;?></h3>
                                                            <!--<p>Monthly visitor</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- end row -->
                            <!-- event Modal -->

                        </div>
                        <!-- end container-fluid -->
                    </div>
                    <!-- end app-main -->
                </div>
                <!-- end app-container -->
                <!-- begin footer -->
                <?php
               $this->load->view('admin/footer');
                ?>
                <!-- end footer -->
            </div>
            <!-- end app-wrap -->
        </div>
        <!-- end app -->

        <!-- plugins -->
        <?php
        $this->load->view('admin/footerscript');
        ?>
    </body>



</html>
