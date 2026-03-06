<?php 
use Cake\Core\Configure;
//$session = $this->request->session();
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
if (isset($userData['type']) && $userData['type'] !='') {
    $userType = $userData['type'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>
    <?= isset($pageTitle) ? h($pageTitle . ' - ') : '' ?>
    <?= h(Configure::read('META_TITLE')) ?>
  </title>

  <meta name="csrfToken" content="<?= $this->request->getAttribute('csrfToken') ?>">
  
  <meta name="description" content="<?php echo Configure::read('META_DESC');?>">
  <meta name="keywords" content="<?php echo Configure::read('META_KEY')?>">

  <!-- Favicons -->
   <link href="/img/favicon.ico" rel="icon">
  <!-- <link href="/invent/assets/img/favicon.png" rel="icon"> -->
  <link href="/invent/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Added Devnagari for hindi and marathi text -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
   <?php echo $this->Html->css('/invent/assets/vendor/bootstrap/css/bootstrap.min.css'); ?> 
   <?php echo $this->Html->css('/invent/assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?> 
   <?php echo $this->Html->css('/invent/assets/vendor/aos/aos.css'); ?> 
   <?php echo $this->Html->css('/invent/assets/vendor/glightbox/css/glightbox.min.css'); ?> 
   <?php echo $this->Html->css('/invent/assets/vendor/swiper/swiper-bundle.min.css'); ?> 

  <!-- Main CSS File -->  
  <?php echo $this->Html->css('/invent/assets/css/main.css'); ?>

  
    
</head>

<body class="index-page">

  <!-- header -->
	<?php echo $this->element('admin-header');?>
	<!-- header -->

  <main class="main">

    <?php //echo $this->Flash->render(); ?>
    <?php echo $this->fetch('content') ?>

  </main>

  <!-- header -->
	<?php echo $this->element('admin-footer');?>
	<!-- header -->

  

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <?php 
  echo $this->Html->script('/invent/assets/vendor/bootstrap/js/bootstrap.bundle.min.js');  
  echo $this->Html->script('/invent/assets/vendor/aos/aos.js');
  echo $this->Html->script('/invent/assets/vendor/glightbox/js/glightbox.min.js');
  echo $this->Html->script('/invent/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js');
  echo $this->Html->script('/invent/assets/vendor/isotope-layout/isotope.pkgd.min.js');
  echo $this->Html->script('/invent/assets/vendor/swiper/swiper-bundle.min.js');
  ?>
 

<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->
<!-- Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<!-- JustValidate -->
<script src="https://cdn.jsdelivr.net/npm/just-validate@latest/dist/just-validate.production.min.js"></script>
<!-- Main JS File -->
<?php 
echo $this->Html->script('/invent/assets/js/main.js'); 
echo $this->Html->script('/js/common.js'); 

/* Ajax Loaded Model forms and behaviours START */
echo $this->Html->script('/js/ajax-form-manager.js'); 
echo $this->Html->script('/js/modal-behaviors.js'); 
/* Ajax Loaded Model forms and behaviours END */

?>

  

</body>

</html>