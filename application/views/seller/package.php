<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>My Package || Sweet Living</title>
    <style>
     label{
        float: right; 
     }
     </style>
    <?php
       $this->load->view('seller/head');
    ?>
    <!-- Favicon -->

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
                        <h2 class="header-title">My Package</h2>
                      
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4>My Package</h4>
                            
                            <div class="m-t-25">
                                <table id="example" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Duration(Day's)</th>
                                            <th>Amount</th>
                                            <th>Descriprtion</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                          
                                            
                                           
                                           foreach ($package as $data) {
                                              
     
                                          
                                        ?>
                                        <tr>
                                            <td><?php echo $data->pack_name;?></td>
                                            <td><?php echo $data->duration;?></td>
                                            <td><?php echo $data->amount;?></td>
                                            <td><?php echo $data->description;?></td>
                                            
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

            </div>
            <!-- Page Container END -->

           
            
        </div>
    </div>

    
    
    <?php
                $this->load->view('seller/footerscript');
            ?>

</body>


</html>
