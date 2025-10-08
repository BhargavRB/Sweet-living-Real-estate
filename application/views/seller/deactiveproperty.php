<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Deactive Property || Sweet Living</title>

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
                        <h2 class="header-title">Deactive Property</h2>
                      
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4>Deactive Property</h4>
                            
                            <div class="m-t-25">
                                <table id="example" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Property For</th>
                                            <th>Price</th>
                                            <!--<th>Category</th>-->
                                            <th>Address</th>
                                            <th>Active</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                          
                                            foreach ($property as $data) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $data->name;?></td>
                                                    <td><?php echo $data->property_for;?></td>
                                                    <td><?php echo $data->expected_price;?></td>
                                                    <!--<td><?php echo $data->category;?></td>-->
                                                    <td><?php echo $data->address;?></td>
                                            <td>
                                                <button onclick="$('#md_ac').attr('href','<?php echo base_url();?>S-Active/acproperty/<?php echo $data->property_id;?>');" class="btn btn-dark"  data-toggle="modal" data-target=".bs-example-modal-md">Active</button>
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
                 <?php
$this->load->view('seller/footer');
?>
                <!-- Footer END -->

            </div>
            <!-- Page Container END -->

           
            
        </div>
            
    </div>
 <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div>
                                <center>
                                    <div class="anticon anticon-info-circle text-danger animated bounce infinite " style="font-size: 80px; margin-top:70px; "></div>

                                    <br> <br>
                                    <h4 >Do you really want to active this property?</h4>

                                    <p>Property Will be Activate</p><br>


                                    <a id="md_ac" class="btn btn-primary">Yes, Active it</a>&nbsp;&nbsp;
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