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
                <h3 class="feature-title">शैक्षणिक सहायता<!-- Educational Support --></h3>
                <p class="feature-text">युवाओं के लिए छात्रवृत्तियाँ, कोचिंग, और करियर मार्गदर्शन।<!-- Scholarships, coaching, and career guidance for youth.--></p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-window"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">वैवाहिक सहायता<!-- Matrimonial Assistance --></h3>
                <p class="feature-text">समुदाय के सदस्यों को उपयुक्त जीवनसाथी खोजने में सहायता करना।<!-- Helping community members find the right life partners. --></p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">स्वास्थ्य और कल्याण<!-- Health & Welfare --></h3>
                <p class="feature-text">रक्तदान शिविरों, स्वास्थ्य जांच शिविरों और जागरूकता अभियानों का आयोजन।<!-- Organizing blood donation camps, health checkups, and awareness drives. --></p>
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
                <h3 class="feature-title">सांस्कृतिक कार्यक्रम: <!-- Cultural Programs: --></h3>
                <p class="feature-text">त्योहारों का उत्सव, कार्यक्रमों का आयोजन, और युवाओं की भागीदारी को प्रोत्साहित करना।<!-- Celebrating festivals, hosting events, and encouraging youth participation.</p> -->
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">आपातकालीन सहायता<!-- Emergency Assistance --></h3>
                <p class="feature-text">चिकित्सा, वित्तीय या प्राकृतिक आपदा जैसी संकट की स्थितियों में सहायता। <!-- Support during medical, financial, or natural crisis situations. --></p>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Hero Section -->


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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/motilal-khubchandji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'title' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-1.webp', array('class'=>'img-fluid', 'alt' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'title' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>"")));?>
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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/rajendra-mohanlalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल', 'title' => 'श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-6.webp', array('class'=>'img-fluid', 'alt' => 'श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल', 'title' => 'श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल', 'height'=>"", 'width'=>"")));?>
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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/durga-bhojraji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्रीमती दुर्गा भोजराजी (हरजाल) पालीवाल', 'title' => 'श्रीमती दुर्गा भोजराजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/janardan-kishorilalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री प. जनार्दन किशोरीलालजी (हरजाल) पालीवाल', 'title' => 'श्री प. जनार्दन किशोरीलालजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-3.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/amar-nandkishorji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री अमर नंदकिशोरजी (सुहाम) पालीवाल', 'title' => 'श्री अमर नंदकिशोरजी (सुहाम) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-1.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/radheshyam-bakshilalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'CA श्री राधेश्याम बक्षीरामजी (धामत) पालीवाल', 'title' => 'CA श्री राधेश्याम बक्षीरामजी (धामत) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/amol-shivnarayanji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री अमोल शिवनारायणजी (पुनंद) पालीवाल', 'title' => 'श्री अमोल शिवनारायणजी (पुनंद) पालीवाल', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/rohin-gopalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री रोहीन गोपालजी (सुहाम)', 'title' => 'श्री रोहीन गोपालजी (सुहाम)', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-3.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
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

      <!-- Section Title -->
      <div class="container mt-5" data-aos="fade-up">
        <h3 class="text-center">पालीवाल सेवा मंडल, नागपुर में नई कार्यकारिणी का गठन : </h3>
        <p>पालीवाल सेवा मंडल की 26 वि कार्यकारिणी  के चुनाव पालीवाल सेवा मंडल के सीताबर्डी,नागपुर स्थित भवन में दिनांक 27 अप्रैल 2025 चुनाव अधिकारी श्री विजय चुन्नीलाल (हरजाल) पालीवाल व सहायक चुनाव अधिकारी श्री सुनील मथुराप्रसाद पालीवाल की देखरेख में चुनाव प्रक्रिया पूर्ण हुई l अध्यक्ष पद के लिए श्री मोतीलाल खूबचंद हरजाल (पालीवाल) 367 मतों से विजयी हुए, सचिव श्री अमर पालीवाल और अन्य कार्यकारिणी निर्विरोध चुने गए l </p>
        <p> अन्य कार्यकारिणी में श्री राजेंद्र ठोमा – उपाध्यक्ष, श्रीमती दुर्गा भोजराज पालीवाल – महिला उपाध्यक्षा, श्री पंडित जनार्दन पालीवाल - कोषाध्यक्ष, CA श्री राधेश्याम पालीवाल-सह्कोषाध्यक्ष श्री अमोल शिवनारायण पालीवाल – उपमंत्री व श्री रोहिन गोपाल पालीवाल- छात्रमंत्री नियुक्त हुए. श्रीमती डॉ. सुनीता गोपालजी पालीवाल, श्रीमती डॉ. प्रियंका प्रशांतजी पालीवाल, श्री राधेश्याम सुन्दरलालजी पालीवाल, श्री बालकिशन पालीवाल, श्री भगवतीप्रसाद पालीवाल, श्री रमेश पालीवाल, श्री सचिन शर्मा, श्री नितिन पालीवाल, श्री पं  रमेश पालीवाल, श्री डॉ. भरत पालीवाल और श्री मिलिन्द्कुमार पालीवाल कार्यकारिणी सदस्य नियुक्त हुए. </p>
        <p> श्री वसंत मुरलीधरजी पालीवाल पूर्व अध्यक्ष और श्री श्रीकृष्णजी (हरजाल) पालीवाल पूर्व सचिव ने पुष्पगुच्छ और माला पहनाकर निर्वाचित अध्यक्ष और सचिव का स्वागत किया l</p>
        <p> प्रथम अध्यक्षीय भाषण में, श्री मोतीलाल खूबचंद हरजाल (पालीवाल) इन्होने पूर्व अध्यक्ष श्री नारायणजी महावीरजी सुहाम, श्री अशोकजी प्रेमशंकरजी (हरजाल) पालीवाल, श्री योगेश देवचंद (बुनिया) पालीवाल, श्री ललितमोहन पालीवाल, श्री अश्विनजी  सुहाम पालीवाल, और श्री संजय बन्सीलालजी (कुलधर)  इनका आभार मानते हुए सिर झुकाकर मुझपर भरोसा करने के लिए पालीवाल सेवा मंडल के भवन मे सभी उपस्थित सदस्यको का आभार व्यक्त करता हूं तथा  समाज के हित के लिए सदा तत्पर और प्रतिबद्द रहूँगा.</p>
        <p> श्री अमर पालीवाल ने सभी सदस्य, सभीपूर्व अध्यक्ष और श्री गिरिषजी पालीवाल, श्री विजय पालीवाल, श्री सुनील पालीवाल, श्री प्रेमराज जी पालीवाल, श्री राधेश्याम पालीवाल श्री आशुतोष सुहाम, श्री आशीष पालीवाल , श्री रवि पालीवाल का आभार मानते हुए सभा समाप्ति की घोषणा की. </p>
        <p> </p>
        <p> </p>
        <p> </p>
      </div><!-- End Section Title -->

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h3>कार्यकारिणी सदस्य </h3>
        <p>पालीवाल सेवा मंडल, नागपूर </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/sunita-gopalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्रीमती डॉ. सुनीता  गोपालजी (भायल) पालीवाल', 'title' => 'श्रीमती डॉ. सुनीता  गोपालजी (भायल) पालीवाल', 'height'=>"", 'width'=>"")));
                ?>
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
                <h4>डॉ. सुनीता  गोपालजी (भायल) पालीवाल </h4>
                <!-- <span class="position">अध्यक्ष</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/priyanka-prashantji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्रीमती डॉ. प्रियांका प्रशांतजी (धामत) पालीवाल', 'title' => 'श्रीमती डॉ. प्रियांका प्रशांतजी (धामत) पालीवाल', 'height'=>"", 'width'=>"")));
                ?>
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
                <h4>श्रीमती डॉ. प्रियांका प्रशांतजी (धामत) पालीवाल </h4>
                <!--<span class="position">उपाधयक्ष</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/radheshyam-sundarlalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री राधेश्याम सुंदरलालजी (पुनंद) पालीवाल', 'title' => 'श्री राधेश्याम सुंदरलालजी (पुनंद) पालीवाल', 'height'=>"", 'width'=>"")));
               ?>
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
                <h4>श्री राधेश्याम सुंदरलालजी (पुनंद) पालीवाल</h4>
                <!-- <span class="position">उपाधयक्ष(महिला)</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/balkishan-somrajji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री बालकिशन सोमराजजी (पुनंद) पालीवाल', 'title' => 'श्री बालकिशन सोमराजजी (पुनंद) पालीवाल', 'height'=>"", 'width'=>"")));
                ?>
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
                <h4>श्री बालकिशन सोमराजजी (पुनंद) पालीवाल</h4>
                <!-- <span class="position">कोषाध्यक्ष</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->


          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/bhagvatiprasad-satidanji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री भगवती प्रसाद सथीदानजी (धामत) पालीवाल', 'title' => 'श्री भगवती प्रसाद सथीदानजी (धामत) पालीवाल', 'height'=>"", 'width'=>""))); ?>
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
                <h4>श्री भगवती प्रसाद सथीदानजी (धामत) पालीवाल</h4>
                <!-- <span class="position">मंत्री(सचिव)</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/ramesh-amritlalji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री रमेश अमृतलालजी (हरजाल) पालीवाल ', 'title' => 'श्री रमेश अमृतलालजी (हरजाल) पालीवाल ', 'height'=>"", 'width'=>"")));
                ?>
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
                <h4>श्री रमेश अमृतलालजी (हरजाल) पालीवाल  </h4>
                <!-- <span class="position">सह-कोषाध्यक्ष</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/sachin-ghanshyamji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री सचिन घनश्यामजी (धामत) शर्मा', 'title' => 'श्री सचिन घनश्यामजी (धामत) शर्मा', 'height'=>"", 'width'=>"")));
                //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-f-6.webp', array('class'=>'img-fluid', 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
                <h4>श्री सचिन घनश्यामजी (धामत) शर्मा</h4>
                <!-- <span class="position">उपमंत्री</span>  -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/nitin-badriprasadji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री नितीन बद्रीप्रसादजी (हरजाल) पालीवाल', 'title' => 'श्री नितीन बद्रीप्रसादजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>"")));?>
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
                <h4>श्री नितीन बद्रीप्रसादजी (हरजाल) पालीवाल </h4>
                <!-- <span class="position">छात्रमंत्री</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/ramesh-shrikisanji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री रमेश श्रीकिसनजी (धामत) पालीवाल ', 'title' => 'श्री रमेश श्रीकिसनजी (धामत) पालीवाल ', 'height'=>"", 'width'=>""))); ?>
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
                <h4>श्री रमेश श्रीकिसनजी (धामत) पालीवाल </h4>
                <!-- <span class="position">छात्रमंत्री</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/bharat-girijashankarji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री डॉ.भरत गिरिजाशंकरजी (धामत) पालीवाल', 'title' => 'श्री डॉ.भरत गिरिजाशंकरजी (धामत) पालीवाल', 'height'=>"", 'width'=>""))); ?>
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
                <h4>श्री डॉ.भरत गिरिजाशंकरजी (धामत) पालीवाल</h4>
                <!-- <span class="position">छात्रमंत्री</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
               
                <?php 
                echo htmlspecialchars_decode($this->Html->image('/img/members/milindkumar-devchandji-paliwal.jpeg', array('class'=>'img-fluid', 'alt' => 'श्री एड. मिलिन्दकुमार देवचंदजी (सुहाम) पालीवाल', 'title' => 'श्री एड. मिलिन्दकुमार देवचंदजी (सुहाम) पालीवाल ', 'height'=>"", 'width'=>""))); ?>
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
                <h4>श्री एड. मिलिन्दकुमार देवचंदजी (सुहाम) पालीवाल </h4>
                <!-- <span class="position">छात्रमंत्री</span> -->
              </div>
            </div>
          </div><!-- End Team Member -->



        </div>

        

      </div>

