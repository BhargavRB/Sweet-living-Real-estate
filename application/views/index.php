<!doctype html>
<html class=""> 

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Sweet Living ||  Where Dreams Come Home</title>
        
        <?php
            $this->load->view('head');
        ?>  
<style>

        </style>
    </head>
    <body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
        <!-- LOADER -->
        <?php
        $this->load->view('header');
        ?>

        <!-- Page Content -->
        <div class="page-content" style="padding-bottom: 0px;">
            <!-- Slider block -->
            <?php
            $this->load->view('slider');
            
            ?>
            <form method="post">
            <!-- Search Section -->
<div id="search-section" class="search-section container-fluid p_z">
    <!-- Container --> 
    <div class="container">
        <!-- col-md-10 -->
        <div class="col-md-10 col-sm-9 p_l_z">
            <div class="row" style="padding: 20px">
                <div class="col-md-5">
                    <label>Select State : </label>
                    <select  class="form-control animated fadeInLeft" onchange="set_combo('city',this.value)" name="state">
                        <option value="">
                        Select State 
                        </option>
                        <?php foreach ($state as $data)
                        {?>
                       <option value="<?php echo $data->location_id;?>" <?php
                        if (!isset($success) && set_select('state',$data->location_id))
                        {
                        echo set_select('state',$data->location_id);
                         } ?>><?php echo $data->name; ?></option>
                        <?php }?>
                    </select>
                     <div class="er"><?php echo form_error('state');?></div>
                </div>
               
                <div class="col-md-5"> 
                    <label>Select city : </label>
                    <select id="city" class="form-control animated fadeInRight" name="city" >
                        <option value="">Select City</option>
                    </select> 
                    <div class="er"><?php echo form_error('city');?></div>
                </div>     
                 
                <div class="col-md-2">
                    <label>Select Type</label><br><br>
                    <label>
                        <input type="radio" class="form-control" name="type" value="Buy" <?php 
                        if(!isset($success) && set_radio('type','Buy'))
                        {
                        echo set_radio('type','Buy');
                        }?> >&nbsp;&nbsp;Buy
                    </label>
                    <label>
                        <input type="radio" class="form-control" name="type" value="Rent" <?php 
                        if(!isset($success) && set_radio('type','Rent'))
                        {
                        echo set_radio('type','Rent');
                        }?>>&nbsp;&nbsp;Rent
                    </label>
                    <div class="er"><?php echo form_error('type');?></div>
                </div>
            </div>


        </div><!-- col-md-10 /- -->
        <!-- col-md-2 -->
        <div class="col-md-2 col-sm-3">
            <div class="section-header">
                <h3><span>Search</span>Property</h3>
                <button name="search" value="Search" title="search" class="btn dfltbtn">Search</button>
            </div>
        </div>
        <!-- col-md-2 /- -->
    </div><!-- Container /- -->
