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
            <li class="current">Head Office</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">नव निर्वाचित २६ वि कार्यकारिणी</h1>
              <p class="mb-0">पालीवाल सेवा मंडल, नागपूर</p>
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


