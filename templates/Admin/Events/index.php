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
              <?= htmlspecialchars_decode(
                  $this->Html->link(
                      '<i class="tm-icon zmdi zmdi-home"></i> Home',
                      '/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Events</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-person-plus"></i> Add Contact',
                  ['controller' => 'Contacts', 'action' => 'add'],
                  ['class' => 'btn btn-lg btn-success me-2']
              )
          ); ?>
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-people"></i> Manage Contacts',
                  ['controller' => 'Contacts', 'action' => 'index'],
                  ['class' => 'btn btn-lg btn-secondary me-2']
              )
          ); ?>
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Create New',
                  ['action'=>'add'],
                  ['class' => 'btn btn-lg btn-primary']
              )
          ); ?>
        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section class="section">

    <!-- Section Title -->
    <!--<div class="container section-title" data-aos="fade-up">
      <h2>Members List</h2>
       
    </div>  -->
    <!-- End Section Title -->
       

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
              'value' => $search,
              'class' => 'form-control',
              'placeholder' => 'Search events...'
            ]) ?>
          </div>
          <div class="col-auto">
            <?php echo htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])); ?>
            <?= $this->Html->link('Reset', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
          </div>
         
        <?= $this->Form->end() ?>

        
      <div class="table-responsive">
        <!-- Table -->
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th width="5%"><?= $this->Paginator->sort('Events.id', 'S.N') ?></th>
              <th width="50%"><?= $this->Paginator->sort('Events.title', 'Title') ?></th>
              <th width="15%"><?= $this->Paginator->sort('Events.event_date', 'Date') ?></th>
              <th width="15%"><?= $this->Paginator->sort('Events.created','Created') ?></th>
              <th width="15%">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($events->count()): ?>
            <?php foreach ($events as $event): 
              $eventId = $event->id;
              $whatsAppNotify = htmlspecialchars_decode($this->Html->link('<i class="bi bi-whatsapp"></i>', ['action' => 'sendWhatsAppNotifications', $eventId], ['class' => 'btn btn-sm btn-info']));
              $view = htmlspecialchars_decode($this->Html->link('<i class="bi bi-search"></i>', ['action' => 'view', $eventId], ['class' => 'btn btn-sm btn-info']));
              $edit = htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $eventId], ['class' => 'btn btn-sm btn-warning'])); 
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick'=>'confirmdelete('.$eventId.');']));
            ?>
            <tr>
              <td><?= h($eventId) ?></td>              
              <td><?php echo htmlspecialchars_decode($this->Html->link($event->title, ['action' => 'view', $eventId], ['class' => ''])); ?> </td>
              <td><?php echo $event->event_date ? $event->event_date->format('d-M-Y H:i') : ''; ?></td>
              <td><?= $event->created->format('d-M-Y H:i') ?></td>
              <td>
                <?php echo $whatsAppNotify.'&nbsp;'.$view.'&nbsp;'.$edit.'&nbsp;'.$delete;?> 
              </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
              <td colspan="6" class="text-center">No records found.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
        <!-- Pagination -->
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






<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
  (() => {
    'use strict';    
      
  

  })();

function confirmdelete(userID) {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'Want to Delete this Member! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {      
      window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}

</script>

