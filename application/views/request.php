<!doctype html>
<html class=""> 
    <meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>My Request || Sweet Living</title>

        <?php $this->load->view('head'); ?>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->
        <?php
        $this->load->view('header');
        ?><!-- Header Section /- -->
        <!-- Page Content -->
        <div class="page-content">
            <!-- Banner Section -->
            <div id="page-banner-section" class="page-banner-section container-fluid p_z">
                <img src="<?php echo base_url(); ?>assets/images/banner/feedback.jpg" alt="banner" class="mapping">
                <!-- Banner Inner -->
                <div class="page-title">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>My Request</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container">
                            <!-- Page breadcrumb -->
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">My Request</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- Banner Inner /- -->
            </div><!-- Banner Section /- -->

            <!-- Property Detail Page -->
            <div class="agent-listing">
                <!-- container -->
                <div class="container">
                    <!-- container fluid -->
                    <div class="container-fluid p_z">
                        <!-- col-md-9 -->

                        <div class="col-md-9 col-sm-6 p_l_z">
                            <!-- Section Header -->
                            <div class="section-header">
                                <h3><span>My</span>Requests</h3>
                            </div><!-- Section Header /- -->
                            <!-- Agent List -->
                            <!-- Agent List /- -->
                            
                                <div class="m-t-25">
                                    <table id="example"  class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Dealer Name</th>
                                            <th>Email</th>
                                            <th>Contact No </th>
                                            <th>Message</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                                foreach ($request as $data)
                                                {
                                                    
                                             $wh['property_id']=$data->property_id;
                                            $data1=$this->md->my_select('tbl_add_property','*',$wh);
                                            $wh1['seller_id']=$data->seller_id;
                                            $data2=$this->md->my_select('tbl_seller','*',$wh1);
                                        ?>
                                        <tr>
                                            <td>
                                               <?php if($data1[0]->property_for == "Sale")
                                               {?>
                                                <a href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>" style="color: #79b445;"><?php echo $data1[0]->name;?></a>
                                            <?php
                                               }else
                                               {?>
                                             <a href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $data->property_id?>" style="color: #79b445;"><?php echo $data1[0]->name;?></a>
                                            <?php
                                               }?>
                                            
                                            </td>
                                            <td><?php echo $data2[0]->company_name;?></td>
                                            <td><?php echo $data2[0]->email; ?></td>
                                            <td><?php echo $data2[0]->contact_no;?></td>
                                            <td><?php echo $data->message;?></td>
                                            <td><?php echo date('d-m-Y', strtotime($data->date));?></td>
                                            <td><?php if($data->status == 0)
                                            {
                                                echo '<p class="text-danger">Pending</p>';
                                            }else
                                            {
                                                echo '<p style="color:#79b445;">Seen</p>';
                                            }?></td>
                                            <td> <a href="<?php echo base_url();?>Delete-User/request/<?php echo $data->con_id;?>"  class="text-danger" title="Delete">

                                             <i style="font-size: 20px; " class="fa fa-trash-o text-danger"></i></a></td>
                                        </tr>
                                        
                                        
                                        <?php
                                            }
                                        ?>
                                        
                                    </tfoot>
                                </table>
                           
                            </div>
                           
                        </div>

                        <?php
                                $this->load->view('sidebar');
                        ?><!-- col-md-3 /- -->
                    </div><!-- container fluid /- -->
                </div><!-- container /- -->
            </div><!-- Agent Detail Page /- -->
        </div><!-- Page Content -->

        <!-- Footer Section -->
        <?php $this->load->view('footer'); ?><!-- Footer Section -->

        <!-- jQuery Include -->
        <?php $this->load->view('footerscript'); ?>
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