<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">मीडिया और समाचार</li>
          </ol>
        </div>
      </nav>

      
    </div><!-- End Page Title -->

    <!-- Team Section -->
    <section id="team" class="team section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>मीडिया समाचार</h2>
        <p>ज्ञान, समर्पण और सहयोग के माध्यम से पालीवाल समाज की सेवा करना।</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">

        <?php 
          if (!empty($news)): 
            //print_r($news); exit; 
            foreach ($news as $news): 
        ?>

          <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                if(isset($news->news_images) && !empty($news->news_images)){
                  //print_r($news->news_images);
                  //$img = !empty($news->news_images[0]->file_name) ? '/uploads/news/'.$news->news_images[0]->file_name : '/img/default-news.jpg';
                  $img = !empty($news->news_images[0]->public_url) ? $news->news_images[0]->public_url : '/img/image-not-found.png';

                  echo htmlspecialchars_decode($this->Html->image($img, array('class'=>'img-fluid', 'alt' => $news->title, 'title' => $news->title, 'height'=>"", 'width'=>"")));
                }
                ?>
                <div class="team-overlay">
                  <p><?php echo $news->title; ?></p>
                  <div class="team-social">
                   
                    <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>', '/pages/newsgallery/'.$news->id, ['title' => $news->title, 'class' => ''])); ?>
                    <!-- <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a> -->
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4><?php echo htmlspecialchars_decode($this->Html->link($news->title, '/pages/newsgallery/'.$news->id, ['title' => $news->title, 'class' => 'text-dark'])); ?></h4>
                 <?php echo htmlspecialchars_decode($this->Html->link('<span class="position">आगे पढ़ें ...</span>', '/pages/newsgallery/'.$news->id, ['title' => 'आगे पढ़ें ...', 'class' => ''])); ?> &nbsp; <span class="position"><?= $news->event_date->format('d-M-Y') ?></span>
              </div>
            </div>
          </div><!-- End Team Member -->
          <?php endforeach; ?>
          <?php else: ?>
          <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
              <p colspan="6" class="text-center">No records found.</p>
          </div>
          <?php endif; ?>

        </div>

      </div>

    </section><!-- /Team Section -->




<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->