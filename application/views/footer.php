<div id="footer-section" class="footer-section" style="background-image: url(<?php echo base_url()  ;?>assets/images/footer/footer-bg.jpg);">
    <!-- container -->
    <div class="container">
        <!-- col-md-3 -->
        <div class="col-md-3 col-sm-6">
            <!-- About Widget -->
            <aside class="widget widget_about">
                <h3 class="widget-title summary1">About Us</h3>
                <p  class="text-justify" >Launched in 2020, Sweet Living is online Property marketplace to buy, sell, and rent residential and commercial properties. Adjudged as the most preferred real estate portal in India by various independent surveys, Sweet Living offers a one-stop destination for all Property needs...
                    <a href="<?php echo base_url(); ?>About-Us" value="Read More..">Read More</a>
                </p>

            </aside>
            <!-- About Widget /- -->
        </div><!-- col-md-3 -->

        <!-- col-md-3 -->
        <div class="col-md-3 col-sm-6">
            <!-- Quick Link Widget -->
            <aside class="widget widget_quick_links">
                <h3 class="widget-title">Quick Links</h3>
                <ul class="p_l_z">
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Feedback">Feedback</a></li>
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Services">Services</a></li>
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Terms-and-Conditions">Terms & conditions</a></li>
                     <li><a title="Quick Links" href="<?php echo base_url(); ?>About-Us">About Us</a></li>
                   
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Privacy-Policy">Privacy Policy</a></li>
                     <li><a title="Quick Links" href="<?php echo base_url(); ?>Buy-Property">Buy</a></li>
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Contact-Us">Contact Us</a></li>
                    <li><a title="Quick Links" href="<?php echo base_url(); ?>Rent-Property">Rent</a></li>
                   
                </ul>
            </aside>
            <!-- Quick Link Widget /- -->
        </div><!-- col-md-3 -->

        <!-- col-md-3 -->
        <div class="col-md-3 col-sm-6">
            <!-- Address Widget -->
            <aside class="widget widget_address">
                <h3 class="widget-title">Address</h3>
                <p class="text-justify" >416, Angel Square, Behind Royal Square, Near Anand Petrol Pump, VIP Circle, Utran, Surat - 394105.
                </p>
                <a style="padding-left: 0px; " href="tel:7567680754"><i class="fa fa-phone" ></i>&nbsp;&nbsp; +91 75676 80754</a>
                <a style="padding-left: 0px; " href="mailto:sweetliving2288@gmail.com"><i class="fa fa-envelope-o" ></i>&nbsp;&nbsp; sweetliving2288@gmail.com</a>
         
            </aside>
            <!-- Address Widget /- -->
        </div><!-- col-md-3 -->

        <!-- col-md-3 -->
        <div class="col-md-3 col-sm-6">
            <!-- Address Widget -->
            <aside class="widget widget_newsletter">
                <h3 class="widget-title">NewsLetter</h3>
                <div class="">
                    <input type="text" class="form-control" placeholder="Enter Your Email" id="email" name="email" style="height: 40px;" >
                    <br>
                    <input type="button"  onclick="add_subscriber();"  value="Subscribe" name="submit"  style=" color: #fff;background-color: #79b445;font-weight: 400;
                            border: none; padding: 9px 20px;display: inline-block;width: auto;border-radius: 0;">
                   
                  
                </div><!-- /input-group -->
                  <p>Get all the notification and offer directly in your dropbox.</p>
                <font id="error" style="color:red;"></font>
                        <font id="success" style="color:red;"></font>
            </aside>
            <!-- Address Widget /- -->
        </div><!-- col-md-3 -->
    </div><!-- container /- -->
    <!-- Footer Bottom -->
    <div id="footer-bottom" class="footer-bottom">
        <!-- container -->
        <div class="container">
            <p class="col-md-4 col-sm-6 col-xs-12">&copy; 2020 Sweet Living ‐ All Rights Reserved</p>
            <div class="col-md-4 col-sm-6 col-xs-12 pull-right social">
                <ul class="footer_social m_b_z ">

                    <li><a href="https://www.facebook.com/Sweet-living-100554898121300/?modal=admin_todo_tour" target="_new"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="https://in.pinterest.com/sweetliving228/" target="_new"><i class="fa fa-pinterest"></i></a></li>
                    <li><a href="https://twitter.com/login?lang=en" target="_new"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="https://in.linkedin.com/" target="_new"><i class="fa fa-linkedin"></i></a></li>
                    <li><a href="https://www.instagram.com/sweetliving228/" target="_new"><i class="fa fa-instagram"></i></a></li>
                </ul>
                <a href="<?php echo base_url(); ?>#" title="back-to-top" id="back-to-top" class="back-to-top"><i class="fa fa-long-arrow-up"></i> Top</a>
            </div>
        </div><!-- container /- -->
    </div><!-- Footer Bottom /- -->
</diV><!-- Footer Section -->
<script src="<?php echo base_url();?>assets/libraries/jquery.min.js" type="text/javascript"></script>

<script type="text/javascript">
    var base_url= "http://localhost/Sweetliving/";
    function add_subscriber()
{
    var email= document.getElementById('email').value;
    
    if(email!="")
    {
        var ptn=/^([a-zA-Z0-9_\-\.])+\@([a-zA-Z0-9_\-\.])+.([a-zA-Z]{2,4})$/;
        if(email.match(ptn))
        {
            $data = {email:email};
            var path = base_url + 'Backend/add_subscriber/';
            $.post(path,$data,function(output){
               
               if(output==0)
               {
                   $('#success').html('');
                   $('#error').html('Oops,Something Went Wrong');
               }
               if(output==1)
               {
                   $('#error').html('');
                   $('#success').html('Thankyou for subscribing');
                   document.getElementById('email').value="";
                   
               }
               if(output==2)
               {
                   $('#success').html('');
                   $('#error').html('Email Already Registred');
               }
            });
        }else
        {   
            $('#success').html('');
            $('#error').html('Please Enter Valid Email');
        }
    }else
    {
        $('#error').html('Please Enter Email');
    }
}</script>