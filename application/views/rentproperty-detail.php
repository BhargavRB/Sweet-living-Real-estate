<!doctype html>

<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">	
    <title> <?php 
                    foreach ($rent as $data)
                    { echo $data->name;}?> || Sweet Livings</title>
    <style type="text/css"> 
        html{
            scroll-behavior: smooth;
        }
    </style>
    <?php
    $this->load->view('head');
    ?>
</head>
<body data-offset="200" data-spy="scroll" data-target=".primary-navigation">
    <!-- LOADER -->



    <!-- Header Section -->
    <?php
    $this->load->view('header');
    ?>
    <!-- Header Section /- -->
    <!-- Page Content -->
    <div class="page-content">
        <!-- Banner Section -->
        <div id="page-banner-section" class="page-banner-section container-fluid p_z">
            <img src="<?php echo base_url(); ?>assets/images/banner/banner2.jpg" alt="banner" class="mapping"> 
            <!-- Banner Inner -->
            <div class="page-title">
                <div class="container ">
                    <div class="banner-inner">
                        <h2><?php echo $data->name;?></h2>
                    </div>
                </div>
                <div class="pages-breadcrumb">
                    <div class="container">	
                        <!-- Page breadcrumb -->
                        <ol class="breadcrumb page-breadcrumb pull-right">
                            <li><a href="<?php echo base_url(); ?>Home">Home</a></li>
                            <li class="active"><?php echo $data->name;?> </li>
                        </ol>
                    </div>
                </div>
            </div><!-- Banner Inner /- -->
        </div><!-- Banner Section /- -->

        <!-- Property Detail Page -->
        <div class="property-main-details">
            <!-- container -->
            <div class="container">
                <a name='photo'></a>
                <div class="property-details-content property-details-content2 container-fluid p_z">
                    <div class="detailbar" style="margin-bottom: 70px;">
                        <ul style="margin-left: 0px;">
                            <a href="#photo"><li >Photo</li></a>
                            <a href='#description'><li>Description</li></a>
                            <a href="#aminity"><li>Amenities</li></a>
                            <a href="#dir"><li> Direction</li></a>
                            <?php  if($this->session->userdata('user'))
                            {?>
                            <a href="#agent"><li>Contact Dealer</li></a>
                            <?php
                            }?>
                        </ul>

                    </div>
                 
                    <!-- col-md-9 -->
                    <div class="col-md-9 col-sm-6 p_l_z">
                        <!-- Slider Section -->
                        <?php
//                            print_r($photo);die;
                        $count = count($photo);
                        ?>
                        <!-- Slider Section -->
                        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                            <!-- Indicators -->
                            <ol class="carousel-indicators">
                                <?php
                                for ($i = 0; $i < $count; $i++) {
                                    ?>
                                    <li data-target="#carousel-example-generic" data-slide-to="<?php echo $i; ?>" <?php if ($i == 0) { ?> class="active" <?php } ?>></li>
                                    <?php
                                }
                                ?>  
 
                            </ol>

                            <!-- Wrapper for slides -->
                            <div class="carousel-inner" role="listbox">
                                <?php
                                for ($i = 0; $i < $count; $i++) {
                                    ?>
                                    <div class="item <?php if ($i == 0) { ?> active <?php } ?> ">
                                        <img src="<?php echo base_url($photo[$i]); ?>" alt="<?php echo $data->name;?>" style="height: 500px;width: 100%;"> 
                                    </div> 
                                    <?php
                                }
                                ?>
                            </div>

                            <!-- Controls -->
                            <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
                                <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
                                <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <!-- Slider Section /- -->
                        <div class="property-header">
                            <h3 style="font-size:35px;"><?php echo $data->name;?><span style="font-size:20px;">For <?php echo $data->property_for;?></span>
                                <span style="font-size:20px;"><?php echo $data->property_status;?></span>
                                <?php 
                                $wh1['user_id'] = $this->session->userdata('user');
                                $wh1['type_id'] = $this->uri->segment(2);
                                $wh1['type'] = "rent";
                                $wish_counter = count($this->md->my_select('tbl_wishlist', '*', $wh1));
                                
                             
                           
                                if($wish_counter == 0){
                                ?>
                                <span  style="font-size:20px;"><button  onclick="add_wishlist('<?php echo $data->property_id; ?>')" style="background-color: #0DBAE8;outline: none;border: none;">Add to Wishlist</button></span></h3>
                            <?php
                                }else{
                                    ?>
                            <span  style="font-size:20px;"><button  onclick="remove_wishlist('<?php echo $data->wishlist_id; ?>')" style="background-color: #0DBAE8;outline: none;border: none;">Remove to Wishlist</button></span></h3>
                                    <?php
                                }
                                ?>
                            <ul>
                                <li style="font-size:30px;color: black;font-weight: bold;">Price:</li>
                                <li style="font-size: 30px;color: #0DBAE8;">&#8377;<?php echo $data->expected_price; ?>/month</li>
                                
                                 <?php
                                if ($data->bhk == "") {
                                  }else {   
                                ?>
                                <li style="font-size:20px;">
                                    <?php 
                               
                                    if ($data->category_id == "3") {
                                        echo $data->bhk . "  Apartment ";
                                    }
                                    if ($data->category_id == "4" || $data->category_id == "6") {
                                        echo $data->bhk . "  House ";
                                    }?>
                                    </li>
                                    <?php
                                }
                                ?> 
