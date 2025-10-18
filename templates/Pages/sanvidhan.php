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

        <div class="steps-5">
          <div class="process-container">

            <div class="process-item" data-aos="fade-up" data-aos-delay="200">
              <div class="content">
                <span class="step-number"><?php //echo htmlspecialchars_decode($this->Html->link('पालीवाल सेवा मंडल नागपुर विधान','/varshikahwals/paliwal-seva-mandal-nagpur-vidhan-draft-27072025.pdf',['target'=>'_blank','title'=>'पालीवाल सेवा मंडल नागपुर विधान','class'=>''])); ?></span>
                <div class="card-body">                  
                  <div class="step-content">
                    <h3><?php echo htmlspecialchars_decode($this->Html->link('पालीवाल सेवा मंडल नागपुर विधान draft २७/०७/२०२५','/varshikahwals/paliwal-seva-mandal-nagpur-vidhan-draft-27072025.pdf',['target'=>'_blank','title'=>'पालीवाल सेवा मंडल नागपुर विधान','class'=>''])); ?></h3>
                    <p>पालीवाल सेवा मंडल नागपुर विधान draft २७/०७/२०२५</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="300">
              <div class="content">
                <span class="step-number"><?php //echo htmlspecialchars_decode($this->Html->link('आम सभा द्वारा पारी सभी संशोधन(१९६३से२०१७तक)_संशोधित संविधान','/varshikahwals/aam-sabha-dwara-pari-sabhi-sanshodhan-1963-to-2017.pdf',['target'=>'_blank','title'=>'आम सभा द्वारा पारी सभी संशोधन(१९६३से२०१७तक)_संशोधित संविधान','class'=>''])); ?></span>
                <div class="card-body">                  
                  <div class="step-content">
                    <h3><?php echo htmlspecialchars_decode($this->Html->link('आम सभा द्वारा पारी सभी संशोधन(१९६३से२०१७तक) संशोधित संविधान','/varshikahwals/aam-sabha-dwara-pari-sabhi-sanshodhan-1963-to-2017.pdf',['target'=>'_blank','title'=>'आम सभा द्वारा पारी सभी संशोधन(१९६३से२०१७तक) संशोधित संविधान','class'=>''])); ?></h3>
                    <p>आम सभा द्वारा पारी सभी संशोधन(१९६३से२०१७तक) संशोधित संविधान</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="400">
              <div class="content">
                <span class="step-number"><?php //echo htmlspecialchars_decode($this->Html->link('आम सभा के लिए स्पष्टीकरण २७/०७/२०२५','/varshikahwals/aam-sabha-ke-liye-spashtikaran-27072025.pdf',['target'=>'_blank','title'=>'आम सभा के लिए स्पष्टीकरण २७/०७/२०२५','class'=>''])); ?></span>
                <div class="card-body">                  
                  <div class="step-content">
                    <h3><?php echo htmlspecialchars_decode($this->Html->link('आम सभा के लिए स्पष्टीकरण २७/०७/२०२५','/varshikahwals/aam-sabha-ke-liye-spashtikaran-27072025.pdf',['target'=>'_blank','title'=>'आम सभा के लिए स्पष्टीकरण २७/०७/२०२५','class'=>''])); ?></h3>
                    <p>आम सभा के लिए स्पष्टीकरण २७/०७/२०२५</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="500">
              <div class="content">
                <span class="step-number"><?php //echo htmlspecialchars_decode($this->Html->link('Certified copy of Sanvidhan PSM 1963','/varshikahwals/certified-copy-of-sanvidhan_psm_1963.pdf',['target'=>'_blank','title'=>'Certified copy of Sanvidhan PSM 1963','class'=>''])); ?></span>
                <div class="card-body">                  
                  <div class="step-content">
                    <h3><?php echo htmlspecialchars_decode($this->Html->link('Certified copy of Sanvidhan PSM 1963','/varshikahwals/certified-copy-of-sanvidhan_psm_1963.pdf',['target'=>'_blank','title'=>'Certified copy of Sanvidhan PSM 1963','class'=>''])); ?></h3>
                    <p></p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            



          </div>
        </div>

      </div>

    </section><!-- /How We Work Section -->
    

<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->


