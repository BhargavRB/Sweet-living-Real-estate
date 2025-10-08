<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Manage-Contact || Sweet Living</title>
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
                                    <div class="d-block d-lg-flex flex-nowrap align-items-center">
                                        <div class="page-title mr-4 pr-4 border-right">
                                            <h1>Manage-Contact</h1>
                                        </div>
                                        <div class="breadcrumb-bar align-items-center">
                                            <nav>
                                                <ol class="breadcrumb p-0 m-b-0">
                                                    <li class="breadcrumb-item">
                                                        <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        Manage-Contact
                                                    </li>

                                                </ol>
                                            </nav>
                                        </div>

                                    </div>
                                    <!-- end page title -->
                                </div>
                            </div>
                            <!-- Notification -->

                            <!-- end row -->
                            <!-- begin row -->
                            <div class="row">

                                <div class="col-12 col-lg-12">
                                    <div class="card card-statistics">
                                        <div class="card-header">
                                            <div class="card-heading">
                                                <h4 class="card-title">Manage Contacts</h4>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-bordered mb-0 table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Name</th>
                                                            <th scope="col">Email</th>
                                                            <th scope="col">Mobile</th>
<!--                                                            <th scope="col">Subject</th>-->
                                                            <th scope="col">Message</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        
                                                        foreach($rs as $data){
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $data->cid;?></td>
                                                                <td><?php echo $data->name;?></td>
                                                                  <td><?php echo $data->email;?></td>
                                                                  <td><?php echo $data->contact;?></td>
<!--                                                                <td><?php echo $data->subject;?></td>-->
                                                                <td><?php echo $data->msg;?></td>                                                                
                                                                <td><a href="" onclick="$('#md_del').attr('href','<?php echo base_url();?>Delete/contact/<?php echo $data->cid;?>');" class="text-danger" data-toggle="modal" data-target=".bs-example-modal-md">
                                                                        <i style="font-size: 20px;" title="Delete Contact" class="dripicons dripicons-trash text-danger"></i></a>

                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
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
                <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div>
                                <center>
                                    <div class="fe fe-alert-circle text-danger animated bounce infinite" style="font-size: 80px;"></div>

                                    <br>
                                    <h3 style="font-size: 17px;">Do you really want to Delete this Contact?</h3>

                                    <p>Contact Will be Deleted and You can't revert it!</p><br>


                                    <a id="md_del" class="btn btn-primary">Yes, Delete it</a>&nbsp;&nbsp;
                                    <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                    <br>
                                    <br>
                                </center>
                            </div>
                        </div>
                    </div>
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
