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
            <li class="current"><b>Manage - News Media - <?php echo $news->title; ?> </b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">

          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-arrow-left"></i> Back To News',
                  ['action'=>'index'],
                  ['class' => 'btn btn-sm btn-warning']
              )
          ); ?> &nbsp;


          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Add More Images',
                  '/admin/news/addimages/'.$news->id,
                  ['class' => 'btn btn-sm btn-primary']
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

        <div class="row g-3">
          <?php 
              if ($news): 
                //print_r($news->news_images); exit;  
          ?>
            <?php 
              foreach ($news->news_images as $image): 
                $newsImageID = $image->id;
                $view = htmlspecialchars_decode($this->Html->link('<i class="bi bi-search"></i>', ['action' => 'view', $newsImageID], ['class' => 'btn btn-sm btn-info']));
                
                $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i> Remove', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger remove-btn', 'onclick'=>'confirmdelete('.$newsImageID.');']));

                $markasmain = htmlspecialchars_decode($this->Html->link('<i class="bi bi-check"></i> Mark As Main', 'javascript:void(0);', ['class' => 'btn btn-sm btn-warning remove-btn', 'onclick'=>'markasmain('.$newsImageID.');']));
                $isMainChecked = ($image->is_main==1) ? '<b class="btn btn-sm btn-success">Main Image</b>' : $markasmain;
                
            ?>
          <div class="col-6 col-md-3">
            <div class="card shadow-sm">

              <?php if(isset($image->file_name) && $image->file_name !=''){
                  //print_r($news->news_images);
                  $img = !empty($image->file_name) ? '/uploads/news/'.$image->file_name : '/img/default-news.jpg';
                  echo htmlspecialchars_decode($this->Html->link($this->Html->image($img, ['class' => 'card-img-top img-thumbnail', 'alt' => $news->title, 'title' => $news->title, 'style'=>"height:150px; object-fit:cover;"]), '/admin/news/view/'.$news->id, ['title' => $news->title, 'class' => '']));
              }
              ?>
              <div class="card-body p-2 text-center">
                <?php echo $isMainChecked.' &nbsp '.$delete; ?> 
              </div>

            </div>          
          </div>

          <?php endforeach; ?>
          <?php else: ?>
          <div class="col-12 col-md-3">
            <p class="text-center">No records found.</p>
          </div>
          <?php endif; ?>
         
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
      window.location.href = `/admin/news/markasmain/`+newsImageID;      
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
      window.location.href = `/admin/news/deleteimage/`+newsImageID;
    }
  });
}

</script>