<!--                                <li><i><img src="<?php echo base_url(); ?>assets/images/icon/bed-icon.png" alt="bed-icon" /></i>3</li>
                                <li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>-->
<!--                                <li><i class="fa fa-car"></i>1</li>-->
                            </ul>
                            <a title="print" href="<?php echo base_url(); ?>#"><i class="fa fa-print"></i> Print</a>
                        </div>
                        <a name='aminity'></a>
                        <div class="single-property-details">
                                <div class="col-md-4"> 
                            <h3>Covered Area :</h3>
                            <p style="font-size:20px;">   <i class="fa fa-expand"></i>&nbsp;<?php echo $data->covered_area; ?> sqft</p>
                            
                            </div>
                              
                            <div class="col-md-4">
                                <h3>Per Sqft Price :</h3>
                                <p style="font-size:20px;">&#8377;<?php echo $data->per_sqft_price;?></p>
                            </div>
                             <?php
                                if ($data->category_id == "3" || $data->category_id == "7" || $data->category_id == "12")
                                {
                                    ?>
                            <div class="col-md-4">
                                <h3>Floor No:</h3>
                                <p style="font-size:20px;">
                                    <?php 
                                    if($data->floor_no == 0)
                                    {
                                         echo " Ground Floor  ";
                                    }
                                    elseif($data->floor_no == 1)
                                    {
                                        echo $data->floor_no."<sup> st</sup> Floor ";
                                    }
                                     elseif($data->floor_no == 2)
                                    {
                                        echo $data->floor_no."<sup>nd</sup> Floor ";
                                    }
                                     elseif($data->floor_no == 3)
                                    {
                                        echo $data->floor_no."<sup>rd</sup> Floor ";
                                    }
                                    else
                                    {
                                        echo $data->floor_no."<sup>th</sup> Floor";
                                    }
                                        ?>
                                </p>
                            </div>
                             <?php }
                                ?>
                           
                        </div>
                        <div class="general-amenities pull-left">
                            <h3>General amenities</h3>
                            <div class="amenities-list pull-left">
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-1" checked>
                                        <label for="checkbox-1">Air conditioning</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-2" checked>
                                        <label for="checkbox-2">Balcony</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-3" checked>
                                        <label for="checkbox-3">Bedding</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-4" checked>
                                        <label for="checkbox-4">Cable TV</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-5" checked>
                                        <label for="checkbox-5">Cleaning after exit</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-6">
                                        <label for="checkbox-6">Cofee pot</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-7" checked>
                                        <label for="checkbox-7">Computer</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-8">
                                        <label for="checkbox-8">Cot</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-9">
                                        <label for="checkbox-9">Dishwasher</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-10" checked>
                                        <label for="checkbox-10">DVD</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-11" checked>
                                        <label for="checkbox-11">Fan</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-12" checked>
                                        <label for="checkbox-12">Fridge</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-13" checked>
                                        <label for="checkbox-13">Grill</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-14">
                                        <label for="checkbox-14">Hairdryer</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-15" checked>
                                        <label for="checkbox-15">Heating</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-16">
                                        <label for="checkbox-16">Hi-fi</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-17">
                                        <label for="checkbox-17">Internet</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-18" checked>
                                        <label for="checkbox-18">Iron</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-19" checked>
                                        <label for="checkbox-19">Juicer</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-20" checked>
                                        <label for="checkbox-20">Lift</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-21" checked>
                                        <label for="checkbox-21">Microwave</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-22">
                                        <label for="checkbox-22">Oven</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-23" checked>
                                        <label for="checkbox-23">Parking</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-24">
                                        <label for="checkbox-24">Parquet</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12 col-xs-12">
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-25">
                                        <label for="checkbox-25">Radio</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-26" checked>
                                        <label for="checkbox-26">Roof terrace</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-27" checked>
                                        <label for="checkbox-27">Smoking allowed</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-28" checked>
                                        <label for="checkbox-28">Terrace</label>
                                    </div>

                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-29" checked>
                                        <label for="checkbox-29">Toaster</label>
                                    </div>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-30">
                                        <label for="checkbox-30">Towelwes</label>
                                    </div><a name='dir'></a>
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-31" checked>
                                        <label for="checkbox-31">Use of pool</label>
                                    </div>
                                    
                                    <div class="amenities-checkbox">
                                        <input type="checkbox" id="checkbox-32">
                                        <label for="checkbox-32">Video</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="property-direction pull-left">
                            <h3>Get Direction</h3>
                            <span style="font-size:25px;font-weight:bold;"> Address:</span> <h4><?php echo $data->address; ?></h4>
                           <a name='agent'></a>
