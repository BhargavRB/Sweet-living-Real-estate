<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Manage Property || Sweet Living</title>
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
                        <h2 class="header-title">Manage Property</h2>
                      
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4>Manage Properties</h4>
                            
                            <div class="m-t-25">
                                <table id="example" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Office</th>
                                            <th>Age</th>
                                            <th>Start date</th>
                                            <th>Salary</th>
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
                                            <td>$320,800</td>
                                        </tr>
                                        <tr>
                                            <td>Garrett Winters</td>
                                            <td>Accountant</td>
                                            <td>Tokyo</td>
                                            <td>63</td>
                                            <td>2011/07/25</td>
                                            <td>$170,750</td>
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
