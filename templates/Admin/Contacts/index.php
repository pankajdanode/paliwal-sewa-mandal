<?php
use Cake\Core\Configure;
?>

<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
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
            <li class="current"><b>Contacts</b></li>
          </ol>
        </div>
        <div class="col-md-6 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Add Contact',
                  ['action' => 'add'],
                  ['class' => 'btn btn-sm btn-primary']
              )
          ); ?>
          <?= $this->Form->create(null, ['url' => ['action' => 'import'], 'type' => 'file', 'class' => 'd-inline ms-2']) ?>
            <label class="btn btn-sm btn-warning mb-0">
              <i class="bi bi-file-earmark-arrow-up"></i> Import
              <?= $this->Form->control('file', ['type' => 'file', 'label' => false, 'accept' => '.csv,.xlsx', 'class' => 'd-none', 'onchange' => 'this.form.submit()']) ?>
            </label>
          <?= $this->Form->end() ?>
          <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'csv'], ['class' => 'btn btn-sm btn-success ms-2'])) ?>
          <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-download"></i> Sample CSV', ['action' => 'sample', 'csv'], ['class' => 'btn btn-sm btn-secondary ms-2'])) ?> &nbsp;
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-arrow-left"></i> Back To Events',
                  '/admin/events/',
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
      <div class="col-lg-6">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
      </div>
    </div>

    <!-- Search Form -->
    <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-2 mb-3']) ?>
      <div class="col-auto">
        <?= $this->Form->control('search', [
          'label' => false,
          'value' => $search ?? '',
          'class' => 'form-control',
          'placeholder' => 'Search by name, phone, email...'
        ]) ?>
      </div>
      <div class="col-auto">
        <?php echo htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])); ?>
        <?= $this->Html->link('Reset', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
      </div>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-primary">
          <tr>
            <th width="5%">S.N</th>
            <th width="20%"><?= $this->Paginator->sort('Contacts.name', 'Name') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Contacts.phone', 'Phone') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Contacts.phone2', 'Phone 2') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Contacts.email', 'Email') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Contacts.created', 'Created') ?></th>
            <th width="10%">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($contacts->count()): ?>
          <?php $sn = 1; foreach ($contacts as $contact): ?>
          <tr>
            <td><?= h($sn++) ?></td>
            <td><?= h($contact->name) ?></td>
            <td><?= h(($contact->country_code ?? '+91') . ' ' . $contact->phone) ?></td>
            <td><?= h($contact->phone2) ?></td>
            <td><?= h($contact->email) ?></td>
            <td><?= $contact->created?->format('d-M-Y H:i') ?></td>
            <td>
              <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $contact->id], ['class' => 'btn btn-sm btn-warning'])); ?>
              <?= $this->Form->postLink(
                    htmlspecialchars_decode('<i class="bi bi-trash"></i>'),
                    ['action' => 'delete', $contact->id],
                    [
                      'escape' => false,
                      'class' => 'btn btn-sm btn-danger',
                      'confirm' => 'Are you sure you want to delete this contact?'
                    ]
                  ); ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center">No records found.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between">
      <div>
        <?= $this->Paginator->counter('{{current}} of {{count}}') ?>
      </div>
      <ul class="pagination">
        <?= $this->Paginator->first('<< First', ['class' => 'page-item']) ?>
        <?= $this->Paginator->prev('< Prev', ['class' => 'page-item']) ?>
        <?= $this->Paginator->numbers(['class' => 'page-item']) ?>
        <?= $this->Paginator->next('Next >', ['class' => 'page-item']) ?>
        <?= $this->Paginator->last('Last >>', ['class' => 'page-item']) ?>
      </ul>
    </div>

  </div>
</section>