<!--                           <div class="property-map">
                                <div id="" class="mapping">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.9424094431747!2d72.86207421441077!3d21.234132186112525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f1a6f801b9f%3A0xf9141eda48610fdb!2sNova%20One%20Click%20Solution!5e0!3m2!1sen!2sin!4v1576306810063!5m2!1sen!2sin" class="footermap" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
                                    <a name='agent'></a>
                                </div>
                            </div>-->
<br><br> 
                            <?php if($this->session->userdata('user'))
                             {
                                $data=array();
                                $where['reg_id']= $this->session->userdata('user');
                                $data['data']= $this->md->my_select('tbl_registration','*',$where);?>
                            <div class="property-map contact-agent" style="height:auto;">
                                    <h3>Contact Dealer</h3>
                                    <div class="col-md-4 agent-details" style="height:520px;" >
                                        <div class="agent-header">
                                            <div class="agent-img" style="margin-left:30%;"><img src="<?php
                                                echo base_url();
                                                if ($seller[0]->profile_pic) {
                                                    echo $seller[0]->profile_pic;
                                                } else {
                                                    echo 'assets/images/usericon.png';
                                                }
                                                ?>" width="80px"alt="agent"  /></div>
                                            <br>
                                            <div class="agent-name" >
                                                <h4 style="color:white;"><?php echo $seller[0]->company_name; ?></h4>
                                                <ul>
    <!--                                            <li><a href="<?php echo base_url(); ?>#" title="twitter"><i class="fa fa-twitter"></i></a></li>
                                                    <li><a href="<?php echo base_url(); ?>#" title="facebook"><i class="fa fa-facebook"></i></a></li>
                                                    <li><a href="<?php echo base_url(); ?>#" title="google-plus"><i class="fa fa-google-plus"></i></a></li>-->
                                                </ul>
                                            </div>
                                            <br><br>
                                            <p>Our Latest listed properties and check out the facilities on them  listed properties.</p>
                                            <p>Sent Us Request </p>
                                            <p>We Contact You Soon!</p>
                                        </div>
                                    </div>
                                    <div class="col-md-8 agent-information p_z">
                                        <div class="agent-info">
                                            <!--<p>Dealer Info</p>-->
                                            <p><i class="fa fa-phone"></i>
                                                <a href="tel:<?php echo $seller[0]->contact_no; ?>" title="call"><?php echo $seller[0]->contact_no; ?></a></p>
                                            <p>
                                                <i class="fa fa-envelope-o"></i>
                                                <a href="mailto:<?php echo $seller[0]->email; ?>" title="mail"><?php echo $seller[0]->email; ?></a>
                                            </p>


                                        </div>
                                        <div class="agent-form " >
                                            <h3>Send Instant Message To Dealer</h3>
                                            <form method="post">

                                                <div class="col-md-6 p_l_z">
                                                    <input type="text" name="name" placeholder="Your Name" check_control="alpha" readonly="" value="<?php echo $data['data'][0]->name; ?>"/>

                                                </div>

                                                <div class="col-md-6 p_r_z">
                                                    <input type="text" name="email" placeholder="Your Email ID" check_control="email" required="" readonly="" value="<?php echo $data['data'][0]->email; ?>" />

                                                </div>
                                                <div class="col-md-6 p_l_z">
                                                    <input type="text" name="contact" placeholder="Your contact" check_control="number" required="" value="<?php echo $data['data'][0]->mobile; ?>"/>

                                                </div>

                                                <div class="col-md-6 p_r_z">
                                                    <input type="text" name="subject" placeholder="Your Subject" check_control="alpha" required=""  />

                                                </div>

                                                <textarea name="message" placeholder="Message" required="" check_control="alpha"><?php
                                                    if (!isset($success) && set_value('message')) {
                                                        echo set_value('message');
                                                    }
                                                    ?></textarea>
                                                <div class="er"><?php // echo form_error('message');   ?></div>
                                             <!--<input type="text"  name="message" placeholder="Message" style="height:70px;">-->

             <!--<input type="text" placeholder="Message" />-->
                                                <input type="submit" value="Send" name="submit" >
                                            </form>
                                        </div>
                                    </div>
                                </div>
                    <?php
                    }
                    else
                    {
                    ?>
                    <div class="property-map contact-agent" >
                                <h3>Contact Dealer</h3>
                                <span style="font-size:20px;font-weight:bold;"> To Contact  With Dealer User must Login!</span><br><br>
                    <a href="<?php echo base_url();?>Login" class="btn dfltbtn"> Login</a>
                        </div>
                <?php
                    }?>
                    

                        </div>
