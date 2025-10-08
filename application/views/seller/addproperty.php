<!DOCTYPE html>
<html lang="en">



    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Add Property || Sweet Living</title>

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
                            <h2 class="header-title">Add Property</h2>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card"> <form method="post" enctype="multipart/form-data">
                                    <div class="card-body">
                                       <h4>Property Info</h4>
                                       
                                            <div class="form-row" >
                                                
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Name of Property</label>
                                                    <input type="text" name="name" class="form-control"  placeholder="Enter Name of Property" value="<?php
                                                    if(!isset($success) && set_value('name'))
                                                    {
                                                        echo set_value('name');
                                                    }?>">
                                                    <div class="er"><?php echo form_error('name'); ?></div>
                                                </div>
                                              
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Property For</label>
                                                    <select class="form-control"  name="propertyfor">
                                                        <option selected="" disabled="" value="">Select</option>
                                                        <option value="Rent" <?php 
                                                        if(!isset($success) && set_select('propertyfor','Rent'))
                                                        {
                                                            echo set_select('propertyfor', 'Rent');
                                                        }?>>Rent</option>
                                                        <option value="Sale" <?php 
                                                        if(!isset($success) && set_select('propertyfor','Sale'))
                                                        {
                                                            echo set_select('propertyfor', 'Sale');
                                                        }?>>Sale</option>
                                                    </select>
                                                    <div class="er"><?php echo form_error('propertyfor'); ?></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Main Category</label>
                                                    <select name="main_category" class="form-control" onchange="set_combo1('sub_category',this.value);" id="main_category">
                                                        <option selected="" disabled="" value="" >Select Category</option>
                                                        <?php  
                                                                           
                                                       foreach ($main_category as $data) 
                                                       {
                                                                               
                                                        ?>
                                                        <option value="<?php echo $data->category_id; ?>" ><?php echo $data->category; ?></option>
                                                        <?php 
                                                       }?>
                                                    </select>
                                                    <div class="er"><?php echo form_error('main_category'); ?></div>
                                                </div>
                                                
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Sub Category</label>
                                                    <select class="form-control" id="sub_category" name="sub_category">
                                                        <option  value="">Select Category</option>       
                                                    </select>
                                                     <div class="er"><?php echo form_error('sub_category'); ?></div>
                                                </div>
                                                <div class="form-group col-md-4 <?php 
                                                if($main_category[0]->category_id==2)
                                                {
                                                    echo 'd-none';
                                                }?>" id="bhk">
                                                    
                                                    <label class="font-weight-semibold " id="">BHK Type</label>
                                                    <select class="form-control" id=""  name="bhk" >
                                                        <option  value="">Select BHK</option>  
                                                        
                                                         <option value="2BHK" <?php 
                                                        if(!isset($success) && set_select('bhk','2BHK'))
                                                        {
                                                            echo set_select('bhk', '2BHK');
                                                        }?>>2BHK</option>
                                                        <option value="3BHK" <?php 
                                                        if(!isset($success) && set_select('bhk','3BHK'))
                                                        {
                                                            echo set_select('bhk', '3BHK');
                                                        }?>>3BHK</option>
                                                        <option value="4BHK" <?php 
                                                        if(!isset($success) && set_select('bhk','4BHK'))
                                                        {
                                                            echo set_select('bhk', '4BHK');
                                                        }?>>4BHK</option>
                                                         <option value="5BHK" <?php 
                                                        if(!isset($success) && set_select('bhk','5BHK'))
                                                        {
                                                            echo set_select('bhk', '5BHK');
                                                        }?>>5BHK</option>
                                                    </select>
                                                     <div class="er" id="bhk1" ><?php echo form_error('bhk'); ?></div>
                                                </div>
                                                
                                            </div>
                                            <br>
                                           <h4>Location</h4>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                   <label class="font-weight-semibold" >State</label>
                                                    <select name="state" class="form-control" onchange="set_combo('city',this.value);" id="state">
                                                        <option selected="" disabled="" value="">Select State</option>
                                                        <?php  
                                                                           
                                                       foreach ($state as $data) 
                                                       {
                                                                               
                                                        ?>
                                                        <option value="<?php echo $data->location_id;?> "><?php echo $data->name; ?></option>
                                                        <?php 
                                                       }?>
                                                    </select>
                                                   <div class="er"><?php echo form_error('state'); ?></div>
                                                </div>
                                                 
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >City</label>
                                                    <select name="city" class="form-control" onchange="set_combo('area',this.value);" id="city">
                                                        <option selected="" disabled="" value="">Select City</option>
                                                        
                                                     </select>
                                                    <div class="er"><?php echo form_error('city'); ?></div>
                                                </div>
                                                <div class="form-group col-md-4">
                                                   <label class="font-weight-semibold" >Area</label>
                                                    <select name="area" class="form-control"  id="area">
                                                        <option selected="" disabled="" value="">Select area</option>
                                                       
                                                    </select>
                                                   <div class="er"><?php echo form_error('area'); ?></div>
                                                </div>
                                                  
                                                <div class="form-group col-md-12">
                                                    <label class="font-weight-semibold" >Address</label>
                                                    <textarea class="form-control " name="address" rows="3"  placeholder="Enter Address" ><?php 
                                                    if(!isset($success) && set_value('address'))
                                                    {
                                                        echo set_value('address');
                                                    }
                                                    ?></textarea>

                                                </div>
                                                  <div class="er"><?php echo form_error('address'); ?></div>
                                            </div>
                                            <br>

                                            <h4>Property Area</h4>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Covered Area</label>
                                                    <input type="text" name="cover_area" class="form-control"  placeholder="Enter Covered Area(In sq.ft)" value="<?php
                                                    if(!isset($success) && set_value('cover_area'))
                                                    {
                                                        echo set_value('cover_area');
                                                    }?>">
                                                    <div class="er"><?php echo form_error('cover_area'); ?></div>
                                                </div>
                                                 <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Floor Number</label>
                                                    <input type="text" name="floor_no" class="form-control"  placeholder="Enter Floor No.(Ground Floor = 0)" value="<?php
                                                    if(!isset($success) && set_value('floor_no'))
                                                    {
                                                        echo set_value('floor_no');
                                                    }?>">
                                                    <div class="er"><?php echo form_error('floor_no'); ?></div>
                                                </div>
                                                
                                                  
                                            </div>
                                            <br>
                                            <h4>Availability</h4>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="font-weight-semibold" >Available From</label>
                                                    <input type="date" name="available" class="form-control" style="text-transform: uppercase;"  placeholder="Enter Date" value="<?php
                                                    if(!isset($success) && set_value('available'))
                                                    {
                                                        echo set_value('available');
                                                    }?>">
                                                     <div class="er"><?php echo form_error('available'); ?></div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                     <label class="font-weight-semibold" >Status</label>
                                                    <select class="form-control"  name="property_status">
                                                        <option value="" selected="" disabled="">Select</option>
                                                        <option <?php 
                                                        if(!isset($success) && set_select('property_status','Ready'))
                                                        {
                                                            echo set_select('property_status','Ready');
                                                        }?>>Ready</option>
                                                        <option <?php 
                                                        if(!isset($success) && set_select('property_status','Under Construction'))
                                                        {
                                                            echo set_select('property_status','Under Construction');
                                                        }?>>Under Construction</option>
                                                    </select>
                                                     <div class="er"><?php echo form_error('property_status'); ?></div>
                                                </div> 
                                            </div>
                                            <br>
                                            <h4>Price Detail</h4>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Expected Price</label>
                                                    <input type="text" name="expected_price" class="form-control"  placeholder="Eneter Price" value="<?php
                                                    if(!isset($success) && set_value('expected_price'))
                                                    {
                                                        echo set_value('expected_price');
                                                    }?>">
                                                     <div class="er"><?php echo form_error('expected_price'); ?></div>
                                                </div>
                                                
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Per sq.ft. Price</label>
                                                    <input type="text" name="persqft_price" class="form-control"  placeholder="Enter Price" value="<?php
                                                        if(!isset($success) && set_value('persqft_price'))
                                                        {
                                                            echo set_value('persqft_price');
                                                        }?>">
                                                    <div class="er"><?php echo form_error('persqft_price'); ?></div>
                                                </div>
                                           
                                            
                                                <div class="form-group col-md-4">
                                                    <label class="font-weight-semibold" >Maintenance Charge</label>
                                                    <input type="text" name="maintenance_charge" class="form-control"  placeholder="Enter Charges" value="<?php
                                                    if(!isset($success) && set_value('maintenance_charge'))
                                                    {
                                                        echo set_value('maintenance_charge');
                                                    }?>">
                                                     <div class="er"><?php echo form_error('maintenance_charge'); ?></div>
                                                </div>
                                                 
                                            </div>
                                            
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <h4>Property Photos</h4>
                                                    <input type="file"  id="add_property" name="property_photo[]" accept="image/*" class="form-control btn-tone btn-primary"  multiple>
                                                  
                                                    <div class="file_preview">
                                                        
                                                    </div>
                                                    <div style="color:red;"><?php
                                                    if(isset($er))
                                                    {
                                                        echo $er;
                                                    }?></div>
                                                    <div style="color: #21bb63;"><?php 
                                                    if(isset($sucss))
                                                    {
                                                     $c=0;
                                                     foreach ($sucss as $single)
                                                     {
                                                       $c++;
                                                        echo "<br/> $c.$single";
                                                     }
                                                    }?></div>
                                                <div style="color:red;"><?php
                                                    if(isset($error))
                                                    {
                                                        $c=0;
                                                        foreach ($error as $single)
                                                        {
                                                            $c++;
                                                            echo "<br/> $c.$single";
                                                        }
                                                    }
                                                    ?></div>
                                              
                                           
                                                </div>
                                                
                                            </div>
                                            <div>
                                                <input type="submit" name="submit" value="Add Property" class="btn  btn-primary">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="reset" value="Clear" class="btn  btn-default">

                                            </div>
                                       
                                    </div> </form>
                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- Content Wrapper END -->

<?php 
 $this->load->view('seller/footer');?>
                </div>
                <!-- Page Container END -->



            </div>
        </div>

         <?php if($this->input->post('submit'))
                { 
                 
                      
                           if(isset($success))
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
                    <i class="anticon anticon-warning"></i>&nbsp;&nbsp;
                           <b>
                          <?php echo $err;
                           }
                           ?>
                            </b>
                </div><?php }?>
        
        <?php
       
        $this->load->view('seller/footerscript');
        ?>
   <script>

</script>
    </body>


</html>
