<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <title>
        <?php echo __("site_title_sitemana"); ?>
    </title>
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/style.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/bootstrap.min.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/font-awesome/css/font-awesome.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/footable/footable.core.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/animate.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/iCheck/custom.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/dropzone/basic.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/dropzone/dropzone.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/jasny/jasny-bootstrap.min.css' ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/codemirror/codemirror.css' ?>" rel="stylesheet" type="text/css" />

    <link href="<?php echo getConfig('siteUrl', $sAppName) . '/css/plugins/select2/select2.min.css' ?>" rel="stylesheet" />


    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:400,300,500,700">

    <!-- this is for logout button -->
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            background-color: #333;
            overflow: hidden;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        nav li {
            float: left;
        }

        nav a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        nav a:hover {
            background-color: #ddd;
            color: black;
        }

        /* Box styles for the Log Out link */
        .navbar-nav .logout-link {
            padding: 8px 16px;
            border: 1px solid #fff;
            border-radius: 5px;
        }
    </style>
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            /* Adjust the width as needed */
            height: 20px;
            /* Adjust the height as needed */
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            /* Adjust the height of the slider button */
            width: 16px;
            /* Adjust the width of the slider button */
            left: 2px;
            /* Adjust the left position of the slider button */
            bottom: 2px;
            /* Adjust the bottom position of the slider button */
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #4CAF50;
            /* Green when on */
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #4CAF50;
            /* Green glow on focus */
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(20px);
            /* Adjust the translation for checked state */
            -ms-transform: translateX(20px);
            transform: translateX(20px);
            background-color: #fff;
            /* White when on */
        }

        input:not(:checked)+.slider {
            background-color: #FF0000;
            /* Red when off */
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 20px;
            /* Adjust the border-radius for rounded corners */
        }

        .slider.round:before {
            border-radius: 50%;
        }
    </style>



</head>

<body>