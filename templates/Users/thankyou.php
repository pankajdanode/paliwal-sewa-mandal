<?php 
 use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
    <div class="page-title">

    <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
            <li class="current">धन्यवाद।</li>
          </ol>
        </div>
      </nav>

      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
              <h1 class="heading-title">धन्यवाद।</h1>
              <p class="mb-0">
                आपका परिचय पत्र सफलतापूर्वक प्राप्त हो गया है। आपका सदस्य पहचान क्रमांक <strong><?php echo $userData['unique_id'];?> </strong> है। कृपया इसे संभालकर रखें। हमारी टीम आपके द्वारा भेजी गई जानकारी की समीक्षा करेगी और शीघ्र ही आपसे संपर्क करेगी।.<br>
                यदि आपके कोई प्रश्न हों, तो कृपया हमसे संपर्क करने में संकोच न करें ।
              </p>
              <p class="mb-0">परिचय पत्र की जानकारी में सुधार के लिए <strong>एडमिन से संपर्क करें</strong>।<br>
              संपर्क नंबर: <strong><?php echo Configure::read('ADMIN_CONTACT');?></strong>
              <br>
              संपर्क ई-मेल : <strong><?php echo Configure::read('SERVER_ADMIN');?></strong>
              </p>
              <p> आप अपना परिचय पत्र नीचे दिए गए लिंक से डाउनलोड कर सकते हैं। <br><br>

                <?php echo htmlspecialchars_decode($this->Html->link('डाउनलोड परिचय पत्र','/users/downloadparichaypatra/',['title'=>'डाउनलोड परिचय पत्र','class'=>'btn btn-lg btn-success'])); ?>

              </p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

  


