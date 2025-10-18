<?php
use Cake\Core\Configure;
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
            <li class="current"><b>Contacts - Create New</b></li>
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

          <?= $this->Form->create($contact, ['id' => 'contactform', 'class' => 'needs-validation', 'novalidate' => 'novalidate']); ?>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?= $this->Form->control('name', [
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-control input-sm',
                  'placeholder' => 'Full Name *',
                  'label' => false,
                  'required' => true,
                  'id' => 'name',
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Full Name *'
                ]); ?>
                <div class="invalid-feedback">Enter full name</div>
              </div>
            </div>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-flag"></i></span>
                <?= $this->Form->control('country_code', [
                  'type' => 'select',
                  'options' => ['+91' => '+91', '+1' => '+1', '+44' => '+44', '+61' => '+61', '+971' => '+971'],
                  'empty' => false,
                  'default' => '+91',
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-select input-sm',
                  'label' => false,
                  'id' => 'country_code',
                  'required' => true,
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Country Code *'
                ]); ?>
              </div>
            </div>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <?= $this->Form->control('phone', [
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-control input-sm',
                  'placeholder' => 'Phone *',
                  'label' => false,
                  'id' => 'phone',
                  'required' => true,
                  'maxlength' => 10,
                  'pattern' => '\\d{10}',
                  'inputmode' => 'numeric',
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Phone *'
                ]); ?>
                <div class="invalid-feedback">Enter phone number</div>
                <div class="text-danger small"><?= $this->Form->error('phone') ?></div>
              </div>
            </div>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <?= $this->Form->control('phone2', [
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-control input-sm',
                  'placeholder' => 'Alternate Phone (optional)',
                  'label' => false,
                  'id' => 'phone2',
                  'maxlength' => 10,
                  'pattern' => '\\d{10}',
                  'inputmode' => 'numeric',
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Alternate Phone (optional)'
                ]); ?>
              </div>
            </div>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <?= $this->Form->control('email', [
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-control input-sm',
                  'placeholder' => 'Email',
                  'label' => false,
                  'id' => 'email',
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Email'
                ]); ?>
                <div class="text-danger small"><?= $this->Form->error('email') ?></div>
              </div>
            </div>

            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-chat-left-text"></i></span>
                <?= $this->Form->control('contact_information', [
                  'type' => 'textarea',
                  'templates' => ['inputContainer' => '{{content}}'],
                  'class' => 'form-control input-sm',
                  'rows' => 4,
                  'placeholder' => 'Contact Information',
                  'label' => false,
                  'id' => 'contact_information',
                  'data-bs-toggle' => 'tooltip',
                  'data-bs-placement' => 'left',
                  'title' => 'Contact Information'
                ]); ?>
              </div>
            </div>

            <div class="mb-3">
              <div class="text-center">
                <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-login btn-danger btn-float']); ?>
              </div>
            </div>

          <?= $this->Form->end(); ?>

        </div>
      </div>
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
  const contactform = document.querySelectorAll('#contactform');
  Array.from(contactform).forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
        form.classList.add('was-validated');
        const firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) {
          firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
          firstInvalid.focus({ preventScroll: true });
        }
        Swal.fire({
          icon: 'error',
          title: 'Enter all required fields.',
          text: 'To submit the form, make sure all necessary fields are filled.',
          confirmButtonText: 'OK',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        });
      } else {
        Swal.fire({
          title: 'Are you Sure ?',
          text: 'You want to submit this form?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes!',
          cancelButtonText: 'Cancel',
          customClass: { confirmButton: 'btn btn-success me-2', cancelButton: 'btn btn-secondary' },
          buttonsStyling: false
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