</section><!-- /Team Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p class="who-we-are">हम कौन हैं</p>
            <h3>रचनात्मक रणनीति के साथ क्षमता को उजागर करना</h3>
            <p class="fst-italic">
              <b>पालीवाल सेवा मंडल</b> एक समर्पित सामुदायिक संगठन है, जो पालीवाल समाज को सांस्कृतिक संरक्षण, सामाजिक उत्थान और शैक्षणिक समर्थन के माध्यम से सशक्त बनाने के लिए कार्यरत है। हम एकता, करुणा और एक मजबूत, जुड़ा हुआ समाज बनाने के साझा लक्ष्य से प्रेरित हैं। विभिन्न क्षेत्रों में सक्रिय सदस्य और स्वयंसेवकों के साथ, हम अपने लोगों के जीवन में वास्तविक परिवर्तन लाने का प्रयास करते हैं।
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> <span>पालीवाल सेवा मंडल में हमारा विश्वास है कि हर व्यक्ति में असीम संभावनाएं होती हैं। </span></li>
              <li><i class="bi bi-check-circle"></i> <span>नवाचारी पहलों, युवाओं की भागीदारी कार्यक्रमों, डिजिटल पहुंच और समुदाय-नेतृत्व वाली रणनीतियों के माध्यम से, हम रचनात्मकता का उपयोग करके नए अवसरों को जन्म देते हैं।</span></li>
              <li><i class="bi bi-check-circle"></i> <span>चाहे शिक्षा हो, स्वास्थ्य, उद्यमिता या संस्कृति — हमारा दृष्टिकोण परंपरा और आधुनिक सोच का समन्वय करके अगली पीढ़ी को सशक्त बनाना है।</span></li>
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

