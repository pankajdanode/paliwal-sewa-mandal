<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
            <li class="current">Scholarships</li>
          </ol>
        </div>
      </nav>

      
    </div><!-- End Page Title -->


<section id="pricing" class="pricing section light-background">

      <!-- Section Title -->
      <!--<div class="container section-title" data-aos="fade-up">
        <h2>Dashboard</h2>
       
      </div>-->
      <!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 justify-content-center">

        </div>

      </div>

    </section>






<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
  (() => {
    'use strict';    

    const registerform = document.querySelectorAll('#registerform');
    Array.from(registerform).forEach(form => {
      form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          // Bootstrap validation class
          form.classList.add('was-validated');

          // Find the first invalid field
          const firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) {
            // Scroll to the first invalid element smoothly
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Optional: highlight the field (visually if needed)
            firstInvalid.focus({ preventScroll: true }); // focus but don't scroll again
          }

          // Show SweetAlert in Hindi
          Swal.fire({
            icon: 'error',
            title: 'Enter all required fields.',
            text: 'To submmit a form make sure all necessary fields.',
            confirmButtonText: 'OK',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          

          Swal.fire({
            title: 'Are you Sure ?',
            text: 'You want submit this form details?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes!',
            cancelButtonText: 'Cancel',
            customClass: {
              confirmButton: 'btn btn-success me-2',
              cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {              
              form.submit();
              //window.location.href = `/users/clear-parichay-patra/`;

              //return;
            }
          });
        }

        form.classList.add('was-validated');
      }, false);
    });
   
  

  })();

</script>

