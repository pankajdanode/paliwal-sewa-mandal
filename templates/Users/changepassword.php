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
            <li class="current">Change Password</li>
          </ol>
        </div>
      </nav>

            
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Change Password</h2>
      </div><!-- End Section Title -->

      <div class="container" style="" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center">
          <div class="col-md-6 col-lg-4">

            <div class="form-wrapper bg-white p-4 shadow rounded" data-aos="fade-up" data-aos-delay="400">
              
            <?php echo $this->Form->create($user,['id'=>'changepasswordform','class'=>'needs-validation', 'name'=>'changepasswordform', 'novalidate'=>'novalidate']);?>

              
                
                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-lock"></i></span>
                      
                      <?php echo $this->Form->input('password',['type'=>"password",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"New Password*",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"New Password *", 'value'=>'']);?>
                      <div class="invalid-feedback">
                        New assword
                      </div>

                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-lock"></i></span>
                      
                      <?php echo $this->Form->input('confirm_password',['type'=>"password",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"Confirm Password*",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Confirm Password *", 'value'=>'']);?>
                      <div class="invalid-feedback">
                        Confirm Password
                      </div>

                    </div>
                  </div>

               

                

                <div class="mb-3">
                  
                  <div class="text-center">
                    <?php echo $this->Form->button(__('Submit'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              
              <!-- </form> -->
              <?php echo $this->Form->end(); ?>

            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->

<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->

<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
  (() => {
    'use strict';    

    const changepasswordform = document.querySelectorAll('#changepasswordform');
    Array.from(changepasswordform).forEach(form => {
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

