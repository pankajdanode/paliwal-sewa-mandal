<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;

$add = $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Member', 'escape' => false]);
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
            <li class="current"><b>Members List - Parichay Patras</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?php 
          echo $add;
          /*echo htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Add',
                  'parichay-online-registration',
                  ['class' => 'btn btn-sm btn-primary', 'target'=>'_blank']
              )
          );*/ ?> &nbsp;

          <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'xlsx'], ['class' => 'btn btn-sm btn-success ms-2'])); ?>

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
              'placeholder' => 'Search users...'
            ]) ?>
          </div>
          <div class="col-auto">
            <?php echo htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])); ?>
            <?= $this->Html->link('Reset', ['action' => 'members'], ['class' => 'btn btn-secondary']) ?>
          </div>
         
        <?= $this->Form->end() ?>

        
      <div class="table-responsive">
        <!-- Table -->
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th><?= $this->Paginator->sort('Users.id', 'S.N') ?></th>  
              <th><?= $this->Paginator->sort('Users.unique_id', 'Member ID') ?></th>
              <th><?= $this->Paginator->sort('UserDetails.full_name', 'Full Name') ?></th>
              <th><?= $this->Paginator->sort('Users.username', 'Email') ?></th>
              <th>Contact
                <?php // echo $this->Paginator->sort('email'); ?>
              </th>
                      
              <th><?= $this->Paginator->sort('Users.created') ?></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($users->count()): ?>
            <?php foreach ($users as $user): 
              $userID = $user->id;              
              $view = $this->Html->link('<i class="bi bi-search"></i>', 'javascript:void(0)', ['class' => 'btn btn-sm btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $userID]), 'data-title' => 'View - '.$user->user_detail->full_name, 'escape' => false]);
              
              $edit = $this->Html->link('<i class="bi bi-pencil"></i>','javascript:void(0)', ['class' => 'btn btn-sm btn-warning ajax-modal', 'data-url' => $this->Url->build(['action' => 'edit', $userID]), 'data-title' => 'Edit Family Head', 'escape' => false]);
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick'=>'confirmdelete('.$userID.');']));
             
            ?>
            <tr>
              <td><?= h($user->id) ?></td>
              <td><?php 
              echo $this->Html->link($user->unique_id, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $userID]), 'data-title' => 'View - '.$user->user_detail->full_name, 'escape' => false]);
              //echo htmlspecialchars_decode($this->Html->link($user->unique_id, ['action' => 'view', $user->unique_id], ['class' => 'btn btn-sm btn-primary'])); ?></td>
              <td><?php 
              echo $this->Html->link($user->user_detail->full_name, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $userID]), 'data-title' => 'View - '.$user->user_detail->full_name, 'escape' => false]);
              //echo htmlspecialchars_decode($this->Html->link($user->user_detail->full_name, ['action' => 'view', $user->unique_id], ['class' => ''])); ?> </td>
              <td><?= h($user->username) ?></td>
              <td><?= h($user->user_detail->mobile ?? '') ?></td>
                              
              <td><?= $user->created->format('d-M-Y H:i') ?></td>
              <td>
                <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$delete;?> 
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



<!-- Ajax Edit Modal START -->
<div class="modal fade" id="ajaxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ajaxModalTitle"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="ajaxModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Ajax Edit Modal START -->


<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
document.addEventListener('click', async function (e) {
    const btn = e.target.closest('.ajax-modal');
    if (!btn) return;

    const url = btn.dataset.url;
    //const url = btn.getAttribute('href');
    const title = btn.dataset.title || '';
    const modalEl = document.getElementById('ajaxModal');
    const modalTitleEl = document.getElementById('ajaxModalTitle');
    const modalBody = document.getElementById('ajaxModalBody');

    //Set title dynamically
    modalTitleEl.textContent = title;

    modalBody.innerHTML = `<div class="text-center py-5">
        <div class="spinner-border"></div>
    </div>`;

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    const res = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });

    modalBody.innerHTML = await res.text();
});


function confirmdelete(userID) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'Delete this member? This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `/admin/users/delete/`+userID;
      //const form = document.getElementById('delete-form-' + userID);
      //if (form) form.submit();
    }
  });
}

</script>

