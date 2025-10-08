<script src="<?php echo base_url(); ?>admin-assets/js/vendors.js"></script>

<!-- custom app -->
<script src="<?php echo base_url(); ?>admin-assets/js/app.js"></script>
<script src="https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js"></script>

<script src="<?php echo base_url(); ?>admin-assets/js1/jquery-3.4.1.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/dataTables.buttons.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/buttons.flash.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/jszip.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/pdfmake.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/vfs_fonts.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/buttons.html5.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/buttons.print.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>admin-assets/js1/myjs.js" type="text/javascript"></script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'csv', 'pdf', 'print'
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
