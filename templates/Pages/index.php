<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>


 <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center mb-5">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="badge-wrapper mb-3">
              <div class="d-inline-flex align-items-center rounded-pill border border-accent-light">
                <div class="icon-circle me-2">
                  <i class="bi bi-bell"></i>
                </div>
                <span class="badge-text me-3">
                  <!-- Welcome to Paliwal Seva Mandal -->
                   पालीवाल सेवा मंडल में आपका स्वागत है
                </span>
              </div>
            </div>

            <h1 class="hero-title mb-4">
              <!-- Serving the Paliwal community through culture, care, and connection.-->
               "संस्कृति, सेवा और सहयोग के माध्यम से पालीवाल समाज की सेवा करना।"
            </h1>

            <p class="hero-description mb-4">
              <!-- Paliwal Seva Mandal is a non-profit community-driven organization dedicated to the cultural, educational, and social development of the Paliwal community. Our mission is to preserve our rich heritage, support community welfare, and bring people together through meaningful programs and services. -->
               पालीवाल सेवा मंडल एक गैर-लाभकारी समुदाय-आधारित संस्था है, जो पालीवाल समाज के सांस्कृतिक, शैक्षिक और सामाजिक विकास के लिए समर्पित है। हमारा उद्देश्य है हमारी समृद्ध विरासत को संरक्षित रखना, समुदाय के कल्याण में सहयोग करना, और उपयोगी कार्यक्रमों एवं सेवाओं के माध्यम से लोगों को एकजुट करना।
            </p>

            <div class="cta-wrapper">
              <?php echo htmlspecialchars_decode($this->Html->link('Discover More','/aboutus',['title'=>'About Us','class'=>'btn btn-primary'])); ?>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image">
              
              <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/illustration/illustration-16.webp', array('class'=>'img-fluid', 'loading'=>"lazy",'alt' => 'Business Growth', 'title' => 'Business Growth', 'height'=>"", 'width'=>"")));?>
            </div>
          </div>
        </div>

        <div class="row feature-boxes">

          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-gear"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Educational Support</h3>
                <p class="feature-text">Scholarships, coaching, and career guidance for youth.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-window"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Matrimonial Assistance</h3>
                <p class="feature-text">Helping community members find the right life partners.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Health & Welfare</h3>
                <p class="feature-text">Organizing blood donation camps, health checkups, and awareness drives.</p>
              </div>
            </div>
          </div>

          

        </div>

        <div class="row feature-boxes">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Cultural Programs:</h3>
                <p class="feature-text">Celebrating festivals, hosting events, and encouraging youth participation.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Emergency Assistance</h3>
                <p class="feature-text">Support during medical, financial, or natural crisis situations.</p>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p class="who-we-are">Who We Are</p>
            <h3>Unleashing Potential with Creative Strategy</h3>
            <p class="fst-italic">
              Paliwal Seva Mandal is a dedicated community organization focused on empowering the Paliwal community through cultural preservation, social upliftment, and educational support.
              We are driven by unity, compassion, and the shared goal of building a stronger, more connected society. With active members and volunteers across regions, we strive to make a real difference in the lives of our people.
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> <span>At Paliwal Seva Mandal, we believe that every individual has untapped potential. </span></li>
              <li><i class="bi bi-check-circle"></i> <span>Through innovative initiatives, youth engagement programs, digital outreach, and community-led strategies, we harness creativity to unlock new opportunities.</span></li>
              <li><i class="bi bi-check-circle"></i> <span>Whether it’s education, health, entrepreneurship, or culture — our approach blends tradition with modern thinking to empower the next generation.</span></li>
            </ul>
            <a href="#" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
          </div>

          <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">
              <div class="col-lg-6">                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/about/about-portrait-1.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
              </div>
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/about/about-8.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                  <div class="col-lg-12">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/about/about-12.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>

      </div>
    </section><!-- /About Section -->


