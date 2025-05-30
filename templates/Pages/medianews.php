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

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>मीडिया समाचार</h2>
        <p>पालीवाल सेवा मंडल एक गैर-लाभकारी सामुदायिक संगठन है जो पालीवाल समाज के उत्थान, एकता और सांस्कृतिक संरक्षण के लिए समर्पित है।</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <!-- <div class="portfolio-filters-container" data-aos="fade-up" data-aos-delay="200">
            <ul class="portfolio-filters isotope-filters">
              <li data-filter="*" class="filter-active">All Work</li>
              <li data-filter=".filter-web">Web Design</li>
              <li data-filter=".filter-graphics">Graphics</li>
              <li data-filter=".filter-motion">Motion</li>
              <li data-filter=".filter-brand">Branding</li>
            </ul>
          </div> -->

          <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/news-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));
                  //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-1.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/news-1.jpeg',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>

                      <!-- <a href="assets/img/portfolio/portfolio-1.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-web"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php                                    
                   echo htmlspecialchars_decode($this->Html->image('/img/news-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));
                  //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-10.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));
                  ?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">

                    <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/news-1.jpeg',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>

                      <!-- <a href="assets/img/portfolio/portfolio-10.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-graphics"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->
            <!--
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-motion">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-7.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-7.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div>
            -->
            <!-- End Portfolio Item -->
            <!--
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-brand">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-4.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-4.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                     
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div>
            -->
            <!-- End Portfolio Item -->
            <!--
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-2.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">

                    <?php 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-2.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                     
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div>
            -->
            <!-- End Portfolio Item -->
            <!--
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-11.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-11.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div>
            -->
            <!-- End Portfolio Item -->
            

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->