<!--                        <div class="other-properties row">
                             Col-md-4 
                             Col-md-4 /- 
                             Col-md-4 
                            <?php
                            for ($i = 1; $i <= 3; $i++) {
                                ?>
                                <div class="col-md-4 sale-block">
                                     Property Main Box 
                                    <div class="property-main-box">
                                        <div class="property-images-box">
                                            <span>S</span>
                                            <a href="<?php echo base_url(); ?>#"><img src="<?php echo base_url(); ?>assets/images/rent/rent-4.jpg" alt="rent" /></a>
                                            <h4>&dollar;330000</h4>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="property-details">
                                            <a href="<?php echo base_url(); ?>#">20 Apartments of Type A</a>
                                            <ul>
                                                <li><i class="fa fa-expand"></i>3326 sq</li>
                                                <li><i><img src="<?php echo base_url(); ?>assets/images/icon/bed-icon.png" alt="bed-icon" /></i>3</li>
                                                <li><i><img src="<?php echo base_url(); ?>assets/images/icon/bath-icon.png" alt="bath-icon" /></i>2</li>
                                            </ul>
                                        </div>
                                    </div> Property Main Box /- 
                                </div> col-md-4 /- 
                                <?php
                            }
                            ?>
                        </div>-->
                    </div><!-- col-md-9 /- -->
                    <!-- col-md-3 -->
