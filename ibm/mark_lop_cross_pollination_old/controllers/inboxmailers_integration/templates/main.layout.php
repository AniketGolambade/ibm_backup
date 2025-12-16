<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
        <title>
            <?php echo __("site_title");?>
        </title>
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/style.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/bootstrap.min.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/font-awesome/css/font-awesome.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/footable/footable.core.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/animate.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/iCheck/custom.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/dropzone/basic.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/dropzone/dropzone.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/jasny/jasny-bootstrap.min.css' ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/codemirror/codemirror.css' ?>" rel="stylesheet" type="text/css" />
       
        <link href="<?php echo getConfig('siteUrl',$sAppName).'/css/plugins/select2/select2.min.css' ?>" rel="stylesheet" />
        

        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:400,300,500,700">
        
    </head>
    <body>
        <?php
            eval('$oMainController->call'.$sAction.'();');
        ?> 
        <script src="<?php echo getconfig('siteUrl').'/js/jquery-3.1.1.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/popper.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/bootstrap.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/metisMenu/jquery.metisMenu.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/slimscroll/jquery.slimscroll.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/footable/footable.all.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/inspinia.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/pace/pace.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/iCheck/icheck.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/jasny/jasny-bootstrap.min.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/dropzone/dropzone.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/codemirror/codemirror.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/codemirror/mode/xml/xml.js'?>"></script>
        <script src="<?php echo getconfig('siteUrl').'/js/plugins/select2/select2.full.min.js'?>"></script>

         <!-- Page-Level Scripts -->
        <script>
            $(document).ready(function() {

                $('.footable').footable();
                $('.footable2').footable();
                //
                $('.js-example-basic-multiple').select2({
                    allowClear: true
                });
            });

        </script> 
        <script>
            $(document).ready(function () {
                $('.i-checks').iCheck({
                    checkboxClass: 'icheckbox_square-green',
                    radioClass: 'iradio_square-green',
                });
            });
        </script>
         <script>
                Dropzone.options.dropzoneForm = {
                    paramName: "file", // The name that will be used to transfer the file
                    maxFilesize: 2, // MB
                    dictDefaultMessage: "<strong>Drop files here or click to upload. </strong></br> (This is just a demo dropzone. Selected files are not actually uploaded.)"
                };

                $(document).ready(function(){

                    var editor_one = CodeMirror.fromTextArea(document.getElementById("code1"), {
                        lineNumbers: true,
                        matchBrackets: true
                    });

                    var editor_two = CodeMirror.fromTextArea(document.getElementById("code2"), {
                        lineNumbers: true,
                        matchBrackets: true
                    });

                    var editor_two = CodeMirror.fromTextArea(document.getElementById("code3"), {
                        lineNumbers: true,
                        matchBrackets: true
                    });

                    var editor_two = CodeMirror.fromTextArea(document.getElementById("code4"), {
                        lineNumbers: true,
                        matchBrackets: true
                    });


                    $('.custom-file-input').on('change', function() {
                        let fileName = $(this).val().split('\\').pop();
                        $(this).next('.custom-file-label').addClass("selected").html(fileName);
                    });

               });
            </script>  
    </body>
</html>



  
