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

<section class="section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row d-flex justify-content-center text-center">
      <div class="col-lg-8">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
      </div>
    </div>

    <div class="row d-flex justify-content-center">
      <div class="col-lg-9">

        <div class="card shadow-sm mb-4">
          <div class="card-header">Create Template</div>
          <div class="card-body">
            <?= $this->Form->create(null, ['id' => 'tplform']) ?>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">Name</label>
                  <?= $this->Form->control('name', [
                    'label' => false,
                    'class' => 'form-control',
                    'placeholder' => 'e.g., event_update'
                  ]) ?>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Language</label>
                  <?= $this->Form->control('language', [
                    'type' => 'select',
                    'options' => $languageOptions ?? [],
                    'empty' => 'Select language',
                    'label' => false,
                    'class' => 'form-select',
                    'value' => 'en_US'
                  ]) ?>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Category</label>
                  <?= $this->Form->control('category', [
                    'type' => 'select',
                    'options' => [
                      'UTILITY' => 'UTILITY',
                      'AUTHENTICATION' => 'AUTHENTICATION',
                      'MARKETING' => 'MARKETING'
                    ],
                    'label' => false,
                    'class' => 'form-select'
                  ]) ?>
                </div>
                <div class="col-12">
                  <label class="form-label">Body Text</label>
                  <?= $this->Form->control('body', [
                    'type' => 'textarea',
                    'label' => false,
                    'rows' => 3,
                    'class' => 'form-control',
                    'placeholder' => 'Enter the message body. Use approved variables as per WhatsApp guidelines.'
                  ]) ?>
                </div>
              </div>
              <div class="mt-3">
                <?= $this->Form->button('Create Template', ['class' => 'btn btn-success']) ?>
              </div>
            <?= $this->Form->end() ?>
          </div>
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
