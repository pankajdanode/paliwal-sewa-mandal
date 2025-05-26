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
            <li class="current">Thank You</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <?php echo $this->Flash->render() ?? ''; ?>
              <h1 class="heading-title">Thank You</h1>
              <p class="mb-0">Thank you for submitting your <b>Parichaya Patra</b>.
                We have received your details successfully. Our team will review your information and get back to you shortly.
                If you have any questions, please feel free to contact us.</p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

  


