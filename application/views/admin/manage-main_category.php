<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Manage-Main Category || Sweet Living</title>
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
                                            <h1>Manage Main-Category</h1>
                                        </div>
                                        <div class="breadcrumb-bar align-items-center">
                                            <nav>
                                                <ol class="breadcrumb p-0 m-b-0">
                                                    <li class="breadcrumb-item">
                                                        <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        Manage Main-Category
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
                                <?php if(isset($main_category_edit))
                                {?>
                                <div class="col-xl-6">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post">
                                                <div class="form-group">
                                                    <label > Main Category Name</label>
                                                    <br>
                                                    <input type="text" class="form-control" name="main_category" check_control="alpha"  placeholder="Enter category" value="<?php
                                                    if(!isset($success) && set_value('main_category'))
                                                    {
                                                        echo set_value('main_category');
                                                    } else 
                                                    {
                                                        echo $main_category_edit[0]->category;
                                                    }?>">
                                                    <div class="er"><?php echo form_error('main_category');?></div>
                                                </div>

                                                <br>
                                                <input type="submit" name="update"  value="Update Category" class="btn btn-primary">&nbsp;&nbsp;
                                                <input type="reset" name="reset"  value="Reset" class="btn btn-light">
                                            </form>
                                             
                                        </div>
                                    </div>
                                </div>
                                <?php
                                }
                                else
                                {
                                ?>
                                <div class="col-xl-6">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post">
                                                <div class="form-group">
                                                    <label > Main Category Name</label>
                                                    <br>
                                                    <input type="text" class="form-control" name="main_category" check_control="alpha"  placeholder="Enter category" value="<?php
                                                    if(!isset($success) && set_value('main_category'))
                                                    {
                                                        echo set_value('main_category');
                                                    }?>">
                                                    <div class="er"><?php echo form_error('main_category');?></div>
                                                </div>

                                                <br>
                                                <input type="submit" name="submit"  value="Add Category" class="btn btn-primary">&nbsp;&nbsp;
                                                <input type="reset" name="reset"  value="Reset" class="btn btn-light">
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
                                                <h4 class="card-title">Manage Main-Categories</h4>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-bordered mb-0 table-hover">
                                                    <thead >
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Main-Category</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i="";
                                                        foreach($main_category_data as $data) {
                                                            $i++;?>
                                                            <tr>
                                                                <td scope="row"><?php echo $i;?></td>
                                                                <td><?php echo $data->category;?></td>
                                                                <td>
                                                                    <a href="<?php echo base_url(); ?>#" class="text-danger " title="Delete category" data-toggle="modal" data-target=".bs-example-modal-md">
                                                                        <i style="font-size: 20px;" class="dripicons dripicons-trash text-danger"></i></a>
                                                                        &nbsp;&nbsp; <a href="<?php echo base_url(); ?>Edit/main_category/<?php echo $data->category_id;?>" class="" title="Edit">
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
                    <i class="fa fa-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div><?php }?>

                            <!-- end row -->
                            <!-- event Modal -->


                            <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div>
                                            <center>
                                                <div class=" animated infinite bounce fe fe-alert-circle  text-danger" style="font-size: 80px;"></div>

                                                <br>
                                                <h3 style="font-size: 17px;">Do you really want to Delete this Category?</h3>

                                                <p>It Will be Deleted and You can't revert it!</p><br>


                                                <a  href="<?php echo base_url();?>Delete/mainc/<?php echo $data->category_id;?>" class="btn btn-primary">Yes,Delete it</a>&nbsp;&nbsp;
                                                <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                                <br>
                                                <br>
                                            </center>
                                        </div>
                                    </div>
                                </div>
                            </div>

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
