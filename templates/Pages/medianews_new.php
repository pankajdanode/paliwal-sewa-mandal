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
            <h4 class="mt-3 mb-3">मान्यवर महोदय/ महोदया, आप सभी को सूचित किया जाता है की, ९ अगस्त २०२५ समय सुबह ९.३०
                स्थान पालीवाल सेवा मंडल, नागपुर की ओर से श्रावणी पूर्णिमा के दिन पालीवाल एकता दिवस के रूप में मनाया गया
                | खेलकूद प्रतियोगिता, १० अगस्त २०२५ ली गयी | </h4>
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

            <!-- <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

            

            <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
              <div class="portfolio-card">
                <div class="portfolio-image">                  
                  <?php
                  echo htmlspecialchars_decode($this->Html->image('/img/gallery/khelkud-1.jpeg', array('class' => 'img-fluid', 'loading' => "lazy", 'alt' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'height' => "", 'width' => ""))); ?>
                  <div class="portfolio-overlay">
                    <div class="portfolio-actions">
                     <?php
                     echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-eye"></i>', '/img/gallery/khelkud-1.jpeg', ['title' => 'खेलकूद प्रतियोगिता, १० अगस्त २०२५', 'class' => 'glightbox preview-link', 'data-gallery' => "portfolio-gallery-web"]));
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

            

          </div> -->

            <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $news): ?>
                        <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-web">
                            <div class="portfolio-card">
                                <div class="portfolio-image">
                                    <?php
                                    $img = !empty($news->image_url) ? $news->image_url : '/img/default-news.jpg';
                                    echo htmlspecialchars_decode($this->Html->image($img, [
                                        'class' => 'img-fluid',
                                        'loading' => "lazy",
                                        'alt' => $news->title,
                                        'title' => $news->title
                                    ]));
                                    ?>
                                    <div class="portfolio-overlay">
                                        <div class="portfolio-actions">
                                            <?= htmlspecialchars_decode(
                                                $this->Html->link(
                                                    '<i class="bi bi-eye"></i>',
                                                    $img,
                                                    [
                                                        'title' => $news->title,
                                                        'class' => 'glightbox preview-link',
                                                        'data-gallery' => "portfolio-gallery-web"
                                                    ]
                                                )
                                            ); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="portfolio-content">
                                    <span class="category">समाचार</span>
                                    <h3><?= h($news->title) ?></h3>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>अभी कोई समाचार उपलब्ध नहीं है।</p>
                <?php endif; ?>

            </div><!-- End Portfolio Container -->


        </div>

    </div>

</section><!-- /Portfolio Section -->



<!-- Parichay START -->
<?php echo $this->element('parichay'); ?>
<!-- Parichay END -->