<!-- Team Section -->
<section id="team" class="team section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>नव निर्वाचित २६ वि कार्यकारिणी </h2>
        <p>पालीवाल सेवा मंडल, नागपूर </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-1.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल </h4>
                <span class="position">अध्यक्ष</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Aliquam tincidunt mauris eu risus. Vestibulum auctor dapibus neque. Nunc dignissim risus id metus.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल </h4>
                <span class="position">उपाधयक्ष</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Cras ornare tristique elit. Integer in dui quis est placerat ornare. Phasellus a lacus a risus.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्रीमती दुर्गा भोजराजी (हरजाल) पालीवाल</h4>
                <span class="position">उपाधयक्ष(महिला)</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-3.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>
                 <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री प. जनार्दन किशोरीलालजी (हरजाल) पालीवाल</h4>
                <span class="position">कोषाध्यक्ष</span>
              </div>
            </div>
          </div><!-- End Team Member -->


          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-1.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री अमर नंदकिशोरजी (सुहाम) पालीवाल </h4>
                <span class="position">मंत्री(सचिव)</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Aliquam tincidunt mauris eu risus. Vestibulum auctor dapibus neque. Nunc dignissim risus id metus.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>CA श्री राधेश्याम बक्षीरामजी (धामत) पालीवाल </h4>
                <span class="position">सह-कोषाध्यक्ष</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="team-card">
              <div class="team-image">
                
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Cras ornare tristique elit. Integer in dui quis est placerat ornare. Phasellus a lacus a risus.</p>
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री अमोल शिवनारायणजी (पुनंद) पालीवाल</h4>
                <span class="position">उपमंत्री</span>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-3.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                <!-- <div class="team-overlay">
                  <p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>
                 <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div> -->
              </div>
              <div class="team-content">
                <h4>श्री रोहीन गोपालजी (सुहाम)</h4>
                <span class="position">छात्रमंत्री</span>
              </div>
            </div>
          </div><!-- End Team Member -->



        </div>

        

      </div>

</section><!-- /Team Section -->

  <!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Voices from the Community</h2>
        <p>Testimonials</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="testimonials-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 800,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 1,
              "spaceBetween": 30,
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "768": {
                  "slidesPerView": 2
                },
                "1200": {
                  "slidesPerView": 3
                }
              }
            }
          </script>
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    " Thanks to Paliwal Seva Mandal, I received the scholarship that helped me complete my engineering! ".
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-8.webp', array('class'=>'', 'alt' => '', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3> श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल </h3>
                      <h4>अध्यक्ष</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    " Their matrimonial events are very well organized and community-friendly. "
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-3.webp', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>Sunita Paliwal</h3>
                      <h4>Member</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram.
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-10.webp', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>Emma Parker</h3>
                      <h4>UX Designer</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit.
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-5.webp', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>David Miller</h3>
                      <h4>Senior Developer</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat.
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-2.webp', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>Michael Davis</h3>
                      <h4>CEO &amp; Founder</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <p>
                    <i class="bi bi-quote quote-icon"></i>
                    Eius ipsam praesentium dolor quaerat inventore rerum odio. Quos laudantium adipisci eius. Accusamus qui iste cupiditate sed temporibus est aspernatur.
                  </p>
                </div>
                <div class="testimonial-profile">
                  <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="profile-info">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-7.webp', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>Sarah Thompson</h3>
                      <h4>Art Director</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->
          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

</section><!-- /Testimonials Section -->




    <section id="service-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        
        <div class="service-cta mt-5 text-center" data-aos="zoom-in">
          <h3>Parichay Patra - Online Registration</h3>
          <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>
          <?php echo htmlspecialchars_decode($this->Html->link('Get Started <i class="bi bi-arrow-right"></i>','/parichay-online-registration',['title'=>'Parichay Patra - Online Registration','class'=>'btn-service'])); ?>
        </div>

      </div>

    </section><!-- /Service Details Section -->

