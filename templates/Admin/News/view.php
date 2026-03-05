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
        $img = !empty($row->file_name) ? '/uploads/news/'.$row->file_name : '/img/default-news.jpg';
    
    ?>
    
    <div class="col-md-6" draggable="true" data-index="0">
      <div class="card shadow-sm">

        <?php echo htmlspecialchars_decode($this->Html->image($img, ['class' => 'img-fluid rounded-top', 'loading' => "lazy", 'alt' => $news->title, 'title' => $news->title, 'style'=>"height:150px; object-fit:cover;"])); ?>

        <div class="p-2 text-center">

          <button type="button" class="btn btn-xs btn-danger remove-btn" data-index="0">
            <i class="bi bi-trash"></i>
          </button>

          <input type="radio" name="markasmain" value="0">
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








