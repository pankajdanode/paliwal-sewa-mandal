<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();

//print_r($news);

$event_date = !empty($news->event_date) ? date('Y-m-d', strtotime($news->event_date)) : null;

?>

<form method="post" enctype="multipart/form-data" accept-charset="utf-8" id="eventform" name="eventform" data-validation="news" action="/admin/news/view" novalidate="novalidate">
  


  <div class="row g-3" id="preview">

    <?php
    if(isset($news->news_images) && !empty($news->news_images)){ 
      foreach($news->news_images as $row){
        $imageID = $row->id;
        $img = !empty($row->public_url) ? $row->public_url : '/img/image-not-found.png';
        
        $isMain = $row->is_main==1 ? 'checked=checked' : '';

        //$delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i> Remove', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger remove-btn', 'onclick'=>'confirmdelete('.$imageID.');']));

        //$markasmain = htmlspecialchars_decode($this->Html->link('<i class="bi bi-check"></i> Mark As Main', 'javascript:void(0);', ['class' => 'btn btn-sm btn-warning remove-btn', 'onclick'=>'markasmain('.$imageID.');']));
        $markasmain = htmlspecialchars_decode($this->Html->link('<i class="bi bi-check"></i>  Mark As Main', 'javascript:void(0);', ['class' => 'btn btn-xs btn-info', 'data-click'=>"ajaxAction", 'data-url' => $this->Url->build(['action' => 'markasmain', $imageID]), 'data-confirm'=>"Mark this image as Main?", 'data-text'=>"Mark this image as Main", 'data-reload'=>"true"]));

        $isMainChecked = ($row->is_main==1) ? '<b class="btn btn-xs btn-success">Main Image</b>' : $markasmain;

        $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i> Delete', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger', 'data-click'=>"ajaxAction", 'data-url' => $this->Url->build(['action' => 'deleteimage', $imageID]), 'data-confirm'=>"Delete this image?", 'data-remove'=>'#imgRow'.$imageID, 'data-text'=>"This record will be permanently deleted"]));

        
    
    ?>
    
    <div class="col-md-6" draggable="true" data-index="0" id="imgRow<?= $imageID ?>">
      <div class="card shadow-sm">

        <?php echo htmlspecialchars_decode($this->Html->image($img, ['class' => 'img-fluid rounded-top', 'loading' => "lazy", 'alt' => $news->title, 'title' => $news->title, 'style'=>"height:150px; object-fit:cover;"])); ?>

        <div class="p-2 text-center">
          <?php echo $isMainChecked.' &nbsp '.$delete; ?> 
        </div>
      </div>

    </div>
    <?php 
      } 
    }else{  
      $newsID = $news->id;

      $addimages = $this->Html->link('<i class="bi bi-person-fill-add"></i> Add Images', 'javascript:void(0)',['class' => 'btn btn-lg btn-warning ajax-modal', 'data-url' => $this->Url->build(['action' => 'addImages', $newsID]), 'data-title' => 'Add Images - '.$news->title, 'data-form' => 'news-images','escape' => false]);
      
      //echo $addimages;
    ?>

    <div class="container section-title aos-init aos-animate" data-aos="fade-up">
        <h2>
          <br> No Images Added<br> <br>

          <?php echo $addimages; ?> <br> <br>
        </h2>
        <!--<p>वार्षिक अहवाल - १९७७  से २०२५ तक</p> -->
    </div>

    <?php    
    }
    ?>
                    
  </div> 

       

  <div class="modal-footer mt-5">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    
  </div>

</form>








