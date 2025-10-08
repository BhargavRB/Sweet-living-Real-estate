<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Manage-Package || Sweet Living</title>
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
                                            <h1>Manage-Package</h1>
                                        </div>
                                        <div class="breadcrumb-bar align-items-center">
                                            <nav>
                                                <ol class="breadcrumb p-0 m-b-0">
                                                    <li class="breadcrumb-item">
                                                        <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        Manage-Package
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
                                <?php if(isset($pack_edit))
                                {?>
                                <div class="col-xl-6 select-wrapper selects-contant">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post">
                                                <div class="form-group">


                                                    <label >Package Name</label>
                                                    <br>
                                                    <input type="text" name="package_name" check_control="alpha" class="form-control"  placeholder="Enter package name" value="<?php 
                                                            if(!isset($success) && set_value('package_name'))
                                                            {
                                                            echo set_value('package_name');
                                                            }
                                                            else
                                                            {
                                                                echo $pack_edit[0]->pack_name;
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('package_name');?></div><br>
                                                    <label >Duration</label>
                                                    <br>
                                                    <input type="text" name="duration" check_control="number" class="form-control"  placeholder="Enter duration" value="<?php 
                                                            if(!isset($success) && set_value('duration'))
                                                            {
                                                            echo set_value('duration');
                                                            }
                                                            else
                                                            {
                                                                echo $pack_edit[0]->duration;
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('duration');?></div><br>
                                                    <label >Amount</label>
                                                    <br>
                                                    <input type="text" name="amt" check_control="number" class="form-control"  placeholder="Enter amount" value="<?php 
                                                            if(!isset($success) && set_value('amt'))
                                                            {
                                                            echo set_value('amt');
                                                            }
                                                            else
                                                            {
                                                                echo $pack_edit[0]->amount;
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('amt');?></div><br>
                                                    <label >Description</label><br>
                                                    <textarea class="form-control" name="description" placeholder="Enter description" rows="4"  style="width: 100%;"><?php 
                                                            if(!isset($success) && set_value('description'))
                                                            {
                                                            echo set_value('description');
                                                            }
                                                            else
                                                            {
                                                                echo $pack_edit[0]->description;
                                                            }
                                                ?></textarea>
                                                 <div class="er"><?php echo form_error('description');?></div>
                                                </div>

                                                <br>
                                                <input type="submit" name="update" value="Update Package" class="btn btn-primary">&nbsp;&nbsp;
                                                <button type="reset" class="btn btn-light">Clear</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                }
                                else
                                {?>
                                <div class="col-xl-6 select-wrapper selects-contant">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post">
                                                <div class="form-group">


                                                    <label >Package Name</label>
                                                    <br>
                                                    <input type="text" name="package_name" check_control="alpha" class="form-control"  placeholder="Enter package name" value="<?php 
                                                            if(!isset($success) && set_value('package_name'))
                                                            {
                                                            echo set_value('package_name');
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('package_name');?></div><br>
                                                    <label >Duration</label>
                                                    <br>
                                                    <input type="text" name="duration" check_control="number" class="form-control"  placeholder="Enter duration" value="<?php 
                                                            if(!isset($success) && set_value('duration'))
                                                            {
                                                            echo set_value('duration');
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('duration');?></div><br>
                                                    <label >Amount</label>
                                                    <br>
                                                    <input type="text" name="amt" check_control="number" class="form-control"  placeholder="Enter amount" value="<?php 
                                                            if(!isset($success) && set_value('amt'))
                                                            {
                                                            echo set_value('amt');
                                                            }
                                                        ?>">
                                                    <div class="er"><?php echo form_error('amt');?></div><br>
                                                    <label >Description</label><br>
                                                    <textarea class="form-control" name="description" placeholder="Enter description" rows="4"  style="width: 100%;"><?php 
                                                    if(!isset($success) && set_value('description'))
                                                    {
                                                    echo set_value('description');
                                                    }
                                                ?></textarea>
                                                 <div class="er"><?php echo form_error('description');?></div>
                                                </div>

                                                <br>
                                                <input type="submit" name="submit" value="Add Package" class="btn btn-primary">&nbsp;&nbsp;
                                                <button type="reset" class="btn btn-light">Clear</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                }?>
                                <div class="col-12 col-lg-6">
                                    <div class="card card-statistics">
                                        <div class="card-header">
                                            <div class="card-heading">
                                                <h4 class="card-title">Manage Packages</h4>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive ">
                                                <table id="example" class="table table-bordered mb-0 table-hover ">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Id</th>
                                                            <th scope="col">Package Name</th>
                                                            <th scope="col">Duration</th>
                                                            <th scope="col">Amount</th>
                                                            <th scope="col">Description</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody >
                                                        <?php
                                                        foreach($pack as $data) {
                                                            ?>
                                                            <tr>
                                                                <th scope="row"><?php echo $data->package_id;?></th>
                                                                <td><?php echo $data->pack_name;?></td>
                                                                <td><?php echo $data->duration;?></td>
                                                                <td><?php echo $data->amount;?></td>
                                                                <td><?php echo $data->description;?></td>
                                                                <td>
                                                                    <a href="" onclick="$('#md_del').attr('href', '<?php echo base_url(); ?>Delete/package/<?php echo $data->package_id; ?>');" class="text-danger" title="Delete" data-toggle="modal" data-target=".bs-example-modal-md">

                                                                        <i style="font-size: 20px; " class="dripicons dripicons-trash text-danger"></i></a>
                                                                    &nbsp;&nbsp;
                                                                    <a href="<?php echo base_url(); ?>Edit/package/<?php echo $data->package_id;?>" class="" title="Edit">
                                                                        <i  style="font-size: 17px; color: #8e54e9; border:1px solid #8e54e9; border-radius: 4px; padding: 2px;" class="ti ti-pencil ">

                                                                        </i></a>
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
                <!-- begin footer -->
                <?php
                $this->load->view('admin/footer');
                ?>
                <!-- end footer -->
            </div>
            <!-- end app-wrap -->
        </div>
        <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div>
                        <center>
                            <div class="fe fe-alert-circle text-danger animated bounce infinite" style="font-size: 80px;"></div>

                            <br>
                            <h3 style="font-size: 17px;">Do you really want to Delete this Package?</h3>

                            <p>Package Will be Deleted and You can't revert it!</p><br>


                            <a  id="md_del" class="btn btn-primary">Yes,Delete it</a>&nbsp;&nbsp;
                            <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <br>
                            <br>
                        </center>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal --
        <!-- end app -->

        <!-- plugins -->
        <?php
       $this->load->view('admin/footerscript');
        ?>
    </body>



</html>
