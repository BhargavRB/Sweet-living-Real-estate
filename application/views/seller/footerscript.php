 <script src="<?php echo base_url();?>seller-assets/js/vendors.min.js"></script>

    <!-- page js -->
    <script src="<?php echo base_url();?>seller-assets/vendors/chartjs/Chart.min.js"></script>
    <script src="<?php echo base_url();?>seller-assets/js/pages/dashboard-default.js"></script>

    <!-- Core JS -->
    <script src="<?php echo base_url();?>seller-assets/js/app.min.js"></script>
<script src="<?php echo base_url();?>seller-assets/js1/jquery-3.4.1.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/buttons.flash.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/jszip.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/pdfmake.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/vfs_fonts.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/buttons.html5.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/buttons.print.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>seller-assets/js1/myjs.js" type="text/javascript"></script>
    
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
}</script>
    <script type="text/javascript">
        var base_url="http://localhost/Sweetliving/";

function set_combo1(action,id)
{
    $data={action:action,id:id};
    
    var path= base_url + 'Backend/' + action + '/';
    
    $.post(path,$data,function(output)
    {
       $("#" + action).html(output);
       
       if(id==1)
       {
          $('#bhk').removeClass('d-none');
          
       }
       else
       {
         $('#bhk').addClass('d-none');   
       }
    });
    
}</script>
<script type="text/javascript">

</script>
<script type="text/javascript">
    $(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {

        if (input.files) {
            var filesAmount = input.files.length;

            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();

                reader.onload = function(event) {
                    $($.parseHTML('<img>')).attr('src', event.target.result).attr("width","100px").appendTo(placeToInsertImagePreview);
                }

                reader.readAsDataURL(input.files[i]);
            }
        }

    };

    $('#add_property').on('change', function() {
        imagesPreview(this, 'div.file_preview');
    });
});</script>
    <!-- page js -->
    
    <!-- Core JS -->
        <script type="text/javascript">
            $(document).ready(function () {
                $('#example').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'pdf', 'print'
                    ]
                });
            });
        </script>
        <!--data table end-->

        <!--validation start-->

        <script type="text/javascript">
            $("input[check_control]").keypress(function (e) {
                if ($(this).attr("check_control") == "alpha") {
                    var regex = new RegExp("^[a-zA-Z ]+$");
                } else if ($(this).attr("check_control") == "number") {
                    var regex = new RegExp("^[0-9]+$");
                } else {
                    var regex = new RegExp("^[a-zA-Z0-9.@_]+$");
                }

                var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
                if (regex.test(str)) {
                    $(this).removeClass("form_error").addClass("form_valid");
                    return true;
                } else {
                    $(this).removeClass("form_valid").addClass("form_error");
                }

                e.preventDefault();
                return false;
            });

            $("input[check_control]").blur(function () {

                var val = this.value;
                if (val == "") {
                    $(this).removeClass("form_valid").addClass("form_error");
                } else {
                    $(this).removeClass("form_error").addClass("form_valid");
                }
            });
            
            
        </script>
