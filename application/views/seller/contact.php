<!DOCTYPE html>
<html lang="en">


    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Contact || Sweet Living</title>

        <style>
            label{
                float: right; 
            }
        </style>
        <?php
        $this->load->view('seller/head');
        ?>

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


                    <!-- Content Wrapper START -->
                    <div class="main-content">
                        <div class="page-header">
                            <h2 class="header-title">Contact Buyer</h2>

                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4>Requsests</h4>

                                <div class="m-t-25">
                                    <table id="example" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Property</th>
                                                <th>Email</th>
                                                <th>Contact No</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Response</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                           
                                           $i=0; 
                                           
                                           foreach ($contact as $data) {
                                                $i++;?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php
                                                    $data1=array();
                                                    $where['property_id'] = $data->property_id;
                                                    $data1['property']=$this->md->my_select('tbl_add_property','*',$where);
                                                    echo $data1['property'][0]->name;?></td>
                                                    <td><?php echo $data->email;?></td>
                                                    <td><?php echo $data->contact?></td>
                                                    <td><?php echo $data->message;?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($data->date));?></td>
                                                    <td><?php if($data->status == 0)
                                                    {
                                                        echo '<span class="text-danger">Pending</span>';
                                                    }else
                                                    {
                                                         echo '<span class="text-success">Seen</span>';
                                                    }?></td>
                                                     <td>
                                                   <?php if($data->status == 0)
                                                   {?>
                                                   
                                                        <button onclick="$('#md_res').attr('href','<?php echo base_url();?>Response/user_response/<?php echo $data->con_id;?>');" class="btn btn-dark"  data-toggle="modal" data-target=".bs-example-modal-md">Response</button>
                                                   
                                                    <?php
                                                   }else
                                                   {?>
                                                        <button style="cursor:none;" class="btn btn-default" >Responded</button>
                                                    <?php
                                                   }?>
                                                  </td>
                                                </tr>
                                                
                                                <?php
                                            }
                                            ?>

                                            </tfoot>
                                    </table>
                                </div>



                            </div>
                        </div>
                    </div>
                    <!-- Content Wrapper END -->

                    <!-- Footer START -->

                    <!-- Footer END -->
  <?php
$this->load->view('seller/footer');
?>
                </div>
                <!-- Page Container END -->



            </div>

        </div>
      
        <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div>
                        <center>
                            <div class="anticon anticon-info-circle text-danger animated bounce infinite " style="font-size: 80px; margin-top:70px;"></div>

                            <br> 
                            <br>
                            <h4 >Do you really want to response this Request?</h4>

                            <p>User Will be Responsded</p><br>


                           <a id="md_res" class="btn btn-primary">Response</a>&nbsp;&nbsp;
                            <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <br>
                            <br>
                        </center>
                    </div>
                </div>
            </div>
        </div>


        <?php
            $this->load->view('seller/footerscript');
        ?>

    </body>



</html>