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
            <li class="current"><b>Send WhatsApp - <?= h($event->title) ?></b></li>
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

<section class="section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row d-flex justify-content-center text-center">
      <div class="col-lg-8">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
      </div>
    </div>

    <div class="row d-flex justify-content-center">
      <div class="col-lg-8">

        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <div><strong>Event:</strong> <?= h($event->title) ?></div>
                <div><strong>Date:</strong> <?= $event->event_date ? $event->event_date->format('d-M-Y') : '' ?></div>
              </div>
              <div><span class="badge bg-info">Recipients: <?= (int)$recipientsTotal ?></span></div>
            </div>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header">Send WhatsApp</div>
          <div class="card-body">
            <?= $this->Form->create(null, ['id' => 'waform', 'novalidate' => 'novalidate']) ?>

              <div class="mb-3">
                <label class="form-label">Message Type</label>
                <div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="message_type" id="mt_text" value="text" checked>
                    <label class="form-check-label" for="mt_text">Text</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="message_type" id="mt_template" value="template">
                    <label class="form-check-label" for="mt_template">Template</label>
                  </div>
                </div>
              </div>

              <div id="textFields">
                <div class="mb-3">
                  <label for="wa_text_message" class="form-label">Text message</label>
                  <?= $this->Form->control('wa_text_message', [
                    'type' => 'textarea',
                    'label' => false,
                    'rows' => 4,
                    'class' => 'form-control',
                    'value' => $event->wa_text_message ?? ''
                  ]) ?>
                  <div class="form-text">This plain text will be sent to all active contacts.</div>
                </div>
              </div>

              <div id="templateFields" style="display:none;">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                  <div class="w-100 me-2">
                    <label for="template_select" class="form-label">Approved Templates</label>
                    <?php $preselect = '';
                       if (!empty($event->wa_template_name) && !empty($event->wa_language)) {
                         $maybe = $event->wa_template_name . '|' . $event->wa_language;
                         if (isset($templateOptions[$maybe])) { $preselect = $maybe; }
                       }
                    ?>
                    <?= $this->Form->control('template_select', [
                      'type' => 'select',
                      'label' => false,
                      'empty' => 'Select approved template (optional)',
                      'options' => $templateOptions ?? [],
                      'value' => $preselect,
                      'class' => 'form-select'
                    ]) ?>
                    <?php if (empty($templateOptions)): ?>
                      <div class="form-text text-warning">No templates found or configuration issue. Click "Manage Templates" on Events to create/view templates.</div>
                    <?php endif; ?>
                  </div>
                  <div>
                    <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-ui-checks"></i>', ['action' => 'templates'], ['class' => 'btn btn-outline-secondary', 'title' => 'Manage Templates'])) ?>
                  </div>
                </div>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label for="wa_template_name" class="form-label">Template Name</label>
                    <?= $this->Form->control('wa_template_name', [
                      'label' => false,
                      'class' => 'form-control',
                      'value' => $event->wa_template_name ?? ''
                    ]) ?>
                  </div>
                  <div class="col-md-6">
                    <label for="wa_language" class="form-label">Language Code</label>
                    <?= $this->Form->control('wa_language', [
                      'label' => false,
                      'class' => 'form-control',
                      'value' => $event->wa_language ?? 'en_US',
                      'placeholder' => 'e.g., en_US, hi'
                    ]) ?>
                  </div>
                </div>
                <div class="form-text">Template must be pre-approved in WhatsApp Business Manager.</div>
              </div>

              <div class="mt-3">
                <?= $this->Form->button('Send', ['class' => 'btn btn-success']) ?>
              </div>

            <?= $this->Form->end() ?>
          </div>
        </div>

        <div class="card shadow-sm mt-4">
          <div class="card-header">Previous Bulk Sends</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Template/Language</th>
                    <th>Recipients</th>
                    <th>Success</th>
                    <th>Failed</th>
                    <th>Created</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($logs) && count($logs)): $i=0; foreach ($logs as $log): $i++; ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><?= h($log->message_type ?? '') ?></td>
                      <td>
                        <?php if (($log->message_type ?? '') === 'template'): ?>
                          <div><strong><?= h($log->template_name) ?></strong></div>
                          <div><?= h($log->language_code) ?></div>
                        <?php else: ?>
                          <em>Text</em>
                        <?php endif; ?>
                      </td>
                      <td><?= (int)($log->recipients_total ?? 0) ?></td>
                      <td><?= (int)($log->success_count ?? 0) ?></td>
                      <td><?= (int)($log->failed_count ?? 0) ?></td>
                      <td><?= $log->created?->format('d-M-Y H:i') ?></td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center">No previous bulk sends found.</td></tr>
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

<script>
(function(){
  const radioText = document.getElementById('mt_text');
  const radioTemplate = document.getElementById('mt_template');
  const textFields = document.getElementById('textFields');
  const templateFields = document.getElementById('templateFields');
  function toggle() {
    if (radioTemplate.checked) {
      textFields.style.display = 'none';
      templateFields.style.display = '';
    } else {
      textFields.style.display = '';
      templateFields.style.display = 'none';
    }
  }
  radioText.addEventListener('change', toggle);
  radioTemplate.addEventListener('change', toggle);
  // Initialize on load so section visibility matches current selection
  toggle();
})();
</script>
