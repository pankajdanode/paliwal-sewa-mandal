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
            <li class="current">हम कौन हैं</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">हम कौन हैं</h1>
              <p class="mb-0"><b>पालीवाल सेवा मंडल</b> एक समर्पित सामुदायिक संगठन है, जो पालीवाल समाज को सांस्कृतिक संरक्षण, सामाजिक उत्थान और शैक्षणिक समर्थन के माध्यम से सशक्त बनाने के लिए कार्यरत है।</p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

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



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->