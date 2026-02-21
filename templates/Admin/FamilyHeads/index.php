<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;

$add = $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Member', 'escape' => false]);

$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;

?>

<div id="upjati-data" data-upjatis='<?= h(json_encode($upjatisHindi)) ?>'> </div>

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
            <li class="current"><b>Parichay Patra List</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?php echo $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Family Head', 'data-form' => 'familyHead','escape' => false]); ?> &nbsp;

          <?php echo $this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'xlsx'], ['class' => 'btn btn-sm btn-success ms-2', 'escape' => false]); ?>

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
              'placeholder' => 'Search ...'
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
          <thead class="table-secondary">
            <tr>
              <th><?= $this->Paginator->sort('FamilyHeads.id', 'S.N') ?></th>  
              <th><?= $this->Paginator->sort('FamilyHeads.unique_id', 'Member ID') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.full_name', 'Full Name') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.email', 'Email') ?></th>
              <th>Contact</th>
              <th><?php echo $this->Paginator->sort('FamilyHeads.gotra', 'Gotra'); ?></th>
              <th><?php echo $this->Paginator->sort('FamilyHeads.upjati', 'Upjati'); ?></th>                      
              <th><?= $this->Paginator->sort('FamilyHeads.created','Created') ?></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($familyheads->count()): ?>
            <?php foreach ($familyheads as $familyhead): 
              $familyheadID = $familyhead->id;              
              $view = $this->Html->link('<i class="bi bi-search"></i>', 'javascript:void(0)', ['class' => 'btn btn-xs btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);

              $edit = $this->Html->link('<i class="bi bi-pencil"></i>', 'javascript:void(0)',['class' => 'btn btn-xs btn-dark ajax-modal', 'data-url' => $this->Url->build(['action' => 'edit', $familyheadID]), 'data-title' => 'Edit Family Head', 'data-form' => 'familyHead','escape' => false]);
              
              $addfamilymember = $this->Html->link('<i class="bi bi-person-fill-add"></i>', 'javascript:void(0)',['class' => 'btn btn-xs btn-warning ajax-modal', 'data-url' => $this->Url->build(['action' => 'addFamilyMember', $familyheadID]), 'data-title' => 'Add Family Member - '.$familyhead->full_name, 'data-form' => 'familyMember','escape' => false]); 
             
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'delete', $familyheadID]), 'data-title'=>"Delete Family Head", 'data-text'=>"This record will be permanently deleted"]));

              $download = htmlspecialchars_decode($this->Html->link('<i class="bi bi-download"></i>' , '/parichaypatra/download/'.$familyhead->unique_id, ['class' => 'btn btn-xs btn-success']));
               
              
             
            ?>
            <tr>
              <td><?= h($familyhead->id) ?></td>
              <td>
                <?php 
                  echo $this->Html->link($familyhead->unique_id, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);
                ?>
              </td>
              <td>
                <?php 
                  echo $this->Html->link($familyhead->full_name, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);
                ?>
              </td>
              <td><?= h($familyhead->email) ?></td>
              <td><?= h($familyhead->mobile ?? '') ?></td>
              <td><?= h($familyhead->gotra ?? '') ?></td>
              <td><?= h($familyhead->upjati ?? '') ?></td>
                              
              <td><?= $familyhead->created->format('d-M-Y H:i') ?></td>
              <td>
                <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$addfamilymember.'&nbsp;'.$download.'&nbsp;'.$delete;?> 
              </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
              <td colspan="9" class="text-center">No records found.</td>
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



<?php echo $this->Html->script('/js/validations/add-edit-family-head.js'); ?>
<?php echo $this->Html->script('/js/validations/add-edit-family-member.js'); ?>


