<!doctype html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">	
    <title>Buy Property || Sweet Living</title>

    <?php
    $this->load->view('head');
    ?> 
</head>
<body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
    <!-- LOADER -->
    <!-- Loader /- -->


    <!-- Header Section -->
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
                <div class="container">
                    <div class="banner-inner">
                        <h2>Buy Property</h2>
                    </div>
                </div>
                <div class="pages-breadcrumb">
                    <div class="container">
                        <!-- Page breadcrumb -->
                        <ol class="breadcrumb page-breadcrumb pull-right">
                            <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                            <li class="active">Buy</li>
                        </ol>
                    </div>
                </div>
            </div><!-- Banner Inner /- -->
        </div><!-- Banner Section /- -->

        <!-- Property Listing Section -->
        <div id="property-listing" class="property-listing">
            <div class="container">
                <div class="property-left col-md-9 col-sm-6 p_l_z content-area">
                    <div class="section-header p_l_z">
                        <div class="col-md-10 col-sm-10 p_l_z">

                            <p>Buy property</p>
                            <h3>listing</h3>
                        </div>

                    </div>

                    <div class="property-listing-row row">
                        <!-- Col-md-4 -->
                        <?php 
                        if(isset($msg))
                        {
                            echo $msg;
                        } 
                        else
                        {
                      
                        foreach ($buy as $data) {
          
                            ?> 
                            <!-- Col-md-4 -->
                            <div class="col-md-4 col-sm-12 sale-block" style="height: 400px;">
                                <!-- Property Main Box -->
                                <div class="property-main-box" >
                                    <div class="property-images-box imgzoom" >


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
                                            
                                            ?>" style="height: 150px;width: 100%" alt="<?php echo $data->name;?>" /></a>
                                            <?php
                                            $wh1['user_id'] = $this->session->userdata('user');
                                            $wh1['type_id']=$data->property_id;
                                            $wh1['type'] = "sale";
                                            $wish_counter = count($this->md->my_select('tbl_wishlist', '*', $wh1));
                                            $data1=$this->md->my_select('tbl_wishlist','*',$wh1);
                                            
                                             if($wish_counter == 0){
                                                
                                                ?> 
                                        <span  onclick="add_wishlist('<?php echo $data->property_id; ?>')"><i id="wishlist" class="fa fa-heart-o"></i></span> 
                                         <?php
                                        }else{
                                             ?>
                                        <span  onclick="remove_wishlist('<?php echo $data1[0]->wishlist_id; ?>')"><i style="color:red;" class="fa fa-heart"></i></span> 
                                        <?php
                                        }?>
                                        <h4 style=" background-color: #3c3c44; ">&#8377;<?php echo $data->expected_price;?></h4>
                                    </div>
                                    <!--<div class="clearfix"></div>-->
                                    <div class="property-details">
                                        <a title="<?php echo $data->name;?>" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>"><?php echo $data->name;?></a>
                                        <ul>
                                            <li><i class="fa fa-expand"></i><?php echo  $data->covered_area;?> sqft</li>
                                            <li>&#8377;<?php echo $data->per_sqft_price;?> per sqft</li>
                                            <!--<li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>-->

                                        </ul>
                                        <br>
                                        <div class="box-icon1 ">
                                            <a href="tel:6354818991">  <i class="fa fa-phone" title="Call Agent"></i></a>
                                            <a href="mailto:sweetliving228@gmail.com"><i class="fa fa-envelope" title="Mail "></i></a>
                                            <!--<a href="" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-map-marker" style="font-size: 23px;" title="Direction" ></i></a>-->   


                                        </div>
                                        <br>
                                        <div class="dfltbtn centerbtn" >
                                            <a class="btnreadm" href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $data->property_id?>">Read more</a>
                                        </div>
                                    </div>

                                </div><!-- Property Main Box /- -->
                                <br><br>
                            </div><!-- Col-md-4 /- -->
                            <!-- Col-md-4 -->

                            
                          <?php }
                        }?>  
                    </div>
                   
                     
<!--                    <div class="listing-pagination">
                        <ul class="pagination">
                            <?php 
                           
                            ?>
                            <li class="active"><a href="<?php echo base_url(); ?>#">1</a></li>
                            <li><a href="<?php echo base_url(); ?>#">2</a></li>
                            <li><a href="<?php echo base_url(); ?>#">3</a></li>
                           
                        </ul>
                    </div> -->
                </div>
