<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;

$event->event_date ? $event->event_date->format('d-m-Y') : '';
?>

<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <ol class="mb-0">
            <li>
              <?= htmlspecialchars_decode(
                  $this->Html->link(
                      '<i class="tm-icon zmdi zmdi-home"></i> Home',
                      '/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Events - Edit</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-arrow-left"></i> Back',
                  ['action'=>'index'],
                  ['class' => 'btn btn-sm btn-warning']
              )
          ); ?>
        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section id="contact" class="contact section">
     

  <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center">
          <div class="col-md-8 col-lg-6">

            <div class="form-wrapper bg-white p-4 shadow rounded" data-aos="fade-up" data-aos-delay="400">
              
            <?php echo $this->Form->create($event,['id'=>'eventform','class'=>'needs-validation', 'name'=>'eventform', 'novalidate'=>'novalidate']);?>

              
                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('type', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>['meeting'=>'Meeting', 'announcement'=>'Announcement', 'show'=>'Show', 'programm'=>'Programm'],'empty'=>' -- Select Type * -- ','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Event Type *",'required'=>true, 'id'=>"type"));  ?>
                      <div class="invalid-feedback">
                        Select Event Type
                      </div>

                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('event_date',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Event Date * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"event_date",'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Event Date *", 'value'=>$event->event_date ? $event->event_date->format('d-m-Y') : '']);?>
                      <div class="invalid-feedback">
                        Select Event Date
                      </div>

                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('title',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Title *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Title *"]);?>
                      <div class="invalid-feedback">
                        Enter Event Title
                      </div>

                    </div>
                  </div>

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('description',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>4, 'placeholder'=>"Description",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Description *", 'id'=>"description"]);?>
                      <div class="invalid-feedback">
                        Enter description
                      </div>

                    </div>
                  </div>

                  <div class="card mt-3">
                    <div class="card-header">WhatsApp Defaults (optional)</div>
                    <div class="card-body">
                      <div class="mb-3">
                        <label class="form-label">Default Text Message</label>
                        <?= $this->Form->control('wa_text_message', [
                          'type' => 'textarea',
                          'templates' => ['inputContainer' => '{{content}}'],
                          'class' => 'form-control input-sm',
                          'rows' => 3,
                          'label' => false,
                          'value' => $event->wa_text_message ?? '',
                          'placeholder' => 'This text can be used when sending WhatsApp messages for this event'
                        ]) ?>
                      </div>
                      <div class="row g-2">
                        <div class="col-md-6">
                          <label class="form-label">Template Name</label>
                          <?= $this->Form->control('wa_template_name', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'class' => 'form-control input-sm',
                            'label' => false,
                            'value' => $event->wa_template_name ?? '',
                            'placeholder' => 'Approved template name in WhatsApp Business Manager'
                          ]) ?>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Language Code</label>
                          <?= $this->Form->control('wa_language', [
                            'templates' => ['inputContainer' => '{{content}}'],
                            'class' => 'form-control input-sm',
                            'label' => false,
                            'value' => $event->wa_language ?? 'en_US',
                            'placeholder' => 'e.g., en_US, hi'
                          ]) ?>
                        </div>
                      </div>
                      <div class="form-text">These values are optional and will prefill the WhatsApp bulk send page for this event.</div>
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

        </div>

  </div>
      

</section>


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->
<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">

  flatpickr("#event_date", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
  }); 
   
  (() => {
    'use strict';    

    const eventform = document.querySelectorAll('#eventform');
    Array.from(eventform).forEach(form => {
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

