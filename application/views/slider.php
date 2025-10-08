<div class="slider-block container-fluid p_z">
    <!-- Slider Section -->
    <div id="property-slider" class="carousel slide slider-section" data-ride="carousel">
        <!-- Indicators -->
        <?php
        
        $img1 = $this->md->my_select('tbl_add_property','*',array('property_id'=>'98'));
        $img2 = $this->md->my_select('tbl_add_property','*',array('property_id'=>'26'));
        $img3 = $this->md->my_select('tbl_add_property','*',array('property_id'=>'80'));
        $img4 = $this->md->my_select('tbl_add_property','*',array('property_id'=>'208'));
        
        ?>
        <ol class="carousel-indicators">
            <li data-target="#property-slider" data-slide-to="0" class="active"><img src="<?php $photo= explode(",",$img1[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 1"></li>
            <li data-target="#property-slider" data-slide-to="1"><img src="<?php $photo= explode(",",$img2[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 2"></li>
            <li data-target="#property-slider" data-slide-to="2"><img src="<?php $photo= explode(",",$img3[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 1"></li>
            <li data-target="#property-slider" data-slide-to="3"><img src="<?php $photo= explode(",",$img4[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 2"></li>
        </ol>

        <!-- Wrapper for slides -->
        <div class="carousel-inner" role="listbox">


            <div class="item active">
                <!--<h1 style=" align-content: position: relative" >hjcsjfsj</h1>-->
                
                <img style="width: 100%;height: 600px;" src="<?php $photo= explode(",",$img1[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 1">
                <div class="carousel-caption">
                    <div class="slider-content">
                        <h4>&#8377;<?php echo $img1[0]->expected_price; ?></h4>
                        <h3><?php echo $img1[0]->name; ?></h3>
                        <p><?php echo $img1[0]->address; ?></p>
                        <a href="<?php echo base_url(); ?>#" title="caption-arrow" class="caption-arrow"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img style="width: 100%;height: 600px;" src="<?php $photo= explode(",",$img2[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 2">
                <div class="carousel-caption">
                    <div class="slider-content">
                        <h4>&#8377;<?php echo $img2[0]->expected_price; ?></h4>
                        <h3><?php echo $img2[0]->name; ?></h3>
                        <p><?php echo $img2[0]->address; ?></p>
                        <a href="<?php echo base_url(); ?>#" title="caption-arrow" class="caption-arrow"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img style="width: 100%;height: 600px;" src="<?php $photo= explode(",",$img3[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 1">
                <div class="carousel-caption">
                    <div class="slider-content">
                        <h4>&#8377;<?php echo $img3[0]->expected_price; ?></h4>
                        <h3><?php echo $img3[0]->name; ?></h3>
                        <p><?php echo $img3[0]->address; ?></p>
                        <a href="<?php echo base_url(); ?>#" title="caption-arrow" class="caption-arrow"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img style="width: 100%;height: 600px;" src="<?php $photo= explode(",",$img4[0]->photos);
                                                       echo base_url();
                                                        if($photo[0])
                                                       {
                                                           echo $photo[0];

                                                       }
                                                       else
                                                       {
                                                          echo 'assets/images/noimage.png';

                                                       }

                                                       ?>" alt="Slide 2">
                <div class="carousel-caption">
                    <div class="slider-content">
                       <h4>&#8377;<?php echo $img4[0]->expected_price; ?></h4>
                        <h3><?php echo $img4[0]->name; ?></h3>
                        <p><?php echo $img4[0]->address; ?></p>
                        <a href="<?php echo base_url(); ?>#" title="caption-arrow" class="caption-arrow"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <a class="left carousel-control" href="<?php echo base_url(); ?>#property-slider" role="button" data-slide="prev">
            <span class="fa fa-long-arrow-left" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="<?php echo base_url(); ?>#property-slider" role="button" data-slide="next">
            <span class="fa fa-long-arrow-right" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    
</div>