<!--                <div class="col-md-3 col-sm-6 p_r_z property-sidebar widget-area">
                    <aside class="widget widget-search">
                        <h2 class="widget-title">search<span>property</span></h2>
                        <form>
                            <select>
                                <option value="selected">Property ID</option>
                                <option value="one">One</option>
                                <option value="two">Two</option>
                                <option value="three">Three</option>
                                <option value="four">Four</option>
                                <option value="five">Five</option>
                            </select>
                            <select>
                                <option value="selected">Location</option>
                                <option value="one">One</option>
                                <option value="two">Two</option>
                                <option value="three">Three</option>
                                <option value="four">Four</option>
                                <option value="five">Five</option>
                            </select>
                            <select>
                                <option value="selected">Type</option>
                                <option value="one">One</option>
                                <option value="two">Two</option>
                                <option value="three">Three</option>
                                <option value="four">Four</option>
                                <option value="five">Five</option>
                            </select>
                            <select>
                                <option value="selected">Status</option>
                                <option value="one">One</option>
                                <option value="two">Two</option>
                                <option value="three">Three</option>
                                <option value="four">Four</option>
                                <option value="five">Five</option>
                            </select>
                            <div class="col-md-6 col-sm-12 p_l_z">
                                <select>
                                    <option value="selected">Beds</option>
                                    <option value="one">One</option>
                                    <option value="two">Two</option>
                                    <option value="three">Three</option>
                                    <option value="four">Four</option>
                                    <option value="five">Five</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 p_r_z">
                                <select>
                                    <option value="selected">Baths</option>
                                    <option value="one">One</option>
                                    <option value="two">Two</option>
                                    <option value="three">Three</option>
                                    <option value="four">Four</option>
                                    <option value="five">Five</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 p_l_z">
                                <select>
                                    <option value="selected">Min Price</option>
                                    <option value="one">One</option>
                                    <option value="two">Two</option>
                                    <option value="three">Three</option>
                                    <option value="four">Four</option>
                                    <option value="five">Five</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 p_r_z">
                                <select>
                                    <option value="selected">Max Price</option>
                                    <option value="one">$3000</option>
                                    <option value="two">$30000</option>
                                    <option value="three">$300000</option>
                                    <option value="four">$3000000</option>
                                    <option value="five">$3000000000000000</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 p_l_z">
                                <select>
                                    <option value="selected">Min Sqft</option>
                                    <option value="one">One</option>
                                    <option value="two">Two</option>
                                    <option value="three">Three</option>
                                    <option value="four">Four</option>
                                    <option value="five">Five</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 p_r_z">
                                <select>
                                    <option value="selected">Max Sqft</option>
                                    <option value="one">One</option>
                                    <option value="two">Two</option>
                                    <option value="three">Three</option>
                                    <option value="four">Four</option>
                                    <option value="five">Five</option>
                                </select>
                            </div>
                            <input type="submit" value="Search Now" class="btn">
                        </form>
                    </aside>
                    
                </div>-->
            </div>
<!--            <div style="text-align: center;">
                <?php
//                echo $this->pagination->create_links();
                ?>
            </div>-->
        </div><!-- Property Listing Section /- -->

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
            </div>
    </div><!-- Page Content -->
<!--    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="mapmodel">

                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.9402565464247!2d72.8637420702765!3d21.234217548691316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f1a6f801b9f%3A0xf9141eda48610fdb!2sNova%20One%20Click%20Solution!5e0!3m2!1sen!2sin!4v1578035266551!5m2!1sen!2sin" width="600" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>


                    <br>

                    <button type="reset" class="btn btn-info" data-dismiss="modal">Close</button>
                    <br>
                    <br>

                </div>
            </div>
        </div>
    </div>-->
   <?php  if(isset($success))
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
                </div>
    <!-- Footer Section -->
    <?php
    $this->load->view('footer');
    ?><!-- Footer Section /- -->

    <!-- jQuery Include -->
    <?php
    $this->load->view('footerscript');
    ?>
    
    <script type="text/javascript">
        function add_wishlist(id)
        {
            
           $.ajax({
               type:'post',
               url:"<?php echo base_url().'Pages/add_wishlist'; ?>",
               data:{'prop_id':id,'type':'sale'},
               success:function(res)
               {
                   if($.trim(res)=="success")
                   {
                       location.reload();
                   } 
                   else if($.trim(res)=="login")
                   {
                       window.location="<?php echo base_url().'Login'; ?>";
                   }
                   else
                   {
                       alert("Something went wrong");
                   }
               }
               
        })
            
        }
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