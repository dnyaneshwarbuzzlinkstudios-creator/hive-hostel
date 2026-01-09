<!--  Title -->
    <title><?php echo $metatitle ?> | Hive Luxury Residences</title>
    <!--  Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="keywords" content="hostels near me" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!--  Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('front/assets/img/siteicon.ico') ?>" />
    <!-- Core Css -->
    <link  id="themeColors"  rel="stylesheet" href="<?php echo base_url('back/dist/css/style.min.css') ?>" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/owl.carousel/dist/assets/owl.carousel.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/select2/dist/css/select2.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" integrity="sha384-4LISF5TTJX/fLmGSxO53rV4miRxdg84mZsxmO8Rx5jGtp/LbrixFETvWa5a6sESd" crossorigin="anonymous">
    
    <link rel="apple-touch-icon" sizes="180x180"
          href="<?= base_url('images/apple-touch-icon.png') ?>">
    
    <link rel="icon" type="image/png" sizes="32x32"
          href="<?= base_url('images/favicon-32x32.png') ?>">
    
    <link rel="icon" type="image/png" sizes="16x16"
          href="<?= base_url('images/favicon-16x16.png') ?>">

<style>
.text-right
{
    text-align:right !important;
}
.filtercolmn {
background: #49beff17 !important;
padding: 15px;
box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
margin-bottom: 30px;
}

.fw600 {
	font-weight: 600 !important;
}

.bg-warning-soft {
	background: #ffc10710 !important;
}

.body-wrapper>.container-fluid {
	max-width: 1300px;
}
/*.table-responsive {*/
    /*overflow-x: clip !important;*/
/*    overflow-y: clip !important;*/
/*    -webkit-overflow-scrolling: touch;*/
/*}*/
div.dataTables_wrapper div.dataTables_paginate {
	margin-bottom: 22px;
}

.brand-logo {
	border-bottom: 1px solid #ebeaea;
	margin-bottom: 5px;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
	background-color: #ebf3fe;
	color: black;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
	border: solid #e4e9f2 1px;
	outline: 0;
}

.fw600 {
	font-weight: 600;
}

.sidebar-nav ul .sidebar-item .sidebar-link {
	color: #000000;
}

table {
	white-space: nowrap;
}
.pagination {
	display: flex;
	list-style: none;
	padding: 0;
	align-content: flex-start;
	flex-wrap: wrap;
}

li.pagination-item {
	height: 40px;
}

.pagination a {
	text-decoration: none;
	color: #2C5C83;
	background: #fff;
	padding: 8px 12px;
	margin: 2px;
	border: 1px solid #2C5C83;
	border-radius: 4px;
	transition: background-color 0.3s;
}

.pagination a:hover {
	background-color: #2C5C83;
	color: #fff;
	border: 1px solid #2C5C83;
}

.pagination .active a {
	background-color: #2c5c83;
	color: #f9f9f9;
}

.pagination .disabled {
	color: #ccc;
	pointer-events: none;
}

.pagination-container {
	display: flex;
	justify-content: center;
}
 /* Basic Pagination Styles End*/
.table {
	--bs-table-color-type: initial;
	--bs-table-bg-type: initial;
	--bs-table-color-state: initial;
	--bs-table-bg-state: initial;
	--bs-table-color: #000000;
	--bs-table-bg: var(--bs-body-bg);
	--bs-table-border-color: #ebf1f6;
	--bs-table-accent-bg: transparent;
	--bs-table-striped-color: var(--bs-body-color);
	--bs-table-striped-bg: #EAEFF4;
	--bs-table-active-color: var(--bs-body-color);
	--bs-table-active-bg: rgba(0, 0, 0, 0.1);
	--bs-table-hover-color: var(--bs-body-color);
	--bs-table-hover-bg: #F6F9FC;
	width: 100%;
	margin-bottom: 1rem;
	vertical-align: top;
	border-color: var(--bs-table-border-color);
}

.sidebar-nav ul .sidebar-item.selected>.sidebar-link, .sidebar-nav ul .sidebar-item.selected>.sidebar-link.active, .sidebar-nav ul .sidebar-item>.sidebar-link.active {
	background-color: #000;
	color: #fff;
}



.table-responsive .dataTables_wrapper .dataTables_paginate .paginate_button {
	cursor: pointer;
}

tr.sticky-head {
	background-color: #ecf2ff !important;
	position: sticky;
	top: 0;
	z-index: 2;
}

.sticky-head th {
	background-color: #ecf2ff !important;
}

.sticky-name {
	position: sticky;
	left: 0;
	z-index: 1;
}

th.sticky-name {
	z-index: 3;
}

td.sticky-name {
	background-color: #ecf2ff !important;
}

.table-container {
	width: 100%;
	overflow: scroll;
	max-height: 500px;
	position: relative;
}
.btn-danger {
    --bs-btn-color: #fff;
    --bs-btn-bg: #ff2b2b;
    --bs-btn-border-color: #ff2b2b;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #c93333;
    --bs-btn-hover-border-color: #c86e56;
    --bs-btn-focus-shadow-rgb: 251,155,129;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #c93333;
    --bs-btn-active-border-color: #bc6750;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #ff2b2b;
    --bs-btn-disabled-border-color: #ff2b2b;
    font-size:12px !important;
}
.radial-gradient::before{
    background: white;
}
.btn-primary{
    font-weight: 400;
    font-family: 'Montserrat', sans-serif;
    text-transform: uppercase;
    background: #000 !important;
    color: #fff;
    /*padding: 13px 12px;*/
    margin: 0;
    position: relative;
    font-size: 12px;
    letter-spacing: 1px;
    /*border-radius: 10px;*/
    border:none;
}
.btn-primary:hover{
    font-weight: 400;
    font-family: 'Montserrat', sans-serif;
    text-transform: uppercase;
    color: #fff;
    /*padding: 13px 12px;*/
    margin: 0;
    position: relative;
    font-size: 12px;
    letter-spacing: 1px;
    /*border-radius: 10px;*/
    background: #ab8a62 !important;
    transition: all 0.3s ease;
    border:none;
}
.left-sidebar .scroll-sidebar {
    padding: 10px 24px !important;
}
.sidebar-nav ul .sidebar-item .sidebar-link:hover {
    background-color: #f9f3ed;
    color: #ab8a62;
}
.sidebar-nav ul .sidebar-item .first-level .sidebar-item .sidebar-link:hover{
    color:#ab8a62 !important;;
}
.sidebar-nav ul .sidebar-item .first-level .sidebar-item .sidebar-link.active{
     color:#ab8a62 !important;
}
.bg-light-info{
    background-color: #f9f3ed !important;
}
@media (min-width: 576px) {
    .modal-dialog {
        max-width: var(--bs-modal-width);
        margin-right: auto;
        margin-left: auto;
        width: 400px;
    }
}
.modal-body h5{
    font-size:16px;
}
.leaf-image {
    position: absolute;
    top: 0;
    right: 0;
    width: 500px;
    z-index: 1;
    opacity: 0.9;
}
.leaf-image-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 500px;
    z-index: 1;
    opacity: 0.9;
}
.cke_notifications_area {
    pointer-events: none;
    display: none;
}
</style>