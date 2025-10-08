<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Manage-Email || Sweet Living</title>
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
                                            <h1>Manage-Email</h1>
                                        </div>
                                        <div class="breadcrumb-bar align-items-center">
                                            <nav>
                                                <ol class="breadcrumb p-0 m-b-0">
                                                    <li class="breadcrumb-item">
                                                        <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        Manage-Email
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
                             <form method="post">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="card card-statistics">
                                        <div class="card-header">
                                            <div class="card-heading">
                                                <h4 class="card-title">Manage Emails</h4>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-bordered mb-0 table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col"><input type="checkbox" id="checkAll" style="zoom:1.3;"></th>
                                                            
                                                            <th scope="col">Email</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach($email as $data){
                                                            ?>
                                                            <tr>
                                                                <td scope="row"><input type="checkbox" value="<?php echo $data->email; ?>" style="zoom: 1.3;" name="receiver[]" ></td>
                                                               
                                                                <td><?php echo $data->email?></td>
                                                                <td>
                                                                    <a href="" onclick="$('#md_del').attr('href', '<?php echo base_url(); ?>Delete/email/<?php echo $data->email_id; ?>');" data-toggle="modal" data-target=".bs-example-modal-md"class="text-danger">
                                                                        <i style="font-size: 20px;" title="Delete email"  class="dripicons dripicons-trash text-danger"></i></a>
                                                                    &nbsp;&nbsp;

                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                           
                                                <label>Send Mail</label>
                                                <br>
                                                <input type="text" class="form-control"  name="subject" aria-describedby="emailHelp" placeholder="Subject">
                                                <div class="er"><?php echo form_error('subject'); ?></div><br>
                                                <textarea id="mail" name="msg"></textarea>
                                                 <div class="er"><?php echo form_error('msg'); ?></div>
                                                <br>
                                                <br>

                                                <input type="submit" name="send" value="Send" class="btn btn-primary">&nbsp;&nbsp;
                                                <button type="reset" class="btn btn-light">Clear</button>
                                                 
                                        </div>

                                        <br>

                                       
                                    </div>
                                </div>
                            </div>
</form>
                        </div>




                        <!-- end row -->
                        <!-- event Modal -->

                    </div>
                    <!-- end container-fluid -->
                </div>
                <!-- end app-main -->
            </div>
            <!-- end app-container -->
              <?php
            $this->load->view('admin/footer');
            ?>
<!--            <?php if($this->input->post('send'))
                { 
                      
                           if(isset($success))
                           {?>
-->                            <div class="my-alert animated bounceInUp">
                             <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
                            <b><!--
                          <?php echo $success;
                           
                           }
                           ?>
-->                            </b>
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
          
            <!-- end footer -->
        </div>
        <!-- end app-wrap -->
    
    <!-- end app -->
 <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div>
                        <center>
                            <div class="fe fe-alert-circle text-danger animated bounce infinite" style="font-size: 80px;"></div>

                            <br>
                            <h3 style="font-size: 17px;">Do you really want to Delete this Email?</h3>

                            <p>It Will be Deleted and You can't revert it!</p><br>


                             <a  id="md_del" class="btn btn-primary">Yes,Delete it</a>&nbsp;&nbsp;
                            <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <br>
                            <br>
                        </center>
                    </div>
                </div>
            </div>
        </div>
    <!-- plugins -->
    <?php
    $this->load->view('admin/footerscript');
    ?>
    <script type="text/javascript">
        CKEDITOR.replace('mail');
        
       
    </script>
</body>



</html>
