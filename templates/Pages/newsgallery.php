<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
//print_r($news); exit;
?>

<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मीडिया और समाचार','/media-news',['title'=>'मीडिया और समाचार','class'=>''])); ?></li>            
            <li class="current"><?php echo $news->title;?></li>
          </ol>
        </div>
      </nav>

      
    </div><!-- End Page Title -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2><?php echo $news->title;?></h2>
        <p><?php echo htmlspecialchars_decode($news->description);?></p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!--<div class="row col-lg-12">
          <h4 class="mt-3 mb-3">मान्यवर  महोदय/ महोदया, आप सभी को सूचित किया जाता है  की, अत्यन्त हर्ष का विषय है कि प्रतिवर्षानुसार इस वर्ष भी पालीवाल सेवा मंडल नागपुर द्वारा  दीपावली मिलन एवं अन्नकूट महोत्सव बड़े ही धार्मिक एवं भक्तिमयी वातावरण में मनाया जावेगा। अतः समस्त पालीवाल ब्राह्मण समाज जन उपस्थित होकर धर्मलाभ लेवें। | </h4>
        </div> -->

      


        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          
          <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">



            <?php 
              if (!empty($newsImages)): 
                //print_r($newsImages); exit; 
                foreach ($newsImages as $image): 
                  $newsImageID = $image->id;
                  /* if(isset($image->file_name) && $image->file_name !=''){                    
                    $img = !empty($image->file_name) ? '/uploads/news/'.$image->file_name : '/img/default-news.jpg';
                  } */
                  if(isset($image->file_name) && $image->file_name !=''){ 
                    $img = !empty($image->public_url) ? $image->public_url : '/img/image-not-found.png';
                  }
            ?>

            <div class="col-lg-4 col-md-4 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image($img, array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => $news->title, 'title' => $news->title, 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>',$img,['title'=>$news->title, 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <!--<div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3><?php //echo $news->title;?></h3>
                  
                </div> -->
              </div>
            </div>

            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <p colspan="6" class="text-center">No records found.</p>
            </div>
            <?php endif; ?>
            
            

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->