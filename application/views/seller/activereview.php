<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Active Review || Sweet Living</title>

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
                        <h2 class="header-title">Active Review</h2>
                      
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4>Active Review</h4>
                            
                            <div class="m-t-25">
                                <table id="example" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Office</th>
                                            <th>Age</th>
                                            <th>Start date</th>
                                            <th>Active</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            for($i=1;$i<=10;$i++)
                                            {
                                        ?>
                                        <tr>
                                            <td>Tiger Nixon</td>
                                            <td>System Architect</td>
                                            <td>Edinburgh</td>
                                            <td>61</td>
                                            <td>2011/04/25</td>
                                            <td>
                                                <button class="btn btn-dark"  data-toggle="modal" data-target=".bs-example-modal-md">Deactive</button>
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
                                    <h4 >Do you really want to de-active this review?</h4>

                                    <p>Review Will be Deactivate</p><br>


                                    <button type="submit" class="btn btn-primary">Yes, Deactive it</button>&nbsp;&nbsp;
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