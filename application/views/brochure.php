<!doctype html>
<html class=""> 


    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">	
        <title>Brochure || Sweet Living</title>

        <?php
        $this->load->view('head');
        ?>
        <style>
            .image
            {

                background-image: url("../assets/images/brochure/2.jpeg");
                background-size:100% 100%;
                background-repeat: no-repeat;
                height:1200px;

                width:100%;

            }
            .pr
            {
                color: black;
                padding-top: 310px;
                padding-left: 150px;
                font-size: 20px;
            }
            .price
            {
                color: #fff;
                font-size: 35px;
                padding-top: 70px;
                padding-left: 100px;
            }
            .con
            {
                color: black;
                padding-top: 480px;
                padding-left: 140px;
                font-size: 20px;
                text-align: justify;
            }
            .contact
            {
                color: #fff;
                padding-top: 60px;

                padding-left: 10px;
                font-size: 25px;
                text-align: left;
            }
            .name
            {
                color: #fff;
                font-size: 40px;

                padding-top: 350px;
                padding-bottom: 0px;
            }
            .add
            {
                color: black;
                text-align: justify;
                padding-left: 150px;
                padding-top: 40px;
                font-size: 20px;
            }
            .address
            {
                color: #fff;
                padding-top: 60px;
                font-size: 25px;
                text-align: justify;
            }
            .cont
            {
                padding-top: 300px;
                padding-left: 60px;
                font-size: 30px;
            }
            .contt
            {
                padding-left: 60px;
                font-size: 20px;
            }
            .mail
            {
                padding-left: 60px;
                font-size: 20px;
            }

            .img
            {
                color: #79B445;
                font-size: 30px;
                padding-top: 70px;
            }
            .msg
            {
                color: #79B445;
                font-size: 30px;
                text-align: left;
                padding-right: 400px;
                padding-top: 40px;
            }

            .images{
                margin-bottom:10px;
                border: 2px solid #79B445;
                border-radius: 10%;

            }
        </style>
    </head>


    <body >
        <!-- LOADER -->
        <div style="padding-bottom:20px;" >
            <!--<div id="editor"></div>-->
            <a href="<?php echo base_url(); ?>Buy-Property-Detail/<?php echo $this->uri->segment(2); ?>" style="margin-left:90%;"><i class="fa fa-close" style="font-size:40px;"></i></a>
            <br>
            <button  onclick='printDiv();' class="btn dfltbtn" style="margin-left:71%;">Print</button> &nbsp;&nbsp;&nbsp;

            <button onclick="getPDF();"  class="btn dfltbtn">Download</button> 
        </div>

        <div class="container" id="brochure">

            <div class="image" >
                <div class="row">
                    <div class="col-md-12">

                        <?php
                        foreach ($property as $data) {
                            ?>
                            <div class="col-md-4">
                                <p class="pr">Price</p>
                                <p class="price">&#8377;<?php echo $data->expected_price; ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="con">Contact Dealer</p>
                                <p class="contact"><?php
                                    $wh['seller_id'] = $data->seller_id;
                                    $data1 = $this->md->my_select('tbl_seller', '*', $wh);

                                    echo "+91 " . $data1[0]->contact_no . "<br>";
                                    echo $data1[0]->email;
                                    ?></p>

                            </div>
                            <div class="col-md-4">
                                <p  class="name"><?php echo $data->name; ?></p>
                            </div>



                            <?php
                        }
                        ?>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">

                        <?php
                        foreach ($property as $data) {
                            $photo = explode(",", $data->photos);
                            $count = count($photo);
                            ?>
                            <div class="col-md-8">
    <!--                             <p class="de">Dealer :</p>
                                 <p class="dealer"><?php echo $data1[0]->company_name; ?></p>-->
                                <p class="img">
                                <p class="msg">LOOKING FOR IDEAL PROPERTY IN YOUR CITY OR AREA?</p>
                                <?php
                                for ($i = 0; $i < $count; $i++) {
                                    ?>

                                    <img  class="images" src="<?php echo base_url($photo[$i]); ?>" alt="<?php echo $data->name; ?>" style="width:200px;height: 200px;"> 

                                    <?php
                                }
                                ?>
                                </p>

                            </div>

                            <div class="col-md-4">
                                <p class="add">Address</p>
                                <p class="address"><?php echo $data->address; ?></p>
                                <p class="cont">Contact Us:</p>
                                <p class="contt">+91 7567680754</p>
                                <p class="mail">sweetliving2288@gmail.com</p>
                                <p class="mail">www.sweetliving.com</p>
                            </div>



                            <?php
                        }
                        ?>
                    </div>

                </div>

            </div>

        </div>




        <?php
        $this->load->view('footerscript');
        ?>
        <script type="text/javascript">
            function printDiv()
            {

                var divToPrint = document.getElementById('brochure');

                var newWin = window.open('', 'Print-Window');

                newWin.document.open();

                newWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');

                newWin.document.close();

                setTimeout(function () {
                    newWin.close();
                }, 10);

            }

        </script>

        <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
        <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

        <script type="text/javascript">

            function getPDF() {

                var HTML_Width = $("#brochure").width();
                var HTML_Height = $("#brochure").height();
                var top_left_margin = 15;
                var PDF_Width = HTML_Width + (top_left_margin * 2);
                var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
                var canvas_image_width = HTML_Width;
                var canvas_image_height = HTML_Height;

                var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;


                html2canvas($("#brochure")[0], {allowTaint: true}).then(function (canvas) {
                    canvas.getContext('2d');

                    console.log(canvas.height + "  " + canvas.width);


                    var imgData = canvas.toDataURL("image/jpeg", 1.0);
                    var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
                    pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);


                    for (var i = 1; i <= totalPDFPages; i++) {
                        pdf.addPage(PDF_Width, PDF_Height);
                        pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height * i) + (top_left_margin * 4), canvas_image_width, canvas_image_height);
                    }

                    pdf.save("HTML-Document.pdf");
                });
            }
            ;




            var doc = new jsPDF();
            var specialElementHandlers = {
                '#editor': function (element, renderer) {
                    return true;
                }
            };

            $('#cmd1').click(function () {
                doc.fromHTML($('#brochure').html(), 15, 15, {
                    'width': 170,
                    'elementHandlers': specialElementHandlers
                });
                doc.save('sample-file.pdf');

//    alert('dd');
//                var options = {
//                    'width': 170,
//                    'elementHandlers': specialElementHandlers
//                };
//                var pdf = new jsPDF('p', 'pt', 'a4');
//                var pdf.addHTML($("#brochure"), 15, 15, options, function () {
//                    pdf.save('pageContent.pdf');
//                });
            });


        </script>
    </body>

</html>