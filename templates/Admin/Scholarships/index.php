<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <ol class="mb-0">
            <li>
              <?= htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home'])) ?>
            </li>
            <li class="current"><b>Scholarships</b></li>
          </ol>
        </div>

        <div class="col-md-4 text-end">

         <?php echo $this->Html->link('<i class="bi bi-plus"></i> Apply', '/scholarships/register/',['class' => 'btn btn-sm btn-primary ','escape' => false, 'target'=>"_blank"]); ?> &nbsp;
          
          <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'xlsx'], ['class' => 'btn btn-sm btn-success ms-2'])); ?>
          
        </div>


      </div>
    </div>
  </nav>
</div>

<section class="section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row d-flex justify-content-center text-center">
      <div class="col-lg-6">
        <?= htmlspecialchars_decode($this->Flash->render() ?? '') ?>
      </div>
    </div>

    <!-- Search Form -->
    <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-2 mb-3']) ?>
      <div class="col-auto">
        <?= $this->Form->control('search', [
          'label' => false,
          'value' => $search ?? '',
          'class' => 'form-control',
          'placeholder' => 'Search by Unique ID, Name, Email, or Mobile'
        ]) ?>
      </div>
      <div class="col-auto">
        <?= htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])) ?>
        <?= $this->Html->link('Reset', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
      </div>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-secondary">
          <tr>
            <th width="5%"><?= $this->Paginator->sort('Scholarships.id', 'S.N') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Scholarships.unique_id', 'Unique ID') ?></th>
            <th width="20%"><?= $this->Paginator->sort('Scholarships.student_name', 'Student Name') ?></th>
            <th width="20%"><?= $this->Paginator->sort('Scholarships.email', 'Email') ?></th>
            <th width="10%"><?= $this->Paginator->sort('Scholarships.mobile', 'Mobile') ?></th>
            <th width="10%"><?= $this->Paginator->sort('Scholarships.status', 'Status') ?></th>
            <th width="15%"><?= $this->Paginator->sort('Scholarships.created', 'Created') ?></th>
            <th width="5%">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (isset($scholarships) && $scholarships->count()): ?>
            <?php foreach ($scholarships as $s): 
              $sid = (int)$s->id;
              $uniqueID = $s->unique_id; 
              $isApproved = ((int)($s->status ?? 0)===1);

              $view = $this->Html->link('<i class="bi bi-search"></i> View', 'javascript:void(0)', ['class' => 'dropdown-item ajax-modal','data-url' => $this->Url->build(['action' => 'view', $sid]), 'data-title' => 'View - '.$s->student_name, 'escape' => false]);

              $edit = htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i> Edit',['action' => 'edit', $sid], ['class' => 'dropdown-item', 'title'=>'Edit']));

              $download = htmlspecialchars_decode($this->Html->link('<i class="bi bi-download"></i> Download' , '/scholarships/download/'.$uniqueID, ['class' => 'dropdown-item']));

              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i> Delete', 'javascript:void(0);', ['class' => 'dropdown-item text-danger', 'onclick'=>'deleteScholarship('.$sid.');']));

              $deletePermanant = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i> Delete Permanantly', 'javascript:void(0);', ['class' => 'dropdown-item text-danger', 'onclick'=>'deleteScholarshipPermanant('.$sid.');']));
            ?>
              <tr>
                <td><?= h($sid) ?></td>
                <td>
                  <?php 
                  echo $this->Html->link($s->unique_id, 'javascript:void(0)', ['class' => 'btn btn-xs btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $sid]), 'data-title' => 'View - '.$s->student_name, 'escape' => false]);
                  //echo htmlspecialchars_decode($this->Html->link($s->unique_id, '/scholarships/download/'.$uniqueID, ['class' => '', 'title'=>'Download'])); ?>
                </td>
                <td><?php 
                echo $this->Html->link($s->student_name, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $sid]), 'data-title' => 'View - '.$s->student_name, 'escape' => false]); 
                //echo h($s->student_name ?? ''); ?></td>
                <td><?= h($s->email ?? '') ?></td>
                <td><?= h($s->mobile ?? '') ?></td>
                <td><?= h(($statusMap[$s->status] ?? '')) ?></td>
                <td><?= $s->created ? $s->created->format('d-M-Y H:i') : '' ?></td>
                <td align="center"> 
                  <div class="dropdown">
                    <button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                      <i class="bi bi-gear"></i>
                    </button>

                    <ul class="dropdown-menu">
                      <li><?php echo $view;?></li>
                      <li><?php echo $download;?></li>
                      <li><?php echo $edit;?></li>
                      <li><?php echo $delete;?></li>
                      <li><?php echo $deletePermanant;?></li>
                    </ul>
                  </div>
                  <?php //echo $download.' '.$edit;?>
                <!--  
                <?php // echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $sid], ['class' => 'btn btn-sm btn-warning', 'title'=>'Edit'])) ?>
                  <?php //if ($isApproved): ?>
                    <button class="btn btn-sm btn-danger" title="Cannot delete Approved" disabled><i class="bi bi-trash"></i></button>
                  <?php //else: ?>
                    <?php // echo $this->Form->postLink('<i class="bi bi-trash"></i>', ['action' => 'delete', $sid], ['class' => 'btn btn-sm btn-danger', 'escapeTitle' => false,'confirm' => 'Are you sure you want to delete this scholarship?'
                    //]) ?>
                  <?php //endif; ?>
                -->
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">No records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between">
      <div><?= $this->Paginator->counter('{{current}} of {{count}}') ?></div>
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


