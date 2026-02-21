<?php
 //use Cake\Core\Configure;
?>


<section id="service-details" class="service-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        
        <div class="service-cta mt-5 text-center" data-aos="zoom-in">
          <h3>परिचय पत्र - ऑनलाइन पंजीकरण</h3>
          <p>परिचय ऑनलाइन पंजीकरण एक डिजिटल प्लेटफ़ॉर्म है जिसे समुदाय के सदस्यों के लिए पंजीकरण प्रक्रिया को सरल और सुविधाजनक बनाने के उद्देश्य से तैयार किया गया है। यह प्लेटफ़ॉर्म उन व्यक्तियों को सुरक्षित तरीके से अपनी व्यक्तिगत, पारिवारिक और पेशेवर जानकारी ऑनलाइन जमा करने की सुविधा देता है, जिससे पूरी प्रक्रिया अधिक प्रभावी, सुलभ और काग़ज़ रहित हो जाती है।
            चाहे बात विवाह संबंधी जानकारी की हो, समुदायिक रिकॉर्ड की, या किसी आयोजन में भाग लेने की — परिचय ऑनलाइन पंजीकरण यह सुनिश्चित करता है कि समुदाय के सदस्य अपने घर बैठे, कंप्यूटर या स्मार्टफोन के माध्यम से आसानी से पंजीकरण कर सकें।</p>
          <?php 
          echo htmlspecialchars_decode($this->Html->link('शुरुआत करें <i class="bi bi-arrow-right"></i>','/parichaypatra',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>'btn-service']));
          
          //echo htmlspecialchars_decode($this->Html->link('शुरुआत करें <i class="bi bi-arrow-right"></i>','/parichay-online-registration',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>'btn-service'])); ?>
        </div>

      </div>

    </section>
