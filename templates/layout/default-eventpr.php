<?php 
//$session = $this->request->session();
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
if ($userData) {
    $userType = $userData['type'];
}

?>

<!DOCTYPE html>
<!--[if IE 9 ]><html class="ie9"><![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo METAT.(isset($pageTitle) && $pageTitle !='' ? ' | '.$pageTitle : '');?></title>
        <meta name="description" content="<?php echo (isset($metaDescription) && $metaDescription !='' ? $metaDescription : METAD);?>">
	    <meta name="keywords" content="<?php echo (isset($metaKeywords) && $metaKeywords !='' ? $metaKeywords : METAK);?>">

        <!-- Vendor CSS -->
        <!-- fullcalendar -->
	<?php ///echo $this->Html->css('/admin/vendors/bootgrid/jquery.bootgrid.min.css'); ?>
			
			<!-- animate css -->    
	<?php echo $this->Html->css('/admin/vendors/bower_components/animate.css/animate.min'); ?> 
			
			<!-- sweet alert css -->    
	<?php echo $this->Html->css('/admin/vendors/bower_components/bootstrap-sweetalert/lib/sweet-alert'); ?> 
			    
			<!-- font material -->
	<?php echo $this->Html->css('/admin/vendors/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min'); 
	?>
		
		<?php echo $this->Html->css('/admin/vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min');?>	
			<!-- animate.css -->
	<?php echo $this->Html->css('/admin/vendors/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min'); 	
	?>       
            
        <!-- CSS -->
	<?php
	echo $this->Html->css('/admin/css/app.min.1');
	echo $this->Html->css('/admin/css/app.min.2');
    echo $this->Html->css('/admin/dist/css/style');
    echo $this->Html->css(array('/plugins/magnific-popup/magnific-popup'));
	echo $this->Html->css(array('/admin/vendors/validator/bootstrapValidator.min'));
	echo $this->Html->script('/admin/vendors/bower_components/jquery/dist/jquery.min.js');
	?>
     <!-- favico --> 
	<?php echo $this->Html->meta('favicon.ico','/img/favicon.ico', ['type' => 'icon','rel'=>'icon']); ?>

    <style type="text/css">
    #content {
        padding-left: 0px !important;
    }
    #footer {
        padding-left: 0px !important;
    }
    </style>

    </head>
    <body class="">
        <!-- header -->
		<?php echo $this->element('header');?>
		<!-- header -->
        
        <section id="main" data-layout="layout-1">
            
            <!-- sidebar -->
            
            <?php //echo $this->element('sidebar/front');?>
            <!-- sidebar -->
            <section id="content" class="">
               <?php echo $this->fetch('content');?>
            </section>
        </section>
        
        <!-- footer -->
		<?php echo $this->element('footer');?>
		<!-- footer -->

        <!-- Page Loader -->
        <div class="page-loader">
            <div class="preloader pls-blue">
                <svg class="pl-circular" viewBox="25 25 50 50">
                    <circle class="plc-path" cx="50" cy="50" r="20" />
                </svg>

                <p>Please wait...</p>
            </div>
        </div>
        



       
        <div id="submitLoader"></div>


        <!-- Older IE warning message -->
        <!--[if lt IE 9]>
            <div class="ie-warning">
                <h1 class="c-white">Warning!!</h1>
                <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
                <div class="iew-container">
                    <ul class="iew-download">
                        <li>
                            <a href="http://www.google.com/chrome/">
                                <img src="img/browsers/chrome.png" alt="">
                                <div>Chrome</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.mozilla.org/en-US/firefox/new/">
                                <img src="img/browsers/firefox.png" alt="">
                                <div>Firefox</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://www.opera.com">
                                <img src="img/browsers/opera.png" alt="">
                                <div>Opera</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.apple.com/safari/">
                                <img src="img/browsers/safari.png" alt="">
                                <div>Safari</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                                <img src="img/browsers/ie.png" alt="">
                                <div>IE (New)</div>
                            </a>
                        </li>
                    </ul>
                </div>
                <p>Sorry for the inconvenience!</p>
            </div>   
        <![endif]-->
        
        <!-- Javascript Libraries -->
        
  <?php 
        echo $this->Html->script(array('/admin/vendors/validator/bootstrapValidator.min'));
        echo $this->Html->script('/admin/vendors/bower_components/bootstrap/dist/js/bootstrap.min');
        echo $this->Html->script(array('/plugins/magnific-popup/jquery.magnific-popup'));
		//echo $this->Html->script('/admin/vendors/bower_components/flot/jquery.flot');
		//echo $this->Html->script('/admin/vendors/bower_components/flot/jquery.flot.resize');
		//echo $this->Html->script('/admin/vendors/bower_components/flot.curvedlines/curvedLines');
		//echo $this->Html->script('/admin/vendors/sparklines/jquery.sparkline.min.js');
	
		echo $this->Html->script('/admin/vendors/bower_components/Waves/dist/waves.min');
		echo $this->Html->script('/admin/vendors/bootstrap-growl/bootstrap-growl.min');
		echo $this->Html->script('/admin/vendors/bower_components/bootstrap-sweetalert/lib/sweet-alert.min');
		echo $this->Html->script('/admin/vendors/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min');
?>
		<!-- Placeholder for IE9 -->
        <!--[if IE 9 ]>            
            <?php echo $this->Html->script('/admin/vendors/bower_components/jquery-placeholder/jquery.placeholder.min'); ?> 
        <![endif]-->
<?php 
		echo $this->Html->script('/admin/js/charts');
		echo $this->Html->script('/admin/js/functions.min');
		echo $this->Html->script('/admin/js/demo');		
		echo $this->Html->script('/admin/dist/js/jquery.selectable-list');


?>



  </body>
  </html>