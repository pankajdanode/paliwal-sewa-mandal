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
            <li class="current">शैक्षणिक सहायता</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">शैक्षणिक सहायता</h1>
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

          <div class="col-lg-12 content" data-aos="fade-up" data-aos-delay="100">
            <!-- <p class="who-we-are">शैक्षणिक सहायता</p> -->
            <h3>पालीवाल सेवा मंडल मुख्य रूप से युवा वर्ग के लिए निम्न सेवाएँ प्रदान करता है:</h3>
            <p class="fst-italic">
              <b>पालीवाल सेवा मंडल</b> एक समर्पित सामुदायिक संगठन है, जो पालीवाल समाज को सांस्कृतिक संरक्षण, सामाजिक उत्थान और शैक्षणिक समर्थन के माध्यम से सशक्त बनाने के लिए कार्यरत है। हम एकता, करुणा और एक मजबूत, जुड़ा हुआ समाज बनाने के साझा लक्ष्य से प्रेरित हैं। विभिन्न क्षेत्रों में सक्रिय सदस्य और स्वयंसेवकों के साथ, हम अपने लोगों के जीवन में वास्तविक परिवर्तन लाने का प्रयास करते हैं।
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> <span><b>छात्रवृत्तियाँ:</b> आर्थिक पिछड़े परिवारों के मेधावी छात्रों को प्रदान की जाती हैं। </span></li>
              <li><i class="bi bi-check-circle"></i> <span><b>कोचिंग:</b> प्रतियोगी परीक्षाओं, बोर्ड परीक्षाओं या अन्य पाठ्यक्रमों के लिए तैयारी कराने में सहायता।</span></li>
              <li><i class="bi bi-check-circle"></i> <span><b>करियर मार्गदर्शन:</b> शिक्षा और करियर की दिशा को स्पष्ट करने में समर्थन, जैसे काउंसलिंग, सेमिनार या वर्कशॉप्स आयोजित करना</span></li>
            </ul>
            
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">
            <div class="row d-flex justify-content-center text-center">     
              <h1 class="heading-title">     
                <?php echo htmlspecialchars_decode($this->Html->link('<span>आवेदन करें </span><i class="bi bi-arrow-right"></i>','/scholarships/register/',['title'=>'स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण','class'=>'read-more'])); ?>
              </h1>
            </div>
          </div>

          <div class="col-lg-12 about-images " data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4 justify-content-center text-center">
              <!-- <div class="col-lg-12">                
                <?php //echo htmlspecialchars_decode($this->Html->image('/img/logo-main.png', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"60px", 'width'=>"")));?>
              </div> -->
               <!--<div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">                    
                    <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/about/about-8.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                 <div class="col-lg-12">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/about/about-12.webp', array('class'=>'img-fluid', 'alt' => '', 'title' => '', 'height'=>"", 'width'=>"")));?>
                  </div>
                </div>
              </div> -->
            </div>

          </div>

        </div>

      </div>
    </section><!-- /About Section -->



<section id="service-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        
        <div class="service-cta mt-5 text-center" data-aos="zoom-in">
          <h3>स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</h3>
          <p>परिचय ऑनलाइन पंजीकरण एक डिजिटल प्लेटफ़ॉर्म है जिसे समुदाय के सदस्यों के लिए पंजीकरण प्रक्रिया को सरल और सुविधाजनक बनाने के उद्देश्य से तैयार किया गया है। यह प्लेटफ़ॉर्म उन व्यक्तियों को सुरक्षित तरीके से अपनी व्यक्तिगत, पारिवारिक और पेशेवर जानकारी ऑनलाइन जमा करने की सुविधा देता है, जिससे पूरी प्रक्रिया अधिक प्रभावी, सुलभ और काग़ज़ रहित हो जाती है।
            स्कॉलरशिप आवेदन फॉर्म — परिचय ऑनलाइन पंजीकरण यह सुनिश्चित करता है कि समुदाय के सदस्य अपने घर बैठे, कंप्यूटर या स्मार्टफोन के माध्यम से आसानी से पंजीकरण कर सकें।</p>
          <?php echo htmlspecialchars_decode($this->Html->link('आवेदन करें <i class="bi bi-arrow-right"></i>','/scholarships/register/',['title'=>'स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण','class'=>'btn-service'])); ?>
        </div>

      </div>

    </section>