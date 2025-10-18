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
            <li class="current">आजीवन सदस्य सूची</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
            <h1 class="heading-title">आजीवन सदस्य सूची</h1>
              <h3 class="mb-0">अभी कोई जानकारी उपलब्ध नहीं है।</h3>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

<!-- Team Section -->
<!--
<section id="team" class="team section light-background">

      

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        

      </div>

 


</section>-->
<!-- /Team Section -->



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->

