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

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-motion">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-7.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-7.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      <!-- <a href="assets/img/portfolio/portfolio-7.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-motion"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> 
                      -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">Motion</span>
                  <h3>Product Animation Reel</h3>
                  <p>Donec ullamcorper nulla non metus auctor fringilla dapibus.</p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-brand">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-4.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-4.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      <!-- <a href="assets/img/portfolio/portfolio-4.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-brand"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">Branding</span>
                  <h3>Luxury Brand Package</h3>
                  <p>Aenean lacinia bibendum nulla sed consectetur elit.</p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-2.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">

                    <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-2.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      <!--
                      <a href="assets/img/portfolio/portfolio-2.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-web"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a>
                      -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">Web Design</span>
                  <h3>E-commerce Platform</h3>
                  <p>Nullam id dolor id nibh ultricies vehicula ut id elit.</p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/portfolio/portfolio-11.webp', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                      <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/invent/assets/img/portfolio/portfolio-11.webp',['title'=>'Parichay Patra - Online Registration', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      <!-- <a href="assets/img/portfolio/portfolio-11.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-graphics"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a>
                      -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">Graphics</span>
                  <h3>Digital Art Collection</h3>
                  <p>Cras mattis consectetur purus sit amet fermentum.</p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->


    <!-- Service Details Section -->
    <section id="service-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">

          <div class="col-lg-6">
            <div class="service-main-image" data-aos="zoom-in" data-aos-delay="200">
             
              <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/services/services-4.webp', array('class'=>'img-fluid rounded-4', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
              <div class="experience-badge">
                <span>10+</span>
                <p>Years Experience</p>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="service-main-content">
              <div class="section-header" data-aos="fade-up">
                <span class="section-subtitle">About Us – Paliwal Seva Mandal</span>
                <h2>Paliwal Seva Mandal</h2>
              </div>
              <p class="lead" data-aos="fade-up" data-aos-delay="100">
                Paliwal Seva Mandal is a non-profit community organization dedicated to the upliftment, unity, and cultural preservation of the Paliwal community. Established with a vision to serve society and promote our rich heritage, the Mandal works tirelessly to support social welfare activities, educational development, cultural celebrations, and youth empowerment initiatives.
              </p>
              <p data-aos="fade-up" data-aos-delay="200">
                Our mission is to foster harmony and provide a strong support system for community members across all age groups. We organize a wide range of activities, including matrimonial meets, blood donation drives, health check-up camps, cultural festivals, scholarships for students, career guidance seminars, and charitable outreach for those in need.
              </p>
              <p data-aos="fade-up" data-aos-delay="200">
                Paliwal Seva Mandal also plays an important role in preserving traditional values while encouraging the next generation to embrace leadership and community service. We believe in inclusive growth, where every individual has the opportunity to contribute to and benefit from the collective progress of the community.
              </p>
              <p data-aos="fade-up" data-aos-delay="200">
                Through compassion, collaboration, and cultural pride, we continue to build a stronger, more connected Paliwal society.
              </p>

              <ul class="service-benefits" data-aos="fade-up" data-aos-delay="300">
                <li><i class="bi bi-check2-circle"></i> Increase brand visibility and online presence</li>
                <li><i class="bi bi-check2-circle"></i> Drive more qualified traffic to your website</li>
                <li><i class="bi bi-check2-circle"></i> Convert more visitors into valuable customers</li>
                <li><i class="bi bi-check2-circle"></i> Measurable results and return on investment</li>
              </ul>
            </div>
          </div>

        </div>

        <div class="service-tabs mt-5" data-aos="fade-up">
          <ul class="nav nav-tabs" id="service-details-tabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="service-details-tab-1-tab" data-bs-toggle="tab" data-bs-target="#service-details-tab-1" type="button" role="tab" aria-selected="true">
                <i class="bi bi-search"></i> SEO Services
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="service-details-tab-2-tab" data-bs-toggle="tab" data-bs-target="#service-details-tab-2" type="button" role="tab" aria-selected="false">
                <i class="bi bi-megaphone"></i> PPC Management
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="service-details-tab-3-tab" data-bs-toggle="tab" data-bs-target="#service-details-tab-3" type="button" role="tab" aria-selected="false">
                <i class="bi bi-people"></i> Social Media
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="service-details-tab-4-tab" data-bs-toggle="tab" data-bs-target="#service-details-tab-4" type="button" role="tab" aria-selected="false">
                <i class="bi bi-envelope"></i> Email Marketing
              </button>
            </li>
          </ul>
          <div class="tab-content" id="service-details-tabs-content">
            <div class="tab-pane fade show active" id="service-details-tab-1" role="tabpanel">
              <div class="row align-items-center">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/services/services-5.webp', array('class'=>'img-fluid rounded-4', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                  <h3>Search Engine Optimization</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo. Proin gravida nibh vel velit auctor aliquet.</p>
                  <div class="row gy-4 mt-3">
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-graph-up-arrow"></i>
                        <h4>Keyword Research</h4>
                        <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-link"></i>
                        <h4>Link Building</h4>
                        <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="service-details-tab-2" role="tabpanel">
              <div class="row align-items-center">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/services/services-6.webp', array('class'=>'img-fluid rounded-4', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                  <h3>Pay-Per-Click Management</h3>
                  <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.</p>
                  <div class="row gy-4 mt-3">
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-google"></i>
                        <h4>Google Ads</h4>
                        <p>Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam.</p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-bar-chart"></i>
                        <h4>Conversion Tracking</h4>
                        <p>Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="service-details-tab-3" role="tabpanel">
              <div class="row align-items-center">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/services/services-7.webp', array('class'=>'img-fluid rounded-4', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                  <h3>Social Media Marketing</h3>
                  <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint.</p>
                  <div class="row gy-4 mt-3">
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-layout-text-window"></i>
                        <h4>Content Creation</h4>
                        <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur.</p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-calendar-check"></i>
                        <h4>Scheduling &amp; Analytics</h4>
                        <p>Quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="service-details-tab-4" role="tabpanel">
              <div class="row align-items-center">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                  <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/services/services-8.webp', array('class'=>'img-fluid rounded-4', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                  <h3>Email Marketing Campaigns</h3>
                  <p>Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae.</p>
                  <div class="row gy-4 mt-3">
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-envelope-check"></i>
                        <h4>Automated Sequences</h4>
                        <p>Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores.</p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="feature-item">
                        <i class="bi bi-pie-chart"></i>
                        <h4>Analytics &amp; Reporting</h4>
                        <p>Ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="service-testimonial mt-5" data-aos="fade-up" data-aos-delay="100">
          <div class="row">
            <div class="col-lg-10 mx-auto">
              <div class="testimonial-card">
                <div class="row align-items-center">
                  <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="client-info d-flex align-items-center">
                      <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-5.webp', array('class'=>'img-fluid rounded-circle', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                      <div>
                        <h4>Michael Chen</h4>
                        <p>Marketing Director</p>
                        <div class="stars">
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-8" data-aos="fade-in" data-aos-delay="300">
                    <div class="quote">
                      <i class="bi bi-quote"></i>
                      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="service-cta mt-5 text-center" data-aos="zoom-in">
          <h3>Parichay Patra - Online Registration</h3>
          <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>
          <?php echo htmlspecialchars_decode($this->Html->link('Get Started <i class="bi bi-arrow-right"></i>','/parichay-online-registration',['title'=>'Parichay Patra - Online Registration','class'=>'btn-service'])); ?>
        </div>

      </div>

    </section><!-- /Service Details Section -->


