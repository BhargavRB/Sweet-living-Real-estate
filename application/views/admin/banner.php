<!DOCTYPE html>
<html lang="en">



<head>
    <title>Banner || Sweet Living</title>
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
                                        <h1>Banner</h1>
                                    </div>
                                    <div class="breadcrumb-bar align-items-center">
                                        <nav>
                                            <ol class="breadcrumb p-0 m-b-0">
                                                <li class="breadcrumb-item">
                                                    <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    Banner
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
                            
                            <div class="col-xl-6">
                                <div class="card card-statistics">
                                    
                                    <div class="card-body">
                                        <form method="post" name="upload" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label >Enter Title</label>
                                                <br>
                                                <input type="text" class="form-control " name="title"   placeholder="Enter Title"  value="<?php
                                                        if (!isset($success) && set_value('title')) {
                                                            echo set_value('title');
                                                        }?>">
                                                <br>
                                                <div class="er"><?php echo form_error('title')?></div>
                                                <input type="file" id="imginp" name="photo" accept="image/*" class="btn btn-primary"> 
                                                
                                            </div>
                                           
                                                                                         
                                       <img id="showimg"  height="100px" >
                                       <?php
                                       if(isset($error))
                                       {
                                           echo $error;
                                       }?>
                                       <br>
                                            <br>
                                            <input type="submit" value="Add Banner" name="submit" class="btn btn-primary">&nbsp;&nbsp;
                                            <button type="reset" class="btn btn-light">Clear</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                           
                             <div class="col-12 col-lg-6">
                                <div class="card card-statistics">
                                    <div class="card-header">
                                        <div class="card-heading">
                                            <h4 class="card-title">Banner</h4>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example" class="table table-bordered mb-0 table-hover">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Title</th>
                                                        <th scope="col">Banner</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i=0;
                                                    foreach ($banner as $data)
                                                    {  $i++;?>
                                                    <tr>
                                                        <td><?php echo $i;;?></td>
                                                        <td><?php echo $data->title;?></td>
                                                        <td><img src="<?php echo base_url().$data->path;?>" style="width: 100px;"></td>
                                                        <td><a href="" onclick="$('#md_del').attr('href','<?php echo base_url();?>Delete/banner/<?php echo $data->banner_id;?>');" title="Delete banner" class="text-danger" data-toggle="modal" data-target=".bs-example-modal-md">
                                                                <i style="font-size: 20px;" class="dripicons dripicons-trash text-danger"></i></a>
                                                            
                                                            <!--<a href="<?php echo base_url(); ?>Edit/banner/<?php echo $data->banner_id;?>" class="" title="Edit">-->
                                                                    <!--<i  style="font-size: 17px; color: #8e54e9; border:1px solid #8e54e9; border-radius: 4px; padding: 2px;" class="ti ti-pencil ">   </i></a>-->
                                                        </td>
                                                    </tr>
                                                  <?php }?>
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
            <!-- begin footer -->
            <?php
               $this->load->view('admin/footer');
            ?>
            <!-- end footer -->
        </div>
        <!-- end app-wrap -->
    </div>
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
          
    <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div>
                        <center>
                            <div class="fe fe-alert-circle text-danger animated bounce infinite" style="font-size: 80px;"></div>

                            <br>
                            <h3 style="font-size: 17px;">Do you really want to Delete this Banner?</h3>

                            <p>Area Will be Deleted and you can't revert it.</p><br>


                            <a  id="md_del" class="btn btn-primary">Yes,Delete it</a>&nbsp;&nbsp;
                            <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <br>
                            <br>
                        </center>
                    </div>
                </div>
            </div>
        </div>
    <!-- end app -->

    <!-- plugins -->
    <?php
        $this->load->view('admin/footerscript');
    ?>
    <script>
        function readURL(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    
    reader.onload = function(e) {
      $('#showimg').attr('src', e.target.result);
    }
    
    reader.readAsDataURL(input.files[0]);
  }
}

$("#imginp").change(function() {
  readURL(this);
});
    </script>
</body>



</html>
