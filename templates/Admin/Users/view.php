<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->

<div class="page-title">

   <!--<nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><?php //echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
        <li class="current">Members</li>
      </ol>
    </div>
  </nav> -->
</div>

<!-- End Page Title -->


<section class="section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Members View</h2>
       
  </div>
  <!-- End Section Title -->       

  <div class="container" data-aos="fade-up" data-aos-delay="100"> 

  </div>
      

</section>






<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
  (() => {
    'use strict';    
      
  

  })();

function confirmdelete(userID) {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'Want to Delete this Member! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {      
      window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}

</script>

