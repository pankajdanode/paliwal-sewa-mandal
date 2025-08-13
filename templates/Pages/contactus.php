<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>


<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">संपर्क करें</li>
          </ol>
        </div>
      </nav>

            
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>संपर्क करें</h2>
        <p>पालीवाल सेवा मंडल में हम आपके जुड़ाव को महत्व देते हैं और हमेशा आपकी सहायता के लिए तत्पर हैं। चाहे आपके पास कोई प्रश्न हो, सुझाव देना हो, या हमारे सामुदायिक कार्यक्रमों और सामाजिक पहलों में भाग लेना चाहते हों — आप हमसे बेझिझक संपर्क कर सकते हैं।

हम सांस्कृतिक कार्यक्रमों, स्वयंसेवा के अवसरों, दान, सदस्यता या सामान्य सहायता से संबंधित सभी पूछताछ का स्वागत करते हैं।

हमारी टीम यह सुनिश्चित करने के लिए प्रतिबद्ध है कि पालीवाल सेवा मंडल के साथ आपका अनुभव अर्थपूर्ण और सहायक हो। आप हमें फोन, ईमेल या नीचे दिए गए संपर्क फ़ॉर्म के माध्यम से संपर्क कर सकते हैं।
<b>हमें आपकी प्रतीक्षा है!</b> </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 mb-5">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-geo-alt"></i>
              </div>
              <h3>हमारा पता</h3>
              <p><b>पालीवाल सेवा मंडल,</b><br> सीताबर्डी, नागपुर - 440012, महाराष्ट्र, भारत</p>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-telephone"></i>
              </div>
              <h3>संपर्क नंबर</h3> फोन नंबर
              <p>फोन नंबर : <span><?php echo Configure::read('ADMIN_CONTACT');?><br>
              <p>मोबाइल : <span><?php echo Configure::read('ADMIN_CONTACT_MOBILE');?><br>
                ईमेल : <?php echo Configure::read('SERVER_ADMIN');?> </p>
            </div>
          </div>

          <!--
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-clock"></i>
              </div>
              <h3>खुलने का समय</h3>
              <p>सोमवार - शनिवार: 9:00 बजे से 18:00 बजे तक<br>
                
              रविवार: बंद</p>
            </div>
          </div> -->

        </div>
        <!--
        <div class="row">
          <div class="col-lg-12">
            <h5>पलिवाल सेवा मंडल से संपर्क करें कार्यक्रम की जानकारी, सहायता, स्वयंसेवा या सदस्यता संबंधित पूछताछ के लिए। हम आपकी सहायता और आपसे जुड़ने के लिए यहां हैं। </h5>

            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">
              <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <input type="text" name="name" class="form-control" placeholder="Your name*" required="">
                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      <input type="email" class="form-control" name="email" placeholder="Email address*" required="">
                    </div>
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      <input type="text" class="form-control" name="phone" placeholder="Phone number*" required="">
                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      <select name="subject" class="form-control" required="">
                        <option value="">Select service*</option>
                        <option value="Service 1">Consulting</option>
                        <option value="Service 2">Development</option>
                        <option value="Service 3">Marketing</option>
                        <option value="Service 4">Support</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group mt-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                      <textarea class="form-control" name="message" rows="6" placeholder="Write a message*" required=""></textarea>
                    </div>
                  </div>
                  <div class="my-3">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your message has been sent. Thank you!</div>
                  </div>
                  <div class="text-center">
                    <button type="submit">Submit Message</button>
                  </div>

                </div>
              </form>
            </div>
          </div>

        </div>
        -->

      </div>
</section><!-- /Contact Section -->

<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->

