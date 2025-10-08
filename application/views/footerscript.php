<script src="<?php echo base_url(); ?>assets/libraries/jquery.min.js"></script>	
<script src="<?php echo base_url(); ?>assets/libraries/jquery.easing.min.js"></script><!-- Easing Animation Effect -->
<script src="<?php echo base_url(); ?>assets/libraries/bootstrap/bootstrap.min.js"></script> <!-- Core Bootstrap v3.2.0 -->
<script src="<?php echo base_url(); ?>assets/libraries/modernizr/modernizr.custom.37829.js"></script> <!-- Modernizer -->
<script src="<?php echo base_url(); ?>assets/libraries/jquery.appear.js"></script> <!-- It Loads jQuery when element is appears -->
<script src="<?php echo base_url(); ?>assets/libraries/owl-carousel/owl.carousel.min.js"></script> <!-- Core Owl Carousel CSS File  *	v1.3.3 -->
<script src="<?php echo base_url(); ?>assets/libraries/checkbox/icheck.min.js"></script> <!-- Check box -->
<script src="<?php echo base_url(); ?>assets/libraries/drag-drop/jquery.tmpl.min.js"></script> <!-- Drag Drop file -->
<script src="<?php echo base_url(); ?>assets/libraries/drag-drop/drag-drop.js"></script> <!-- Drag Drop File -->
<script src="<?php echo base_url(); ?>assets/libraries/drag-drop/modernizr.custom.js"></script> <!-- Drag Drop File -->
<script src='http://maps.google.com/maps/api/js?sensor=false'></script>
<script src="<?php echo base_url(); ?>assets/libraries/gmap/jquery.gmap.min.js"></script> <!-- map -->
<script src="<?php echo base_url(); ?>assets/libraries/expanding-search/classie.js"></script> 
<script src="<?php echo base_url(); ?>assets/libraries/expanding-search/uisearch.js"></script>



<!--<script src="<?php echo base_url(); ?>assets/libraries/app.js"></script>-->
<script src="<?php echo base_url(); ?>assets/js1/jquery.magnific-popup.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js1/modernizr.custom.53451.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/dataTables.buttons.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/buttons.flash.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/jszip.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/pdfmake.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/vfs_fonts.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/buttons.html5.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/libraries/js1/buttons.print.min.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.countdownTimer.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.countdownTimer.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/myjs.js"></script>

<!-- Customized Scripts -->
<script src="<?php echo base_url(); ?>assets/js/functions.js" type="text/javascript"></script>

<!--<script src="<?php echo base_url(); ?>assets/js/myjs.js" type="text/javascript" ></script>
<script id="imageTemplate" type="text/x-jquery-tmpl"> 
    <div class="col-md-3 col-sm-3 col-xs-6">
    <div class="imageholder">
    <figure>
    <imgsrc="<?php echo base_url(); ?>assets/${filePath}" alt="${fileName}"/>
    </figure>
    </div>
    </div>
</script>-->
<script type="text/javascript">
    $(document).ready(function () {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'copy', 'print'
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
//optional
    $("input[check_controlx]").keypress(function (e) {
        if ($(this).attr("check_controlx") == "alpha") {
            var regex = new RegExp("^[a-zA-Z ]+$");
        } else if ($(this).attr("check_controlx") == "number") {
            var regex = new RegExp("^[0-9]+$");
        } else {
            var regex = new RegExp("^[a-zA-Z0-9.@_]+$");
        }

        var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
        if (regex.test(str)) {
            $(this).removeClass("form_errorx").addClass("form_validx");
            return true;
        } else {
            $(this).removeClass("form_validx").addClass("form_errorx");
        }

        e.preventDefault();
        return false;
    });

    $("input[check_controlx]").blur(function () {

        var val = this.value;
        if (val == "") {
//                    $(this).removeClass("form_validx").addClass("form_errorx");
        } else {
            $(this).removeClass("form_errorx").addClass("form_validx");
        }
    });

</script>
