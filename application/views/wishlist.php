<!doctype html>
<html class=""> 
    <meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Wishlist || Sweet Living</title>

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
                <img src="<?php echo base_url(); ?>assets/images/banner/banner2.jpg" alt="banner" class="mapping">
                <!-- Banner Inner -->
                <div class="page-title">
                    <div class="container ">
                        <div class="banner-inner">
                            <h2>Wishlist</h2>
                        </div>
                    </div>
                    <div class="pages-breadcrumb">
                        <div class="container">
                            <!-- Page breadcrumb -->
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                                <li class="active">Wishlist</li>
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
                            <div class="">
                                <h1 style="text-transform: uppercase;font-weight: 900;margin-bottom: 30px;">Wishlist</h1>
                                </div>
                        <div class="col-md-9">
                        <div role="tabpanel" class="tab-type2">
						<!-- Nav tabs -->
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation" class="active"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Buy</a></li>
							<li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Rent</a></li>
							
						</ul>
						<!-- Tab panes -->
						<div class="tab-content">
							<div role="tabpanel" class="tab-pane active" id="home">
								<div class="section-header">
                                                            <h3><span style="font-weight: bold;">Buy</span></h3>
                                                        </div>
                                                        <div class="property-listing-row row">
						<!-- Col-md-4 -->
        
                                                <?php foreach ($sale_wishlist as $data){
//                                                    $data1=array();
                                                    $where['property_id']=$data->type_id;
                                                    $property=$this->md->my_select('tbl_add_property','*',$where);
                                                   
                                                ?>
						<!-- Col-md-4 -->
						<div class="col-md-4 col-sm-12 rent-block" style="height: 400px;">
							<!-- Property Main Box -->
							<div class="property-main-box">
								<div class="property-images-box imgzoom">
									
									<a title="Property Image" href="<?php echo base_url(); ?>/Buy-Property-Detail/<?php echo $property[0]->property_id;?>"><img src="<?php $photo= explode(",",$property[0]->photos); echo base_url().$photo[0];?>" style="height: 150px;width: 100%" alt="featured" /></a>
                                                                        <span onclick="remove_wishlist('<?php echo $data->wishlist_id; ?>')"><i style="color:red;" class="fa fa-heart"></i></span>
									<h4 style=" background-color: #3c3c44;">&#8377;<?php echo $property[0]->expected_price;?></h4>
								</div>
								<div class="clearfix"></div>
								<div class="property-details">
                                                                    <a title="Property Title" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $property[0]->property_id;?>"><?php echo $property[0]->name;?></a>
									<ul>
										<li><i class="fa fa-expand"></i>3326 sq</li>
										<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bed-icon.png" alt="bed-icon" /></i>3</li>
										<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>
									</ul>
                                                                        <br>
                                                                        <div class="dfltbtn">
                                                                            <a class="btnreadm" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $property[0]->property_id;?>">Read more...</a>
                                                                        </div>
								</div>
							</div><!-- Property Main Box /- -->
						</div><!-- Col-md-4 /- -->
						<!-- Col-md-4 -->
                                                
                                                <?php }?>
                                                
					</div>
  
							</div>
							<div role="tabpanel" class="tab-pane" id="profile">
                                                        <div class="section-header">
                                                           <h3><span style="font-weight: bold;">Rent</span></h3>
                                                         </div>
                                                            <div class="property-listing-row row">
						 
        
                                                <?php foreach ($rent_wishlist as $data){
//                                                    $data1=array();
                                                    $where['property_id']=$data->type_id;
                                                    $property=$this->md->my_select('tbl_add_property','*',$where);
                                                   
                                                ?>
						 
						<div class="col-md-4 col-sm-12 rent-block" style="height: 400px;">
							 Property Main Box 
							<div class="property-main-box">
								<div class="property-images-box imgzoom">
									
									<a title="Property Image" href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $property[0]->property_id;?>"><img src="<?php $photo= explode(",",$property[0]->photos); echo base_url().$photo[0];?>" style="height: 150px;width: 100%" alt="featured" /></a>
                                                                        <span onclick="remove_wishlist('<?php echo $data->wishlist_id; ?>')"><i style="color:red;" class="fa fa-heart"></i></span>
									<h4 style=" background-color: #3c3c44;">&#8377;<?php echo $property[0]->expected_price;?>/pm</h4>
								</div>
								<div class="clearfix"></div>
								<div class="property-details">
                                                                    <a title="Property Title" href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $property[0]->property_id;?>"><?php echo $property[0]->name;?></a>
									<ul>
										<li><i class="fa fa-expand"></i>3326 sq</li>
										<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bed-icon.png" alt="bed-icon" /></i>3</li>
										<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>
									</ul>
                                                                        <br>
                                                                        <div class="dfltbtn">
                                                                            <a class="btnreadm" href="<?php echo base_url(); ?>Rent-Property-Detail/<?php echo $property[0]->property_id;?>">Read more...</a>
                                                                        </div>
								</div>
							</div>  
						</div>  
						  
                                                
                                                <?php }?>
                                                
					</div>
							</div>
							
						</div>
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
         <script type="text/javascript">
        function remove_wishlist(id)
        {
           $.ajax({
               type:'post',
               url:"<?php echo base_url().'Pages/remove_wishlist'; ?>",
               data:{'wish_id':id},
    
               success:function(res)
               {
                   if($.trim(res)=="success")
                   {
                       location.reload();
                      
                   } 
                
                   else
                   {
                       alert("Something went wrong");
                   }
               }
               
        })
            
        }
    
    </script>
    
    </body>


</html>