<!--                    <div class="col-md-3 col-sm-6 p_r_z property-sidebar">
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
                                <div class="col-md-6 col-sm-6 p_l_z">
                                    <select>
                                        <option value="selected">Beds</option>
                                        <option value="one">One</option>
                                        <option value="two">Two</option>
                                        <option value="three">Three</option>
                                        <option value="four">Four</option>
                                        <option value="five">Five</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6 p_r_z">
                                    <select>
                                        <option value="selected">Baths</option>
                                        <option value="one">One</option>
                                        <option value="two">Two</option>
                                        <option value="three">Three</option>
                                        <option value="four">Four</option>
                                        <option value="five">Five</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6 p_l_z">
                                    <select>
                                        <option value="selected">Min Price</option>
                                        <option value="one">One</option>
                                        <option value="two">Two</option>
                                        <option value="three">Three</option>
                                        <option value="four">Four</option>
                                        <option value="five">Five</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6 p_r_z">
                                    <select>
                                        <option value="selected">Max Price</option>
                                        <option value="one">$3000</option>
                                        <option value="two">$30000</option>
                                        <option value="three">$300000</option>
                                        <option value="four">$3000000</option>
                                        <option value="five">$3000000000000000</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6 p_l_z">
                                    <select>
                                        <option value="selected">Min Sqft</option>
                                        <option value="one">One</option>
                                        <option value="two">Two</option>
                                        <option value="three">Three</option>
                                        <option value="four">Four</option>
                                        <option value="five">Five</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6 p_r_z">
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
                        <aside class="widget widget-property-featured">
                            <h2 class="widget-title">featured<span>property</span></h2>
                            <div class="property-featured-inner">
                                <div class="col-md-4 col-sm-3 col-xs-2 p_z">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property"><img src="<?php echo base_url(); ?>assets/images/aa-listing/feacture1.jpg" alt="feacture1" /></a>
                                </div>
                                <div class="col-md-8 col-sm-9 col-xs-10 featured-content">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property">Southwest 39th Terrace</a>
                                    <h3>&dollar;350000</h3>
                                </div>
                            </div>
                            <div class="property-featured-inner">
                                <div class="col-md-4 col-sm-3 col-xs-2 p_z">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property"><img src="<?php echo base_url(); ?>assets/images/aa-listing/feacture2.jpg" alt="feacture2" /></a>
                                </div>
                                <div class="col-md-8 col-sm-9 col-xs-10 featured-content">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property">>Southwest 39th Terrace</a>
                                    <h3>&dollar;350000</h3>
                                </div>
                            </div>
                            <div class="property-featured-inner">
                                <div class="col-md-4 col-sm-3 col-xs-2 p_z">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property"><img src="<?php echo base_url(); ?>assets/images/aa-listing/feacture3.jpg" alt="feacture3" /></a>
                                </div>
                                <div class="col-md-8 col-sm-9 col-xs-10 featured-content">
                                    <a href="<?php echo base_url(); ?>#" title="Fetured Property">Southwest 39th Terrace</a>
                                    <h3>&dollar;350000</h3>
                                </div>
                            </div>
                        </aside>
                    </div> col-md-3 /- -->
                </div>
            </div><!-- container /- -->
        </div><!-- Property Detail Page /- -->

        <!-- Partner Section -->
        <!-- Partner Section /- -->
    </div><!-- Page Content -->

    <!-- Footer Section -->
    <?php
    $this->load->view('footer');
    ?>
   <?php  if ($this->input->post('submit')) {

        if (isset($success)) {
            ?>
            <div id="sss" class="my-alert animated bounceInUp">
                <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
                <b>
                    <?php
                    echo $success;
                }
                ?>
            </b>
        </div>
        <?php if (isset($err)) { ?>
            <div class="my-alert2 animated bounceInUp">
                <i class="fa fa-warning"></i>&nbsp;&nbsp;
                <b>
                    <b>
                        <?php
                        echo $err;
                    }
                    ?>
                </b>
        </div><?php } ?>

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
               data:{'prop_id':id,'type':'rent'},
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