<!DOCTYPE html>
<html lang="en">


    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Active Property || Sweet Living</title>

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
                            <h2 class="header-title">Active Property</h2>

                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4>Active Property</h4>

                                <div class="m-t-25">
                                    <table id="example" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Property For</th>
                                                <!--<th>Category</th>-->
                                                <th>Price</th>
                                                <th>Address</th>
                                                
                                                <th>Active</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            
                                           $i=0; 
                                           foreach ($property as $data) {
                                              
     
                                                $i++;?>
                                                <tr>
                                                    <td><?php echo $data->name;?></td>
                                                    <td><?php echo $data->property_for;?></td>
<!--                                                    <td><?php
                                                     $data1= $this->md->my_query("select cat.category as category,tad.* from  tbl_add_property as tad,tbl_category as cat where cat.category_id = tad.category_id");
                                                     echo $data1[$i]->category;?></td>-->
                                                    <td><?php echo $data->expected_price;?></td>
                                                    <td><?php echo $data->address;?></td>
                                                   
                                                    <td>
                                                        <button onclick="$('#md_dac').attr('href','<?php echo base_url();?>S-Deactive/deproperty/<?php echo $data->property_id;?>');" class="btn btn-dark"  data-toggle="modal" data-target=".bs-example-modal-md">Deactive</button>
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
                            <h4 >Do you really want to de-active this property?</h4>

                            <p>Property Will be Deactivate</p><br>


                           <a id="md_dac" class="btn btn-primary">Yes, Deactive it</a>&nbsp;&nbsp;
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