</div><!-- Search Section /- -->
            </form>
            <!-- Property Rent And Sale Section -->
            <div id="rent-and-sale-section" class="rent-and-sale-section">
                <!-- container -->
                <div class="container">
                    <!-- Rent Property -->
                    <div class="rent-property">
                        <div class="col-md-3">
                            <div class="section-header">
                                <h3><span>Property</span>For Rent</h3>
                                <p>Our Latest listed properties and check out the facilities on them.</p>
                            </div>
                        </div>
                        <div class="col-md-9 p_r_z">
                            <div id="rent-property-block" class="rent-property-block">
                               
                                <?php 
                                foreach($rent as $data)
                                {
                                    
                                    ?>
                               
                                <div class="item">
                                    <!-- col-md-12 -->
                                    <div class="col-md-12 rent-block">
                                        <!-- Property Main Box -->
                                        <div class="property-main-box">
                                            <div class="property-images-box imgzoom">
                                                <a title="<?php echo $data->name;?>" href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $data->property_id;?>">
                                                  <img src="<?php $photo= explode(",",$data->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>"
                                                        style="height: 150px;width: 100%" alt="No Image" />
                                                </a>
                                                <h4 style=" background-color: #3c3c44;">&#8377;<?php echo $data->expected_price;?>/pm</h4>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="property-details">
                                                <a title="<?php echo $data->name;?>" href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $data->property_id?>"><?php echo $data->name;?></a>
                                                <ul>
                                                    <li><i class="fa fa-expand"></i><?php echo $data->covered_area;?> sqft</li>
                                                    <li>&#8377;<?php echo $data->per_sqft_price;?> per sqft</li>
                                                    <!--<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>-->
                                                </ul>
                                            </div>
                                        </div><!-- Property Main Box /- -->
                                    </div><!-- Property Main Box /- -->
                                </div>
                                <?php
                                    }   
                                ?>
                            </div>
                        </div>
                    </div><!-- Rent Property /- -->
                    <div class="clearfix"></div>
                    <!-- Sale Property -->
                    <div class="sale-property">
                        <div class="col-md-3">
                            <div class="section-header">
                                <h3><span>Property</span>For Sale</h3>
                                <p>Our Latest listed properties and check out the facilities on them.</p>
                            </div>
                        </div>
                        <div class="col-md-9 p_r_z">
                            <div id="sale-property-block" class="sale-property-block">
                                
                             <?php
                                foreach($sale as $data)
                                {
                                    
                                    ?>
                                <div class="item">
                                    <!-- col-md-12 -->
                                    <div class="col-md-12 sale-block">
                                        <!-- Property Main Box -->
                                        <div class="property-main-box">
                                            <div class="property-images-box imgzoom">
                                                <a  href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>" title="<?php echo $data->name;?>" >
                                             <img src="<?php $photo= explode(",",$data->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>"
                                                       style="height: 150px;width: 100%" alt="No Image" /></a>
                                                <h4 style=" background-color: #3c3c44; ">&#8377;<?php echo $data->expected_price;?></h4>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="property-details">
                                                <a title="<?php echo $data->name;?>" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>"><?php echo $data->name;?></a>
                                                <ul>
                                                    <li><i class="fa fa-expand"></i><?php echo  $data->covered_area;?> sqft</li>
                                                    <li>&#8377;<?php echo $data->per_sqft_price;?> per sqft</li>
                                                    <!--<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>-->
                                                </ul>
                                            </div>
                                        </div><!-- Property Main Box /- -->
                                    </div><!-- Col-md-12 /- -->
                                </div>

                                <?php
                                }
                                ?>
                                
                            </div>
                        </div>
                    </div><!-- Sale Property /- -->
                </div><!-- container /- -->
            </div><!-- Property Rent And Sale Section /- -->

            <!-- Featured Section -->
            <div id="featured-section" class="featured-section container-fluid p_z">
                <div class="container">
                    <div class="section-header">
                        <p>Trending</p>
                        <h3>Featured Property</h3>
                    </div>
                    <div id="featured-property" class="featured-property row">
                        <?php
                                foreach($feature as $data)
                                {
                                    
                                    ?>
                                <div class="item">
                                    <!-- col-md-12 -->
                                    <div class="col-md-12 sale-block">
                                        <!-- Property Main Box -->
                                        <div class="property-main-box">
                                            <div class="property-images-box imgzoom">
                                                <a  href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>" title="<?php echo $data->name;?>" >
                                             <img src="<?php $photo= explode(",",$data->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>"
                                                        style="height: 150px;width: 100%" alt="No Image" /></a>
                                                <h4 style=" background-color: #3c3c44; ">&#8377;<?php echo $data->expected_price;?></h4>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="property-details">
                                                <a title="<?php echo $data->name;?>" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>"><?php echo $data->name;?></a>
                                                <ul>
                                                    <li><i class="fa fa-expand"></i><?php echo  $data->covered_area;?> sqft</li>
                                                   <li>&#8377;<?php echo $data->per_sqft_price;?> per sqft</li>
                                                    <!--<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>-->
                                                </ul>
                                            </div>
                                        </div><!-- Property Main Box /- -->
                                    </div><!-- Col-md-12 /- -->
                                </div>

                                <?php
                                }
                                ?>
                             
                        <div class="item">
                            <!-- col-md-12 /- -->
                        </div>
                       
                    </div>				
                </div>
            </div><!-- Featured Section /- -->

            <!-- Property Guide Section -->
            <div id="property-guide-section" class="property-guide-section">
                <!-- container -->
                <!-- container /- -->
            </div><!-- Property Guide Section /- -->

            <!-- Partner Section -->
            <div id="partner-section" class="partner-section">
                <div class="container">
                    <div id="business-partner" class="business-partner">
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/1.jpg" alt="client1"></a></div>
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/2.jpg" alt="client2"></a></div>
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/3.jpg" alt="client3"></a></div>
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/4.jpg" alt="client1"></a></div>
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/5.jpg" alt="client4"></a></div>
                        <div class="item"><a title="" href="<?php echo base_url(); ?>"><img style="width:100%;height: 100px;" src="<?php echo base_url(); ?>assets/images/partner/6.png" alt="client1"></a></div>	
                    </div>
                </div>
            </div><!-- Partner Section /<- -->
        </div><!-- Page Content -->

        <!-- Footer Section -->	
        <?php
        $this->load->view('footer');
        $this->load->view('footerscript');
        ?>
        <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
        						

        <script type="text/javascript">
var base_url="http://localhost/Sweetliving/";

function set_combo(action,id)
{
    $data={action:action,id:id};
   
    var path= base_url + 'Backend/' + action + '/';
    
    $.post(path,$data,function(output)
    { 
       $("#" + action).html(output);
    });
}
</script>
    </body>

</html>