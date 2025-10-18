<?php
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
<div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ', '/', ['title' => 'मुख्य पृष्ठ', 'class' => ''])); ?>
                </li>
                <li class="current">प्रधान कार्यालय</li>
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

    <!-- <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5">
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="team-card">
                    <div class="team-image">
                        <?php
                        echo htmlspecialchars_decode($this->Html->image('/img/members/motilal-khubchandji-paliwal.jpeg', array('class' => 'img-fluid', 'alt' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'title' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'height' => "", 'width' => "")));
                        //echo htmlspecialchars_decode($this->Html->image('/invent/assets/img/person/person-m-1.webp', array('class'=>'img-fluid', 'alt' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'title' => 'श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल', 'height'=>"", 'width'=>""))); ?>
                    </div>
                    <div class="team-content">
                        <h4>श्री मोतीलाल खुबचंदजी (हरजाल) पालीवाल </h4>
                        <span class="position">अध्यक्ष</span>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5">

            <?php if (!empty($list)): ?>
                <?php foreach ($list as $member): ?>
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                        <div class="team-card">
                            <div class="team-image">
                                <?php
                                $img = !empty($member->image_url) ? $member->image_url : '/img/default-member.jpg';
                                echo htmlspecialchars_decode($this->Html->image($img, [
                                    'class' => 'img-fluid',
                                    'alt' => $member->name,
                                    'title' => $member->name
                                ]));
                                ?>
                            </div>
                            <div class="team-content">
                                <h4><?= h($member->name) ?></h4>
                                <span class="position"><?= h($member->designation) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>अभी कोई पदाधिकारी उपलब्ध नहीं है।</p>
            <?php endif; ?>

        </div>
    </div>


    <!-- Section Title -->
    <div class="container mt-5" data-aos="fade-up">
        <h3 class="text-center">पालीवाल सेवा मंडल, नागपुर में नई कार्यकारिणी का गठन : </h3>
        <p>पालीवाल सेवा मंडल की 26 वि कार्यकारिणी के चुनाव पालीवाल सेवा मंडल के सीताबर्डी,नागपुर स्थित भवन में दिनांक 27
            अप्रैल 2025 चुनाव अधिकारी श्री विजय चुन्नीलाल (हरजाल) पालीवाल व सहायक चुनाव अधिकारी श्री सुनील मथुराप्रसाद
            पालीवाल की देखरेख में चुनाव प्रक्रिया पूर्ण हुई l अध्यक्ष पद के लिए श्री मोतीलाल खूबचंद हरजाल (पालीवाल) 367
            मतों से विजयी हुए, सचिव श्री अमर पालीवाल और अन्य कार्यकारिणी निर्विरोध चुने गए l </p>
        <p> अन्य कार्यकारिणी में श्री राजेंद्र ठोमा – उपाध्यक्ष, श्रीमती दुर्गा भोजराज पालीवाल – महिला उपाध्यक्षा, श्री
            पंडित जनार्दन पालीवाल - कोषाध्यक्ष, CA श्री राधेश्याम पालीवाल-सह्कोषाध्यक्ष श्री अमोल शिवनारायण पालीवाल –
            उपमंत्री व श्री रोहिन गोपाल पालीवाल- छात्रमंत्री नियुक्त हुए. श्रीमती डॉ. सुनीता गोपालजी पालीवाल, श्रीमती
            डॉ. प्रियंका प्रशांतजी पालीवाल, श्री राधेश्याम सुन्दरलालजी पालीवाल, श्री बालकिशन पालीवाल, श्री भगवतीप्रसाद
            पालीवाल, श्री रमेश पालीवाल, श्री सचिन शर्मा, श्री नितिन पालीवाल, श्री पं रमेश पालीवाल, श्री डॉ. भरत पालीवाल
            और श्री मिलिन्द्कुमार पालीवाल कार्यकारिणी सदस्य नियुक्त हुए. </p>
        <p> श्री वसंत मुरलीधरजी पालीवाल पूर्व अध्यक्ष और श्री श्रीकृष्णजी (हरजाल) पालीवाल पूर्व सचिव ने पुष्पगुच्छ और
            माला पहनाकर निर्वाचित अध्यक्ष और सचिव का स्वागत किया l</p>
        <p> प्रथम अध्यक्षीय भाषण में, श्री मोतीलाल खूबचंद हरजाल (पालीवाल) इन्होने पूर्व अध्यक्ष श्री नारायणजी महावीरजी
            सुहाम, श्री अशोकजी प्रेमशंकरजी (हरजाल) पालीवाल, श्री योगेश देवचंद (बुनिया) पालीवाल, श्री ललितमोहन पालीवाल,
            श्री अश्विनजी सुहाम पालीवाल, और श्री संजय बन्सीलालजी (कुलधर) इनका आभार मानते हुए सिर झुकाकर मुझपर भरोसा करने
            के लिए पालीवाल सेवा मंडल के भवन मे सभी उपस्थित सदस्यको का आभार व्यक्त करता हूं तथा समाज के हित के लिए सदा
            तत्पर और प्रतिबद्द रहूँगा.</p>
        <p> श्री अमर पालीवाल ने सभी सदस्य, सभीपूर्व अध्यक्ष और श्री गिरिषजी पालीवाल, श्री विजय पालीवाल, श्री सुनील
            पालीवाल, श्री प्रेमराज जी पालीवाल, श्री राधेश्याम पालीवाल श्री आशुतोष सुहाम, श्री आशीष पालीवाल , श्री रवि
            पालीवाल का आभार मानते हुए सभा समाप्ति की घोषणा की. </p>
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
                <!-- Sadasya members -->
                <?php foreach ($sadasyaList as $member): ?>
                    <div class="team-card">

                        <div class="team-image">
                            <?php
                            $img = !empty($member->image_url) ? $member->image_url : '/img/default-member.jpg';
                            echo htmlspecialchars_decode($this->Html->image($img, [
                                'class' => 'img-fluid',
                                'alt' => $member->name,
                                'title' => $member->name
                            ]));
                            ?>
                        </div>
                        <div class="team-content">
                            <h4><?= h($member->name) ?></h4>
                            <!-- <p><?= h($member->designation) ?></p> -->
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</section><!-- /Team Section -->



<!-- Parichay START -->
<?php echo $this->element('parichay'); ?>
<!-- Parichay END -->