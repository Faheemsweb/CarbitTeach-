<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta charset="UTF-8">
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge"><![endif]-->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('frontend/images/logo/logo.png') }}" rel="shortcut icon">
    <title>CorbitTech The Name Of Trust</title>

    <!--====== Google Font ======-->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800" rel="stylesheet">

    <!--====== Vendor Css ======-->
    <link rel="stylesheet" href="{{ asset('frontend/css/vendor.css') }}">

    <!--====== Utility-Spacing ======-->
    <link rel="stylesheet" href="{{ asset('frontend/css/utility.css') }}">

    <!--====== App ======-->
    <link rel="stylesheet" href="{{ asset('frontend/css/app.css') }}">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



</head>
<body class="config">
    <div class="rc-cart-overlay"></div>
<div id="neo-site-loader">
    <div class="neo-laptop-wrap">
        <div class="neo-laptop-screen">
        <div class="neo-screen-text">
            <h1 id="neo-type-title"></h1>
            <p id="neo-type-sub"></p>
        </div>
        </div>
        <div class="neo-laptop-base"></div>
    </div>
    </div>


    <!--====== Main App ======-->
    <div id="app">

        <!--====== Main Header ======-->
        <header class="header--style-1">


            @include('Frontend.layout.nav')
        </header>
        <!--====== End - Main Header ======-->
<!-- WhatsApp Floating Button -->
<!-- WhatsApp Floating Button -->
<a href="https://wa.me/923082831237" 
   target="_blank" 
   class="whatsapp_float">
    <img src="{{ asset('frontend/images/slider/whatsap.png') }}" alt="Chat on WhatsApp" />
</a>
