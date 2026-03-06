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
                      '/admin/users/dashboard/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Manage - News Media</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?php echo $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add News and Media', 'data-form' => 'news','escape' => false]); ?>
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
              <th width="5%"><?= $this->Paginator->sort('News.id', 'S.N') ?></th>
              <th width="40%">Title</th>
              <th width="25%">Picture</th>
              <th width="10%"><?= $this->Paginator->sort('News.event_date','Date') ?></th>
              <th width="10%"><?= $this->Paginator->sort('News.created','Created') ?></th>
              <th width="10%">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              if ($news->count()): 
                //print_r($news); exit;  
            ?>
            <?php foreach ($news as $news): 
              $newsID = $news->id;

              $viewTitle = $this->Html->link($news->title, 'javascript:void(0)', ['class' => 'btn btn-xs btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $newsID]), 'data-title' => 'View - '.$news->title, 'escape' => false]);

              $view = $this->Html->link('<i class="bi bi-search"></i>', 'javascript:void(0)', ['class' => 'btn btn-xs btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $newsID]), 'data-title' => 'View - '.$news->title, 'escape' => false]);

              $edit = $this->Html->link('<i class="bi bi-pencil"></i>', 'javascript:void(0)',['class' => 'btn btn-xs btn-dark ajax-modal', 'data-url' => $this->Url->build(['action' => 'edit', $newsID]), 'data-title' => 'Edit News - '.$news->title, 'data-form' => 'news','escape' => false]);
              
              $addimages = $this->Html->link('<i class="bi bi-person-fill-add"></i>', 'javascript:void(0)',['class' => 'btn btn-xs btn-warning ajax-modal', 'data-url' => $this->Url->build(['action' => 'addImages', $newsID]), 'data-title' => 'Add Images - '.$news->title, 'data-form' => 'news-images','escape' => false]); 
             
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'delete', $newsID]), 'data-title'=>"Delete News", 'data-text'=>"This record will be permanently deleted"]));

              //$view = htmlspecialchars_decode($this->Html->link('<i class="bi bi-search"></i>', ['action' => 'view', $newsID], ['class' => 'btn btn-sm btn-info']));
              //$edit = htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $newsID], ['class' => 'btn btn-sm btn-warning'])); 
              //$delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick'=>'confirmdelete('.$newsID.');']));            
            ?>
            <tr>
              <td><?= h($news->id) ?></td>
              <td><?php echo $viewTitle; //echo htmlspecialchars_decode($this->Html->link($news->title, ['action' => 'view', $newsID], ['class' => ''])); ?></td>
              <td>
                <?php 
                //print_r($news->news_images);
                $img = (isset($news->news_images) && !empty($news->news_images)) ? $news->news_images[0]->public_url : '/img/image-not-found.png';

                echo htmlspecialchars_decode($this->Html->link($this->Html->image($img, ['class' => 'card-img-top img-thumbnail', 'loading' => "lazy", 'alt' => $news->title, 'title' => $news->title, 'style'=>"height:100px; object-fit:cover;"]), 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $newsID]), 'data-title' => 'View - '.$news->title, 'escape' => false]));
                ?>
              </td>
                   
              <td><?= $news->event_date->format('d-M-Y') ?></td>

              <td><?= $news->created->format('d-M-Y') ?></td>
              <td> <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$addimages.'&nbsp;'.$delete;?> </td>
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
echo $this->Html->script('/js/validations/news-add-edit.js'); 
echo $this->Html->script('/js/validations/news-images-add-edit');
?>



<script type="text/javascript">
   
function markasmain(newsImageID) {

  Swal.fire({
    title: 'Are you sure?',
    text: 'Mark this Image as Main? This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, Mark As Main',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false

  }).then((result) => {

  if (result.isConfirmed) {

  fetch(`/admin/news/markasmain/${newsImageID}`, {
      method: "POST",
      headers: {
          "X-CSRF-Token": document.querySelector('meta[name="csrfToken"]').content
      }
  })
  .then(response => response.json())
  .then(data => {

      if(data.status === "success"){

          Swal.fire("Success", data.message, "success").then(()=>{
              location.reload(); // reload modal/page
          });

      }else{
          Swal.fire("Error", data.message, "error");
      }

  });

  }

  });

}



function confirmdelete(newsImageID) {

  Swal.fire({
    title: 'Are you sure?',
    text: 'Delete this Image? This action cannot be undone.',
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

  fetch(`/admin/news/deleteimage/${newsImageID}`, {
      method: "POST",
      headers: {
          "X-CSRF-Token": document.querySelector('meta[name="csrfToken"]').content
      }
  })
  .then(response => response.json())
  .then(data => {

      if(data.status === "success"){

          Swal.fire("Deleted", data.message, "success").then(()=>{
              location.reload();
          });

      }else{
          Swal.fire("Error", data.message, "error");
      }

  });

  }

  });

}

</script>