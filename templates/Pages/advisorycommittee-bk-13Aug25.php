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
            <li class="current">आजीवन सदस्य सूची</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">आजीवन सदस्य सूची</h1>
              <p class="mb-0">Paliwal Seva Mandal is a non-profit community organization dedicated to the upliftment, unity, and cultural preservation of the Paliwal community.</p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

        <!-- Team Section -->
<section id="team" class="team section light-background">

      <!-- Section Title -->
      <!-- <div class="container section-title" data-aos="fade-up">
        <h2>नव निर्वाचित २६ वि कार्यकारिणी </h2>
        <p>पालीवाल सेवा मंडल, नागपूर </p>
      </div> -->
      <!-- End Section Title -->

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



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->

