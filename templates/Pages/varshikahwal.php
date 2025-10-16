<?php
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
<div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home', '/', ['title' => 'Home', 'class' => ''])); ?>
                </li>
                <li class="current">वार्षिक अहवाल - १९७७ से २०२५ तक</li>
            </ol>
        </div>
    </nav>


</div><!-- End Page Title -->

<!-- How We Work Section -->
<section id="how-we-work" class="how-we-work section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>वार्षिक अहवाल - १९७७ से २०२५ तक</h2>
        <!--<p>वार्षिक अहवाल - १९७७  से २०२५ तक</p> -->
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- <div class="steps-5">
          <div class="process-container"> 
            <div class="process-item" data-aos="fade-up" data-aos-delay="200">
              <div class="content">
                <span class="step-number"><?php echo htmlspecialchars_decode($this->Html->link('2024-2025', '/varshikahwals/2024-2025.PDF', ['target' => '_blank', 'title' => 'वार्षिक अहवाल : 2024-2025', 'class' => ''])); ?></span>
                <div class="card-body">                  
                  <div class="step-content">
                    <h3><?php echo htmlspecialchars_decode($this->Html->link('वार्षिक अहवाल : 2024-2025', '/varshikahwals/2024-2025.PDF', ['target' => '_blank', 'title' => 'वार्षिक अहवाल : 2024-2025', 'class' => ''])); ?></h3>
                    <p>वर्ष 2024-2025 संस्था के लिए सेवा, विकास और नवाचार का वर्ष रहा। इस अवधि में समाजसेवा, शिक्षा, स्वास्थ्य एवं सांस्कृतिक गतिविधियों के अंतर्गत कई महत्त्वपूर्ण पहल और आयोजन सफलतापूर्वक संपन्न हुए। सदस्यों की सक्रिय भागीदारी और समाज के सहयोग से अनेक जनकल्याणकारी योजनाओं को मूर्त रूप दिया गया। यह अहवाल संस्था की वार्षिक प्रगति, उपलब्धियों और आगामी योजनाओं की एक झलक प्रस्तुत करता है।</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <div class="steps-5">
            <div class="process-container">

                <?php if (!empty($reports)): ?>
                    <?php foreach ($reports as $index => $report): ?>
                        <div class="process-item" data-aos="fade-up" data-aos-delay="<?= 200 + ($index * 100) ?>">
                            <div class="content">
                                <span class="step-number">
                                    <?= htmlspecialchars_decode($this->Html->link(
                                        h($report->fin_year),
                                        $report->file_url,
                                        ['target' => '_blank', 'title' => 'वार्षिक अहवाल : ' . h($report->fin_year)]
                                    )) ?>
                                </span>
                                <div class="card-body">
                                    <div class="step-content">
                                        <h3>
                                            <?= htmlspecialchars_decode($this->Html->link(
                                                'वार्षिक अहवाल : ' . h($report->fin_year),
                                                $report->file_url,
                                                ['target' => '_blank', 'title' => 'वार्षिक अहवाल : ' . h($report->fin_year)]
                                            )) ?>
                                        </h3>
                                        <p><?= h($report->description) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Process Item -->
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>कोई वार्षिक अहवाल उपलब्ध नहीं है।</p>
                <?php endif; ?>

            </div>
        </div>


    </div>

</section><!-- /How We Work Section -->


<!-- Parichay START -->
<?php echo $this->element('parichay'); ?>
<!-- Parichay END -->