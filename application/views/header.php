<div id="site-loader" class="load-complete">
		<div class="load-position">
			<div class="logo logo-block"><a href="<?php echo base_url(); ?>Home"><img src="<?php echo base_url(); ?>assets/images/logo.png" alt="logo" /></a></div>
			<h6>Please wait, loading...</h6>
			<div class="loading">
				<div class="loading-line"></div>
				<div class="loading-break loading-dot-1"></div>
				<div class="loading-break loading-dot-2"></div>
				<div class="loading-break loading-dot-3"></div>
			</div>
		</div>
	</div>

<a id="top"></a>
<!-- Header Section -->
<header id="header-section" class="header header1 container-fluid p_z">
    
    <marquee style="color:white; margin-left:28%;">DISCLAIMER: This Presentation is for the purpose of information only.</marquee>
   
    <!-- container -->
    <div class="container">
        <!-- Top Header -->
        <div class="top-header" style="padding:0px;">
            <p class="col-md-6 col-sm-9" >
                <span title="call"><i class="fa fa-phone" ></i><a href="tel:7567680754" style="text-decoration: none; "> +91 75676 80754</a></span>
                <span ><a title="mail-to"  href="mailto:sweetliving2288@gmail.com" style=" text-decoration: none; color: white;"><i class="fa fa-envelope-o">&nbsp;&nbsp;</i>sweetliving2288@gmail.com</a></span>
            </p>
<!--            <div class="col-md-6 col-sm-3 p_r_z">
                <ul class="property-social p_l_z m_b_z">
                    <li><a href="<?php echo base_url(); ?>#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="<?php echo base_url(); ?>#"><i class="fa fa-google-plus"></i></a></li>
                    <li><a href="<?php echo base_url(); ?>#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="<?php echo base_url(); ?>#"><i class="fa fa-linkedin"></i></a></li>
                    <li><a href="<?php echo base_url(); ?>#"><i class="fa fa-rss"></i></a></li>
                </ul>
            </div>-->
            <div class="linkss">
                <?php 
                    if(!$this->session->userdata('user'))
                    {
                     ?><a href="<?php echo base_url(); ?>Login" >/&nbsp;&nbsp;&nbsp;LOGIN 
                     </a>&nbsp;&nbsp;<a href="<?php echo base_url(); ?>SignUp" >SIGNUP</a>
                   <?php  }
                   else{?>
                     <a href="<?php echo base_url(); ?>Dashboard" >/&nbsp;&nbsp;&nbsp;DASHBOARD 
                     </a>&nbsp;&nbsp;<a href="<?php echo base_url(); ?>Logout" >LOGOUT</a>
                   <?php }?>
            </div>
        </div><!-- Top Header -->
        <!-- Navigation Block -->
        <div class="navigation-block" style=" padding-top: 0px;">
            <!-- Logo Block -->
            <div class="col-md-2 col-xs-5 logo-block logosize">
                <a title="Sweet Living" href="<?php echo base_url(); ?>Home"><img src="<?php echo base_url(); ?>assets/images/logo.png" alt="SWEET LIVING"  /></a>
            </div><!-- Logo Block /- -->
            <!-- Menu Block -->
            <div class="col-md-10 menu-block" style="margin-top:30px;">
                <!-- nav -->
                <nav class="navbar navbar-default primary-navigation">						
                    <div class="navbar-header">
                        <button aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>								
                    </div>
                    <div class="navbar-collapse collapse" id="navbar">
                        <ul class="nav navbar-nav">
                            <li class="">
                                <a href="<?php echo base_url(); ?>Home" class="">Home</a>
                               
                            </li>
                            <li class="">
                                <a href="<?php echo base_url(); ?>Buy-Property" >Buy</a>
                              
                            </li>
                            <li class="">
                                <a href="<?php echo base_url(); ?>Rent-Property" >Rent</a>
                                
                            </li>
                            <li class="">
                                <a href="<?php echo base_url(); ?>About-Us">About</a>
                                									
                            </li>
                            <!--li><a href="<?php echo base_url(); ?>work.html">Gallery</a></li-->
                            <li class="">
                                <a href="<?php echo base_url(); ?>Services" >Services</a>
                                
                            </li>								
                            <li><a href="<?php echo base_url(); ?>Contact-Us">Contact Us</a></li>	
                        </ul>
                    </div><!--/.nav-collapse -->
                </nav><!-- nav /- -->
                <a title="" target="_new" href="<?php echo base_url(); ?>Seller-Authentication" class="pull-right"> Seller Login</a>
            </div><!-- Menu Block /- -->
        </div><!-- Navigation Block /- -->
        <div class="pull-right" style="opacity: 0;">
                <!--<a title="User" href="" class="user-icon"><img src="<?php echo base_url(); ?>assets/images/icon/user-icon.png" alt="user icon" /></a>-->
                <div id="sb-search" class="sb-search">
                    <form>
                        <input class="sb-search-input" placeholder="Enter your search term..." type="text" value="" name="search" id="search">
                        <button class="sb-search-submit"><i class="fa fa-search"></i></button>
                        <span class="sb-icon-search"></span>
                    </form>
                </div>
            </div>
    </div><!-- container /- -->
    
</header><!-- Header Section /- -->