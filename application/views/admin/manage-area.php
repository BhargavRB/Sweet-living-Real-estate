<!DOCTYPE html>
<html lang="en">



    <head>
        <title>Manage-Area || Sweet Living</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <meta name="description" content="Admin template that can be used to build dashboards for CRM, CMS, etc." />
        <meta name="author" content="Potenza Global Solutions" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- app favicon -->
        <?php
        $this->load->view('admin/head');
        ?>
        <style></style>
    </head>

    <body>
        <!-- begin app -->
        <div class="app">
            <!-- begin app-wrap -->
            <div class="app-wrap">
                <!-- begin pre-loader -->
                <div class="loader">
                    <div class="h-100 d-flex justify-content-center">
                        <div class="align-self-center">
                            <img src="<?php echo base_url(); ?>admin-assets/img/loader/loader.svg" alt="loader">
                        </div>
                    </div>
                </div>
                <!-- end pre-loader -->
                <!-- begin app-header -->
                <?php
               $this->load->view('admin/header');
                ?>
                <!-- end app-header -->
                <!-- begin app-container -->
                <div class="app-container">
                    <!-- begin app-nabar -->
                    <?php
                    $this->load->view('admin/sidebar');
                    ?>
                    <!-- end app-navbar -->
                    <!-- begin app-main -->
                    <div class="app-main" id="main">
                        <!-- begin container-fluid -->
                        <div class="container-fluid">
                            <!-- begin row -->
                            <div class="row">
                                <div class="col-md-12 m-b-30">
                                    <!-- begin page title -->
                                    <div class="d-block d-lg-flex flex-nowrap align-items-center">
                                        <div class="page-title mr-4 pr-4 border-right">
                                            <h1>Manage-Area</h1>
                                        </div>
                                        <div class="breadcrumb-bar align-items-center">
                                            <nav>
                                                <ol class="breadcrumb p-0 m-b-0">
                                                    <li class="breadcrumb-item">
                                                        <a href="<?php echo base_url(); ?>Admin-Home"><i class="ti ti-home"></i></a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        Manage-Area
                                                    </li>

                                                </ol>
                                            </nav>
                                        </div>

                                    </div>
                                    <!-- end page title -->
                                </div>
                            </div>
                            <!-- Notification -->

                            <!-- end row -->
                            <!-- begin row -->
                            <div class="row">
                                <?php if(isset($area_edit))
                                {?>
                                <div class="col-xl-6 select-wrapper selects-contant">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post" action="">
                                                <div class="form-group" >


                                                    <label >State</label>
                                                    <br>
                                                    <select onchange="set_combo('city',this.value);" name="state" class="js-basic-single form-control" >
                                                       <option value="">
                                                           Select State
                                                       </option>
                                                       <?php foreach ($state as $data)
                                                       {?>
                                                       <option value="<?php echo $data->location_id;?>" <?php
                                                       if (!isset($success) && set_select('state',$data->location_id))
                                                        {
                                                            echo set_select('state',$data->location_id);
                                                        }
                                                        else
                                                        {
                                                            $cityrecord=$this->md->my_select("tbl_location","*",array('location_id'=>$area_edit[0]->parent));
                                                            if($cityrecord[0]->parent == $data->location_id)
                                                            {
                                                                echo 'selected';
                                                            }
                                                        }?>>
                                                        <?php echo $data->name; ?></option>
                                                       <?php }?>
                                                   </select> 
                                                    <div class="er"><?php echo form_error('state');?></div>
                                                    <br>

                                                    <label >City</label>
                                                    <br>
                                                    <select id="city" class="js-basic-single form-control"  name="city">
                                                         <option value="" >Select City</option>
                                                        <?php
                                                       $wh['location_id']=$area_edit[0]->parent;
                                                       $wh['label']='city';
                                                       $ct=$this->md->my_select('tbl_location','*',$wh);
                                                       foreach ($ct as $city)
                                                       {
                                                           ?>
                                                         <option value="<?php echo $city->location_id;?>" <?php 
                                                         if (!isset($success) && $this->input->post('state'))
                                                        {
                                                            echo set_select('city',$data->location_id);
                                                        } else
                                                        {
                                                            if($area_edit[0]->parent==$city->location_id)
                                                            {
                                                                echo 'selected';   
                                                            }
                                                        }
                                                        ?>><?php echo $city->name;?></option>
                                                       <?php
                                                       }?>
                                                        
                                                      

                                                    </select> 
                                                    <div class="er"><?php echo form_error('city');?></div>
                                                    <br>

                                                    <label >Area Name</label>
                                                    <br>
                                                    <input type="text" name="area" check_control="alpha" class="form-control"  placeholder="Enter area" value="<?php
                                                    if(!isset($success) && set_value('area'))
                                                    {
                                                        echo set_value('area');
                                                    } else 
                                                    {
                                                        echo $area_edit[0]->name;
                                                    }?>">
                                                    
                                                    <div class="er"><?php echo form_error('area');?></div><br>
                                                    <label >Pincode</label>
                                                    <br>
                                                    <input type="text" name="pincode" check_control="number" class="form-control"  placeholder="Enter pincode" value="<?php
                                                    if(!isset($success) && set_value('pincode'))
                                                    {
                                                        echo set_value('pincode');
                                                    } else 
                                                    {
                                                        echo $area_edit[0]->pincode;
                                                    }?>">
                                                    <div class="er"><?php echo form_error('pincode');?></div>
                                                </div>

                                                <br>
                                                 <input type="submit" name="update"  value="Update Area" class="btn btn-primary">&nbsp;&nbsp;
                                                <input type="reset" name="reset"  value="Reset" class="btn btn-light">
                                            </form>
                                           
                                        </div>
                                    </div>
                                </div>
                                <?php
                                   }
                                else
                                {?>
                                <div class="col-xl-6 select-wrapper selects-contant">
                                    <div class="card card-statistics">

                                        <div class="card-body">
                                            <form method="post" action="">
                                                <div class="form-group" >


                                                    <label >State</label>
                                                    <br>
                                                    <select onchange="set_combo('city',this.value);" name="state" class="js-basic-single form-control" >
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
                                                    <br>

                                                    <label >City</label>
                                                    <br>
                                                    <select id="city" class="js-basic-single form-control"  name="city">
                                                         <option value="">Select City</option>
                                                      

                                                    </select> 
                                                    <div class="er"><?php echo form_error('city');?></div>
                                                    <br>

                                                    <label >Area Name</label>
                                                    <br>
                                                    <input type="text" name="area" check_control="alpha" class="form-control"  placeholder="Enter area" value="<?php
                                                    if(!isset($success) && set_value('area'))
                                                    {
                                                        echo set_value('area');
                                                    }?>">
                                                    
                                                    <div class="er"><?php echo form_error('area');?></div><br>
                                                    <label >Pincode</label>
                                                    <br>
                                                    <input type="text" name="pincode" check_control="number" class="form-control"  placeholder="Enter pincode" value="<?php
                                                    if(!isset($success) && set_value('pincode'))
                                                    {
                                                        echo set_value('pincode');
                                                    }?>">
                                                    <div class="er"><?php echo form_error('pincode');?></div>
                                                </div>

                                                <br>
                                                 <input type="submit" name="submit"  value="Add Area" class="btn btn-primary">&nbsp;&nbsp;
                                                <input type="reset" name="reset"  value="Reset" class="btn btn-light">
                                            </form>
                                           
                                        </div>
                                    </div>
                                </div>
                                <?php
                                }
                                ?>
                                <div class="col-12 col-lg-6">
                                    <div class="card card-statistics">
                                        <div class="card-header">
                                            <div class="card-heading">
                                                <h4 class="card-title">Manage Areas</h4>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive ">
                                                <table id="example" class="table table-bordered mb-0 table-hover ">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">State</th>
                                                            <th scope="col">City</th>
                                                            <th scope="col">Area</th> 
                                                            <th>Pincode</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody >
                                                        <?php
                                                        $i="";
                                                        foreach($area_data as $data) {$i++;
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $i;?></td> 
                                                                <td><?php echo $data->state?></td>
                                                                <td><?php echo $data->city;?></td>
                                                                <td><?php echo $data->name;?></td>
                                                                <td><?php echo $data->pincode;?></td>
                                                                <td>
                                                                    <a onclick="$('#md_del').attr('href','<?php echo base_url();?>Delete/area/<?php echo $data->location_id;?>');"  class="text-danger" title="Delete" data-toggle="modal" data-target=".bs-example-modal-md">

                                                                        <i style="font-size: 20px; " class="dripicons dripicons-trash text-danger"></i></a>
                                                                    &nbsp;&nbsp;
                                                                    <a href="<?php echo base_url(); ?>Edit/area/<?php echo $data->location_id;?>" class="" title="Edit">
                                                                        <i  style="font-size: 17px; color: #8e54e9; border:1px solid #8e54e9; border-radius: 4px; padding: 2px;" class="ti ti-pencil ">

                                                                        </i></a>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- end row -->
                            <!-- event Modal -->

                        </div>
                        <!-- end container-fluid -->
                    </div>

                    <!-- end app-main -->
                </div>
                <!-- end app-container -->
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
                    <i class="fa fa-warning"></i>&nbsp;&nbsp;
                    <b>
                           <b>
                          <?php echo $err;
                           
                           }
                           ?>
                    </b>
                </div><?php }?>
                <!-- begin footer -->
                <?php
                $this->load->view('admin/footer');
                ?>
                <!-- end footer -->
            </div>
            <!-- end app-wrap -->
        </div>
        <div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div>
                        <center>
                            <div class="fe fe-alert-circle text-danger animated bounce infinite" style="font-size: 80px;"></div>

                            <br>
                            <h3 style="font-size: 17px;">Do you really want to Delete this Area?</h3>

                            <p>Area Will be Deleted and you can't revert it.</p><br>


                            <a  id="md_del" class="btn btn-primary">Yes,Delete it</a>&nbsp;&nbsp;
                            <button type="reset" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <br>
                            <br>
                        </center>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal --
        <!-- end app -->

        <!-- plugins -->
        <?php
        $this->load->view('admin/footerscript');
        ?>
        <script>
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
