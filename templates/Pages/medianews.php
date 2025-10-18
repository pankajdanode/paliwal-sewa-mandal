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
        <p>ज्ञान, समर्पण और सहयोग के माध्यम से पालीवाल समाज की सेवा करना।</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row col-lg-12">
          <h4 class="mt-3 mb-3">मान्यवर  महोदय/ महोदया, आप सभी को सूचित किया जाता है  की, अत्यन्त हर्ष का विषय है कि प्रतिवर्षानुसार इस वर्ष भी पालीवाल सेवा मंडल नागपुर द्वारा  दीपावली मिलन एवं अन्नकूट महोत्सव बड़े ही धार्मिक एवं भक्तिमयी वातावरण में मनाया जावेगा। अतः समस्त पालीवाल ब्राह्मण समाज जन उपस्थित होकर धर्मलाभ लेवें। | </h4>
        </div>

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
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/diwali-25/img-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'दीपावली मिलन एवं अन्नकूट महोत्सव | 26 अक्टूबर 2025', 'title' => 'दीपावली मिलन एवं अन्नकूट महोत्सव | 26 अक्टूबर 2025', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/diwali-25/img-1.jpeg',['title'=>'मान्यवर  महोदय/ महोदया, आप सभी को सूचित किया जाता है  की, अत्यन्त हर्ष का विषय है कि प्रतिवर्षानुसार इस वर्ष भी पालीवाल सेवा मंडल नागपुर द्वारा  दीपावली मिलन एवं अन्नकूट महोत्सव बड़े ही धार्मिक एवं भक्तिमयी वातावरण में मनाया जावेगा। अतः समस्त पालीवाल ब्राह्मण समाज जन उपस्थित होकर धर्मलाभ लेवें। |', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>दीपावली मिलन एवं अन्नकूट महोत्सव | 26 अक्टूबर 2025
                  </h3>
                  
                </div>
              </div>
            </div>
            
            
            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-1.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-2.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-2.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-3.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-3.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-4.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-4.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-5.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-5.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-6.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-6.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-7.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-7.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-8.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-8.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-9.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-9.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/kojagiri-2025/img-10.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'title' => 'कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/kojagiri-2025/img-10.jpeg',['title'=>'आज दिनांक ०६ अक्टूबर २०२५ को कोजागिरी पुर्णिमा एवं संगीतमय संध्या पालीवाल सेवा मंडल नागपुर में शाम 8.00 बजे से आयोजित की गई, इस शरद पूर्णिमा के अवसरपर आयोजित कार्यक्रम में  श्री नवीनजी, श्री किशोरजी श्री राजेंद्रजी श्री जनार्दनजी श्री डालचंदजी एवं श्रीमती ज्योतिजी  एवं  श्रीमती ममताजी (पांढुरना) ने संगीतमय प्रस्तुति देकर कार्यक्रम की शोभा बढ़ायि.', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>कोजागिरी पुर्णिमा एवं संगीतमय संध्या | ०६ अक्टूबर २०२५
                  </h3>
                  
                </div>
              </div>
            </div>
          

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/solar-plant-inaguration/img-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'सोलर प्लांट का उद्घाटन | 28 सितम्बर 2025', 'title' => 'सोलर प्लांट का उद्घाटन | 28 सितम्बर 2025', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/solar-plant-inaguration/img-1.jpeg',['title'=>'आज दिनांक 28 सितम्बर 2025 को पालीवाल सेवा मंडल का द्वितीय फेज 9.43 kw सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष अ भा पा  ब्रा संघ  एवं पूर्व अध्यक्ष पालीवाल सेवा मंडल द्वारा किया गया इस समय श्री  संजयजी कुलधर, श्री  प्रमोदजी ठोमा ,  डॉ राजेशजी जाजिया, श्री जयप्रकाशजी   आदिया, श्रीमती शीलाजी शर्मा,  राजेशजी भायल टाकळघाट, श्री उपेंद्रजी शर्मा, श्री सेठू जी, श्री सुनील जी CA एवं समस्त कार्यकारिणी उपस्थित थी।', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष । 28 सितम्बर 2025
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/solar-plant-inaguration/img-2.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'सोलर प्लांट का उद्घाटन, 28 सितम्बर 2025', 'title' => 'सोलर प्लांट का उद्घाटन, 28 सितम्बर 2025', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/solar-plant-inaguration/img-2.jpeg',['title'=>'आज दिनांक 28 सितम्बर 2025 को पालीवाल सेवा मंडल का द्वितीय फेज 9.43 kw सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष अ भा पा  ब्रा संघ  एवं पूर्व अध्यक्ष पालीवाल सेवा मंडल द्वारा किया गया इस समय श्री  संजयजी कुलधर, श्री  प्रमोदजी ठोमा ,  डॉ राजेशजी जाजिया, श्री जयप्रकाशजी   आदिया, श्रीमती शीलाजी शर्मा,  राजेशजी भायल टाकळघाट, श्री उपेंद्रजी शर्मा, श्री सेठू जी, श्री सुनील जी CA एवं समस्त कार्यकारिणी उपस्थित थी।', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष । 28 सितम्बर 2025
                  </h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/solar-plant-inaguration/img-3.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'सोलर प्लांट का उद्घाटन, 28 सितम्बर 2025', 'title' => 'सोलर प्लांट का उद्घाटन, 28 सितम्बर 2025', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/solar-plant-inaguration/img-3.jpeg',['title'=>'आज दिनांक 28 सितम्बर 2025 को पालीवाल सेवा मंडल का द्वितीय फेज 9.43 kw सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष अ भा पा  ब्रा संघ  एवं पूर्व अध्यक्ष पालीवाल सेवा मंडल द्वारा किया गया इस समय श्री  संजयजी कुलधर, श्री  प्रमोदजी ठोमा ,  डॉ राजेशजी जाजिया, श्री जयप्रकाशजी   आदिया, श्रीमती शीलाजी शर्मा,  राजेशजी भायल टाकळघाट, श्री उपेंद्रजी शर्मा, श्री सेठू जी, श्री सुनील जी CA एवं समस्त कार्यकारिणी उपस्थित थी।', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>सोलर प्लांट का उद्घाटन श्रीमान योगेश जी  बुनिया पूर्व अध्यक्ष । 28 सितम्बर 2025
                  </h3>
                  
                </div>
              </div>
            </div>


            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-1.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>


            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-2.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-2.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-3.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-3.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-4.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-4.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-5.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-5.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-6.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-6.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-7.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-7.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-8.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-8.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-9.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-9.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-10.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-10.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-11.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-11.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-12.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-12.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-13.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/khelkud-13.jpeg',['title'=>'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));  
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>खेलकूद प्रतियोगिता, १० अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>


            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-1.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'', 'class'=>'details-link']));                     
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">News</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  <!-- <p>मान्यवर  महोदय/ महोदया, आप सभी को सूचित किया जाता है  की, ९ अगस्त २०२५  समय सुबह ९.३० स्थान पालीवाल सेवा मंडल, नागपुर की ओर से श्रावणी पूर्णिमा के दिन  पालीवाल एकता दिवस के रूप में मनाया गया | </p> -->
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-2.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-2.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-3.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-3.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-4.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-4.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-5.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-5.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-6.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-6.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-7.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-7.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-8.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-8.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

           

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-10.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-10.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-11.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-11.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>


            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-13.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-13.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/gallery/9-april-14.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'title' => 'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'height'=>"", 'width'=>"")));?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/gallery/9-april-14.jpeg',['title'=>'पालीवाल एकता दिवस, ९ अगस्त २०२५', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"]));                   
                     ?>
                      
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल एकता दिवस, ९ अगस्त २०२५</h3>
                  
                </div>
              </div>
            </div>



            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php 
                   echo htmlspecialchars_decode($this->Html->image('/img/news-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'Call to Action', 'title' => 'Call to Action', 'height'=>"", 'width'=>"")));
                  ?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/news-1.jpeg',['title'=>'नागपूर कि कार्यकारिणी का गठन', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'नागपूर कि कार्यकारिणी का गठन', 'class'=>'details-link']));                     
                     ?>

                      <!-- <a href="assets/img/portfolio/portfolio-1.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-web"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
                  <h3>पालीवाल सेवा मंडल, नागपूर </h3>
                  <p>नागपूर कि कार्यकारिणी का गठन </p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics">
              <div class="portfolio-card">
                <div class="portfolio-image">
                  
                  <?php                                    
                   echo htmlspecialchars_decode($this->Html->image('/img/news-1.jpeg', array('class'=>'img-fluid', 'loading'=>"lazy", 'alt' => 'नागपूर कि कार्यकारिणी का गठन', 'title' => 'नागपूर कि कार्यकारिणी का गठन', 'height'=>"", 'width'=>"")));
                  
                  ?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">

                    <?php 
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>','/img/news-1.jpeg',['title'=>'नागपूर कि कार्यकारिणी का गठन', 'class'=>'glightbox preview-link', 'data-gallery'=>"portfolio-gallery-web"])); 

                     //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-right"></i>','javascript:void(0);',['title'=>'नागपूर कि कार्यकारिणी का गठन', 'class'=>'details-link']));                     
                     ?>

                      <!-- <a href="assets/img/portfolio/portfolio-10.webp" class="glightbox preview-link" data-gallery="portfolio-gallery-graphics"><i class="bi bi-eye"></i></a>
                      <a href="portfolio-details.html" class="details-link"><i class="bi bi-arrow-right"></i></a> -->
                    </div>
                  </div>
                </div>
                <div class="portfolio-content">
                  <span class="category">समाचार</span>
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