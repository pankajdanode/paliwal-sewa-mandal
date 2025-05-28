<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
            <li class="current">Media News</li>
          </ol>
        </div>
      </nav>

      
    </div><!-- End Page Title -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Media News</h2>
        <p>Paliwal Seva Mandal is a non-profit community organization dedicated to the upliftment, unity, and cultural preservation of the Paliwal community.</p>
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


    <!-- Service Details Section -->
    <section id="service-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        

        <div class="service-cta mt-5 text-center" data-aos="zoom-in">
          <h3>Parichay Patra - Online Registration</h3>
          <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>
          <?php echo htmlspecialchars_decode($this->Html->link('Get Started <i class="bi bi-arrow-right"></i>','/parichay-online-registration',['title'=>'Parichay Patra - Online Registration','class'=>'btn-service'])); ?>
        </div>

      </div>

    </section><!-- /Service Details Section -->


