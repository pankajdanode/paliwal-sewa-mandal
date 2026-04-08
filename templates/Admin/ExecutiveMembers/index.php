<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
$type = $this->getRequest()->getQuery('type'); //echo $type; exit;
$executiveMemberTypes = Configure::read('executive_member_types'); //print_r($executiveMemberTypes); exit;
$typeTitle = $executiveMemberTypes[$type];
 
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
                      '/admin/users/dashboard/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Manage - Executive Members - <?php echo $typeTitle; ?> </b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?php echo $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Executive Member', 'data-form' => 'news','escape' => false]); ?>
          <?php /*echo htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Add',
                  '/admin/news/add/',
                  ['class' => 'btn btn-sm btn-primary']
              )
          );*/ ?>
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
              'placeholder' => 'Search New...'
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
          <thead class="table-secondary">
            <tr>
              <th width="5%"><?= $this->Paginator->sort('id', 'S.N') ?></th>
              <th width="20%"><?= $this->Paginator->sort('designation_id','Designation') ?></th>
              <th width="30%">Name</th>              
              <th width="25%">Photo</th>
              <th width="10%"><?= $this->Paginator->sort('created_at','Created') ?></th>
              <th width="10%">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              if ($executiveMembers->count()): 
                //print_r($executiveMembers); exit;  
            ?>
            <?php foreach ($executiveMembers as $row): 
              $id = $row->id;

              $viewTitle = $this->Html->link($row->title, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $id]), 'data-title' => 'View - '.$row->titfull_namele, 'escape' => false]);

              $view = $this->Html->link('<i class="bi bi-search"></i>', 'javascript:void(0)', ['class' => 'btn btn-xs btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $id]), 'data-title' => 'View - '.$row->full_name, 'escape' => false]);

              $edit = $this->Html->link('<i class="bi bi-pencil"></i>', 'javascript:void(0)',['class' => 'btn btn-xs btn-dark ajax-modal', 'data-url' => $this->Url->build(['action' => 'edit', $id]), 'data-title' => 'Edit Executive Member - '.$row->title, 'data-form' => 'news','escape' => false]);            
              
             
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'delete', $id]), 'data-title'=>"Delete Executive Member", 'data-text'=>"This record will be permanently deleted"]));

            ?>
            <tr>
              <td><?= h($id) ?></td>
              <td><?php echo $viewTitle;?></td>
              <td><?php echo $row->designation_id; ?></td>
              <td>
                <?php 
                
                $filePath = '';
                $fileTitle = '';
                if (!empty($row->upload) && !empty($row->upload->file_path)) {
                    $filePath = $row->upload->file_path;
                    $fileTitle = $row->upload->file_title;
                }

                echo htmlspecialchars_decode($this->Html->link($fileTitle, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $id]), 'data-title' => 'View - '.$row->title, 'escape' => false]));


                //echo htmlspecialchars_decode($this->Html->link($this->Html->image($img, ['class' => 'card-img-top img-thumbnail', 'loading' => "lazy", 'alt' => $row->title, 'title' => $row->title, 'style'=>" object-fit:cover;"]), 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $id]), 'data-title' => 'View - '.$row->title, 'escape' => false]));
                ?>
              </td>
              

              <td><?= $row->created_at->format('d-M-Y') ?></td>
              <td> <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$delete;?> </td>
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




<?php 
echo $this->Html->script('/js/validations/executive-member.js'); 
?>
