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
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">लॉगिन करें</li>
          </ol>
        </div>
      </nav>

            
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>लॉगिन करें</h2>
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
              
            <?php echo $this->Form->create(null,['id'=>'loginform','class'=>'needs-validation', 'name'=>'loginform', 'novalidate'=>'novalidate']);?>

              
                

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('username',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Username *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Username *"]);?>
                      <div class="invalid-feedback">
                        Username
                      </div>

                    </div>
                  </div>

               

                <div class="mb-3">   
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-lock"></i></span>
                      
                      <?php echo $this->Form->input('password',['type'=>"password",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"Password*",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Password *"]);?>
                      <div class="invalid-feedback">
                        Password
                      </div>
                    </div>
                 

                </div>

                <div class="mb-3">
                  
                  <div class="text-center">
                    <?php echo $this->Form->button(__('लॉगिन करें'),['class'=>'btn btn-login btn-danger btn-float']); ?>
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

    const loginform = document.querySelectorAll('#loginform');
    Array.from(loginform).forEach(form => {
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
            title: 'कृपया सभी आवश्यक फ़ील्ड भरें',
            text: 'फ़ॉर्म को सबमिट करने से पहले सभी ज़रूरी जानकारी भरना आवश्यक है।',
            confirmButtonText: 'ठीक है',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          

          Swal.fire({
            title: 'क्या आप सुनिश्चित हैं?',
            text: 'क्या आप वाकई यह सभी विवरण सबमिट करना चाहते हैं?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'हाँ, सबमिट करें!',
            cancelButtonText: 'रद्द करें',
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

