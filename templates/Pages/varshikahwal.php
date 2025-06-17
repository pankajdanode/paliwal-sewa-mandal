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
            <li class="current">वार्षिक अहवाल</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">वार्षिक अहवाल</h1>
              <p class="mb-0">हमें यह साझा करते हुए हर्ष हो रहा है कि वर्ष 2024-25 हमारे संगठन के लिए उपलब्धियों और सतत सेवा कार्यों से भरपूर रहा। इस वार्षिक अहवाल के माध्यम से हम आप सभी सदस्यों, दाताओं, और समाजसेवियों को वर्ष भर के कार्यों, आयोजनों, आय-व्यय विवरण, और आगामी योजनाओं की जानकारी प्रस्तुत कर रहे हैं।

</p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->



<!-- Parichay START -->
<?php echo $this->element('parichay');?>
<!-- Parichay END -->


