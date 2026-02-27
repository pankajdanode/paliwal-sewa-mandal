<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<style type="text/css">
.hero .hero-image img {
    width: 100%;
    height: 400px  !important;
    border-radius: 8px;
}
</style>

 <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center mb-5">
          <div class="col-lg-8 mb-4 mb-lg-0">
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
               "ज्ञान, समर्पण और सहयोग के माध्यम से पालीवाल समाज की सेवा करना।"
            </h1>
            <h3>संस्था के उद्देश 	पालीवाल समाज की सर्वतोमुखी उन्नति करना है। इस उद्देश की पूर्ति के लिये संस्था निम्न लिखित कार्य करेगा। </h3>

            <ul class="hero-description mb-4">
              
              <li>पालीवाल धर्मशाला बनाने के लिए निधि एकत्रित करना।</li>
              <li>विद्यार्थियों के लिए छात्रावास बनाने के लिए निधि एकत्रित करना। </li>
              <li>सामाजिक, राष्ट्रीय विषयों पर प्रवचन, वादविवाद, लेख प्रतियेगिता आदि कार्यक्रमों का आयोजन कर समाज के बौध्दिक विकास में योग देना। </li>
              <li>समाज को संगठित कर राष्ट्रोन्नति के कार्य के लिए प्रेरित करना। </li>
              <li>जातीय उन्नति में सहायक साहित्य का निर्माण करना। </li>
              <li>दान,चन्दा, सदस्यता शुल्क तथा अन्यप्रकार की सहायता , कानूनी उपायोसे एकत्रित करना।</li>
              <li>संस्था की स्थावर व जंगम तथा अन्य सब प्रकार की सम्पति का उचित प्रबंध कर के आय का साधन बनाना अथवा संस्था के ही कार्य में उसका उपयोग करना।</li>
              <li>योग्य कानूनी तरीकों से कर्ज लेना, या देने का अधिकार किसी भी समय संस्था की कुल संपत्ती के मूल्य के १/४ से अधिक न होगा।</li>
              <li>मंडल अपने उद्देशों की पूर्ती के लिये उपसमितियां संगठित करेगा।</li>
              <li>विद्यार्थियों को छात्रवृत्ती देकर योग्य सहायता देना। इन विद्यार्थियों से यह अपेक्षा रहेगी कि वे समाज सेवा कार्य में सक्रिय सहयोग देते रहेंगे।</li>
              <li>देशपर अतिवर्षा के कारण अकाल, बाढ या दुर्घटना आदि आपत्ति आ जाये तो उससे त्रस्त लोगों को संस्था की ओर से यथाशक्ति मदद करना।</li>
              <li>उपरोक्त उद्देश्यों की पूर्ति में कोई लाभ निहित नहीं है।</li>
              <li>संस्था की समस्त सम्पति का उपयोग संस्था  के उद्देश्यों की पूर्ति के लिए ही किया जायेगा कोई अन्य व्यक्ति इसका लाभ नहीं उठा सकेगा।</li>
              
            </ul>

            <!-- <div class="cta-wrapper">
              <?php //echo htmlspecialchars_decode($this->Html->link('Discover More','/aboutus',['title'=>'About Us','class'=>'btn btn-primary'])); ?>
            </div> -->
          </div>

          <div class="col-lg-4">
            <div class="hero-image">
              
              <?php 
              echo htmlspecialchars_decode($this->Html->image('/img/samaj-bhavan-new.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy",'alt' => 'पालीवाल सेवा मंडल', 'title' => 'पालीवाल सेवा मंडल', 'height'=>"200", 'width'=>"")));
              //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/illustration/illustration-16.webp', array('class'=>'img-fluid', 'loading'=>"lazy",'alt' => 'Business Growth', 'title' => 'Business Growth', 'height'=>"", 'width'=>"")));?>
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
                 <?php echo htmlspecialchars_decode($this->Html->link('<h3 class="feature-title">शैक्षणिक सहायता</h3>','/scholarships/',['title'=>'शैक्षणिक सहायता','class'=>'text-blue'])); ?>

                <!-- <h3 class="feature-title">शैक्षणिक सहायता</h3>-->
                <p class="feature-text">युवाओं के लिए छात्रवृत्तियाँ, कोचिंग, और करियर मार्गदर्शन।
                  <!-- Scholarships, coaching, and career guidance for youth.-->
                </p>
                 <?php echo htmlspecialchars_decode($this->Html->link('ऑनलाइन पंजीकरण <i class="bi bi-arrow-right"></i>','/scholarships/register',['title'=>'ऑनलाइन पंजीकरण','class'=>'btn-service'])); ?>
              </div>
            </div>
          </div>

          <!-- 
          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-window"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">वैवाहिक सहायता</h3>
                <p class="feature-text">समुदाय के सदस्यों को उपयुक्त जीवनसाथी खोजने में सहायता करना।</p>
              </div>
            </div>
          </div>
          -->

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

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">सांस्कृतिक कार्यक्रम: </h3>
                <p class="feature-text">त्योहारों का उत्सव, कार्यक्रमों का आयोजन, और युवाओं की भागीदारी को प्रोत्साहित करना।
              </div>
            </div>
          </div>

          

        </div>

        <div class="row feature-boxes">

          
          <!--
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">आपातकालीन सहायता</h3>
                <p class="feature-text">चिकित्सा, वित्तीय या प्राकृतिक आपदा जैसी संकट की स्थितियों में सहायता। </p>
              </div>
            </div>
          </div> -->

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
            

            <?php echo htmlspecialchars_decode($this->Html->link('<span>Read More</span><i class="bi bi-arrow-right"></i>','/aboutus',['title'=>'About Us','class'=>'read-more'])); ?>
          </div>

          <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">
              <!--<div class="col-lg-6">                
                <?php //echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-13.jpeg', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
              </div>-->

              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-13.jpeg', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                  <div class="col-lg-12">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-12.jpeg', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                </div>
              </div>


              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-2.jpeg', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                  <div class="col-lg-12">
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-9.jpeg', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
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
        <h2>समुदाय की आवाज़ें</h2>
        <p>प्रशंसापत्र</p>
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
                    <!-- "पलिवाल सेवा मंडल के साथ जुड़ना मेरे जीवन का एक गर्व का क्षण रहा है। यहाँ न केवल समाज के लिए सेवा की भावना है, बल्कि हर व्यक्ति को परिवार की तरह अपनाया जाता है। पिछले वर्ष मैंने मंडल के माध्यम से रक्तदान शिविर में भाग लिया और महसूस किया कि हमारी छोटी-छोटी भागीदारी भी समाज में बड़ा बदलाव ला सकती है। मैं मंडल की टीम को उनके सतत प्रयासों और समाज के लिए निष्कलंक समर्पण के लिए धन्यवाद देता हूँ।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/motilal-khubchandji-paliwal.jpeg', array('class'=>'', 'alt' => '', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));?>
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
                    <!-- "मैंने जीवन में कई संस्थाओं को देखा, लेकिन पलिवाल सेवा मंडल जैसी निष्ठा, ईमानदारी और पारदर्शिता बहुत कम देखने को मिलती है। यहाँ हर सेवा कार्य में एक अपनापन और सम्मान झलकता है। मैं गर्व से कहता हूँ कि ये संगठन नई पीढ़ी के लिए प्रेरणा है।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/rajendra-mohanlalji-paliwal.jpeg', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>श्री राजेंद्र मोहनलालजी (ठोंमा) पालीवाल</h3>
                      <h4>उपाधयक्ष</h4>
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
                    <!-- "पलिवाल सेवा मंडल में महिलाओं को जो सम्मान और भागीदारी का अवसर मिलता है, वह बेहद सराहनीय है। मैंने यहाँ स्वयंसेविका के रूप में कई सामाजिक कार्यक्रमों में हिस्सा लिया और हर बार मुझे नेतृत्व करने का मौका मिला। ये संगठन सचमुच समाज में सकारात्मक बदलाव ला रहा है।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/durga-bhojraji-paliwal.jpeg', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>श्रीमती दुर्गा भोजराजी (हरजाल) पालीवाल</h3>
                      <h4>उपाधयक्ष(महिला)</h4>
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
                    <!-- "मैंने कॉलेज के दौरान पलिवाल सेवा मंडल से जुड़कर पहली बार सामाजिक सेवा के असली मायने समझे। यहाँ युवाओं को जिम्मेदारी सौंपी जाती है, उन्हें आगे बढ़ने के मौके दिए जाते हैं। मंडल ने मुझे आत्मविश्वास और नेतृत्व की भावना दी है।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/amar-nandkishorji-paliwal.jpeg', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>श्री अमर नंदकिशोरजी (सुहाम) पालीवाल</h3>
                      <h4>मंत्री(सचिव)</h4>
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
                    <!-- "पलिवाल सेवा मंडल एक ऐसी संस्था है जो निःस्वार्थ भाव से कार्य करती है। मैंने कई बार उनके द्वारा आयोजित रक्तदान शिविर और स्वास्थ्य जांच अभियान में भाग लिया है और देखा है कि कैसे हर कार्य नियोजन और समर्पण के साथ होता है। ऐसे संगठन समाज की रीढ़ होते हैं।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/radheshyam-bakshilalji-paliwal.jpeg', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>CA श्री राधेश्याम बक्षीरामजी (धामत) पालीवाल</h3>
                      <h4>सह-कोषाध्यक्ष</h4>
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
                    <!-- "मेरे बेटे की पढ़ाई में जब आर्थिक संकट आया, तब पलिवाल सेवा मंडल ने मदद का हाथ बढ़ाया। वो केवल सहायता नहीं थी, वो उम्मीद थी। मैं इस संगठन का आजीवन आभारी रहूंगा।" -->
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->image('/img/members/amol-shivnarayanji-paliwal.jpeg', array('class'=>'', 'alt' => 'Profile Image', 'title' => 'Profile Image', 'height'=>"", 'width'=>"")));?>
                    <div>
                      <h3>श्री अमोल शिवनारायणजी (पुनंद) पालीवाल</h3>
                      <h4>उपमंत्री</h4>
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


<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->


