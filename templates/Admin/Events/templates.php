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
            <li class="current"><b>WhatsApp Templates</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-arrow-left"></i> Back to Events',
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
      <div class="col-lg-8">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
      </div>
    </div>

    <div class="row d-flex justify-content-center">
      <div class="col-lg-9">

        <div class="form-wrapper bg-white p-4 shadow rounded mb-4" data-aos="fade-up" data-aos-delay="400">
          <h5 class="mb-4 text-center">Create Template</h5>
          
          <?= $this->Form->create(null, ['id' => 'tplform', 'class' => 'needs-validation', 'novalidate' => 'novalidate']) ?>
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                    <?= $this->Form->control('name', [
                      'templates' => ['inputContainer' => '{{content}}'],
                      'label' => false,
                      'class' => 'form-control',
                      'placeholder' => 'Template Name *',
                      'required' => true,
                      'data-bs-toggle' => 'tooltip',
                      'title' => 'Template Name'
                    ]) ?>
                    <div class="invalid-feedback">Enter template name</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-globe"></i></span>
                    <?= $this->Form->control('language', [
                      'templates' => ['inputContainer' => '{{content}}'],
                      'type' => 'select',
                      'options' => $languageOptions ?? [],
                      'empty' => 'Select language *',
                      'label' => false,
                      'class' => 'form-select',
                      'value' => 'en_US',
                      'required' => true,
                      'data-bs-toggle' => 'tooltip',
                      'title' => 'Language'
                    ]) ?>
                    <div class="invalid-feedback">Select language</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-folder"></i></span>
                    <?= $this->Form->control('category', [
                      'templates' => ['inputContainer' => '{{content}}'],
                      'type' => 'select',
                      'options' => [
                        'UTILITY' => 'UTILITY',
                        'AUTHENTICATION' => 'AUTHENTICATION',
                        'MARKETING' => 'MARKETING'
                      ],
                      'empty' => 'Select category *',
                      'label' => false,
                      'class' => 'form-select',
                      'required' => true,
                      'data-bs-toggle' => 'tooltip',
                      'title' => 'Category'
                    ]) ?>
                    <div class="invalid-feedback">Select category</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-chat-text"></i></span>
                    <?= $this->Form->control('body', [
                      'templates' => ['inputContainer' => '{{content}}'],
                      'type' => 'textarea',
                      'label' => false,
                      'rows' => 4,
                      'class' => 'form-control',
                      'placeholder' => 'Enter the message body *',
                      'required' => true,
                      'data-bs-toggle' => 'tooltip',
                      'title' => 'Body Text'
                    ]) ?>
                    <div class="invalid-feedback">Enter message body</div>
                  </div>
                  <div class="form-text">Use approved variables as per WhatsApp guidelines.</div>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <div class="text-center">
                <?= $this->Form->button('Submit', ['class' => 'btn btn-login btn-danger btn-float']) ?>
              </div>
            </div>
          <?= $this->Form->end() ?>
        </div>

        <div class="card shadow-sm">
          <div class="card-header">Existing Templates</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Language</th>
                    <th>Status</th>
                    <th>Category</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($templates)): $i=0; foreach ($templates as $t): $i++; ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><?= h($t['name'] ?? '') ?></td>
                      <td><?= h($t['language'] ?? '') ?></td>
                      <td><?= h($t['status'] ?? '') ?></td>
                      <td><?= h($t['category'] ?? '') ?></td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center">No templates found. Ensure Meta credentials are configured and approved templates exist.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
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

<script type="text/javascript">

  (() => {
    'use strict';    

    const tplform = document.querySelectorAll('#tplform');
    Array.from(tplform).forEach(form => {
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

          // Show SweetAlert
          Swal.fire({
            icon: 'error',
            title: 'Enter all required fields.',
            text: 'To submit a form make sure all necessary fields are filled.',
            confirmButtonText: 'OK',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          

          Swal.fire({
            title: 'Are you Sure ?',
            text: 'You want to submit this template?',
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
            }
          });
        }

        form.classList.add('was-validated');
      }, false);
    });

  })();

</script>
