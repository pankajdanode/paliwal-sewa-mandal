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
                <li class="current">संविधान</li>
            </ol>
        </div>
    </nav>


</div><!-- End Page Title -->

<!-- How We Work Section -->
<section id="how-we-work" class="how-we-work section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>संविधान</h2>
        <!--<p>वार्षिक अहवाल - १९७७  से २०२५ तक</p> -->
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- <div class="steps-5">
            <div class="process-container">
                <div class="process-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="content">
                        <span
                            class="step-number"><?php //echo htmlspecialchars_decode($this->Html->link('पालीवाल सेवा मंडल नागपुर विधान','/varshikahwals/paliwal-seva-mandal-nagpur-vidhan-draft-27072025.pdf',['target'=>'_blank','title'=>'पालीवाल सेवा मंडल नागपुर विधान','class'=>''])); ?></span>
                        <div class="card-body">
                            <div class="step-content">
                                <h3><?php echo htmlspecialchars_decode($this->Html->link('पालीवाल सेवा मंडल नागपुर विधान draft २७/०७/२०२५', '/varshikahwals/paliwal-seva-mandal-nagpur-vidhan-draft-27072025.pdf', ['target' => '_blank', 'title' => 'पालीवाल सेवा मंडल नागपुर विधान', 'class' => ''])); ?>
                                </h3>
                                <p>पालीवाल सेवा मंडल नागपुर विधान draft २७/०७/२०२५</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="steps-5">
            <div class="process-container">
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $item): ?>
                        <div class="process-item" data-aos="fade-up" data-aos-delay="200">
                            <div class="content">
                                <div class="card-body">
                                    <div class="step-content">
                                        <h3>
                                            <?= $this->Html->link(
                                                h($item->title ?? 'Download File'),
                                                $item->file_url,
                                                ['target' => '_blank', 'title' => $item->title]
                                            ); ?>
                                        </h3>
                                        <p><?= h($item->description ?? $item->title) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>कोई संविधान उपलब्ध नहीं है।</p>
                <?php endif; ?>
            </div>
        </div>


    </div>

</section><!-- /How We Work Section -->


<!-- Parichay START -->
<?php echo $this->element('parichay'); ?>
<!-- Parichay END -->