<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('UserRegistrationData'); //print_r($userData); //exit;
?>

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
            <li class="current">Parichay Patra -  Online Registration</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Parichay Patra -  Online Registration</h2>
        <!-- <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>-->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-12">
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">

              <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>  
 	
 	            <?php echo $this->Form->create($user,['id'=>'registerform','class'=>'needs-validation', 'name'=>'registerform', 'novalidate'=>'novalidate']);?>
             
              <!-- <form action="forms/contact.php" method="post" role="form" class="php-email-form"> -->
                <div class="row">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Full Name*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['full_name'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Full Name.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-6 form-group">

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('username',['type'=>"email",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"Email address*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$userData['username'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Email.
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Mobile Number*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['mobile'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a mobile Number.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('user_detail.gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Male'=>'Male', 'Female'=>'Female'),'empty'=>' -- Select Gender* -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true, 'value'=>$userData['user_detail']['gender'] ?? ''));  ?>
                      <div class="invalid-feedback">
                        Please select gender.
                      </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">
                  <h5>Gotra Details <h3>
                </div>
                  
                <div class="row ">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.gotra',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Gotra*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['gotra'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Gotra.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.upjati',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Upjati*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['upjati'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Upjati.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Marwad Gaon*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['marwad_gaon'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Marwad Gaon.
                      </div>

                    </div>

                  </div>

                  

                </div>

                <div class="row mt-3">
                  <h5>Full Postal Address <h3>
                </div>
                
                <div class="row">
                  
                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.plot_no',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Plot Number*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['plot_no'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Plot Number.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.ward_road',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Ward Number / Road*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['ward_road'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Ward Number / Road.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.mukkam',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Mukkam*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['mukkam'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Mukkam.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Sub District*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['sub_district'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Sub District.
                      </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">
                  
                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"District*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['district'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a District.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.prant',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Prant*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['prant'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Prant.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Pincode*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['pincode'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Pincode.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Complete Address*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['address'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Complete address.
                      </div>

                    </div>

                  </div>


                </div>



                <div class="row mt-3">
                  

                  <div class="form-group mt-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                      <!-- <textarea class="form-control" name="message" rows="6" placeholder="Write a message*" required=""></textarea> -->
                       <?php echo $this->Form->input('user_detail.aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"About Yourself ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'value'=>$userData['user_detail']['aboutme'] ?? '']);?>
                    </div>
                  </div>
                  <div class="my-3">
                    
                  </div> 
                  <div class="text-center">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> &nbsp; &nbsp;
                    <?php echo $this->Form->button(__('Next'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->

<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script>
  (() => {
    'use strict';

    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add('was-validated');
      }, false);
    });
  })();

function confirmClearAll() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'You want to clear all this parichay details ! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, clear it!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}

</script>

