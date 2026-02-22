<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$familyHeadData = $session->read('FamilyHead'); //print_r($familyHeadData); //exit;
$familyMembersData = $session->read('FamilyMembers'); //print_r($familyMembersData); //exit;

$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); 
//print_r($marital_statuses); exit; 
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;

?>

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</li>
            
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <!-- <div class="container section-title" data-aos="fade-up">
        <h2>स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</h2>
      </div> -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  आवेदक की व्यक्तिगत जानकारी , संपर्क विवरण, परिवारिक विवरण, बैंक विवरण 
                  </button>
                </h4>
                <?php if(isset($familyHeadData) && !empty($familyHeadData)){
                $dob = date("d-m-Y", strtotime($familyHeadData['dob']));
                ?>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <div class="card border-0 shadow-sm small">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">नाम:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['full_name'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाइल:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['mobile'] ?? '') ?></span>
                          </div>

                          <!-- Row 2 -->
                          <div class="col-md-3">
                            <span class="text-muted">ईमेल:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['email'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">लिंग:</span>
                            <span class="badge bg-info text-dark"><?= h($familyHeadData['gender'] ?? '') ?></span>
                          </div>

                          <!-- Row 3 -->
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="fw-semibold"><?php echo $dob; ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['age'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?= h($familyHeadData['blood_group'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['gotra'] ?? '') ?></span>
                          </div>

                          <!-- Row 4 -->
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['upjati'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मूल गांव:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['marwad_gaon'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">राज्य:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['state'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">जिला:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['district'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">तहसील/तालुका/प्रखंड:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['sub_district'] ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">पिन कोड:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['pincode'] ?? '') ?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['education'] ?? '') ?></span>
                          </div>

                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">व्यवसाय:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['employment'] ?? '') ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">पता:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['address'] ?? '') ?></span>
                          </div>
                          <div class="col-md-12">
                            <span class="text-muted">व्यक्तित्व के बारे में:</span>
                            <span class="fw-semibold"><?= h($familyHeadData['aboutme'] ?? '') ?></span>
                          </div>

                        </div>

                      </div>
                    </div>

                  </div>
                  
                </div>
                <?php }else{?>
                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body small">
                    <h6>स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण (महत्वपूर्ण निर्देश) | कृपया फॉर्म भरने से पहले नीचे दिए गए निर्देश ध्यानपूर्वक पढ़ें:</h6>
                    
                    <ol class="list-group list-group-flush list-group-numbered">
                      <li class="list-group-item"> आवेदन फॉर्म भरने से पहले सभी निर्देश ध्यानपूर्वक पढ़ें । सभी जानकारी सही एवं प्रमाणित दस्तावेज़ों के अनुसार भरें । </li>                       
                      <li class="list-group-item">जिन फ़ील्ड पर * (स्टार) चिन्ह है, उन्हें भरना अनिवार्य है । गलत या अपूर्ण जानकारी देने पर आवेदन निरस्त किया जा सकता है । </li>                      
                      <li class="list-group-item">मोबाइल नंबर एवं ई-मेल आईडी सक्रिय (Active) होना चाहिए । आवेदन जमा करने के बाद विवरण में बदलाव संभव नहीं होगा । </li>
                      <li class="list-group-item">आवश्यक दस्तावेज़ (आधार कार्ड, मार्कशीट, आय प्रमाणपत्र आदि) स्पष्ट एवं सही फ़ॉर्मेट (PDF/JPG/PNG) में अपलोड करें । </li>
                      <li class="list-group-item">गलत जानकारी देने पर आवेदन निरस्त किया जा सकता है । <b>सभी जानकारी तैयार होने के बाद ही फॉर्म भरना प्रारंभ करें। </b></li>
                      
                      
                    </ol>
                    
                  </div>
                </div>

                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php echo $this->Html->link(
                    '<i class="bi bi-person"></i> आवेदक की व्यक्तिगत जानकारी जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditPersonalInfo']),
                        'data-title' => 'आवेदक की व्यक्तिगत जानकारी (Personal Details)',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?> &nbsp; &nbsp;&nbsp;

                <?php echo $this->Html->link(
                    '<i class="bi bi-person-fill-add"></i> संपर्क, परिवारिक, बैंक विवरण जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-warning ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditOtherInfo']),
                        'data-title' => 'संपर्क, परिवारिक, बैंक विवरण जोड़ें',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?>


              </div>

          </div>

        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                  शैक्षणिक विवरण (Educational Details) 
                  </button>
                </h4>
                <?php if(isset($familyMembersData) && !empty($familyMembersData)){
                
                ?>
                <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php 
                  if(isset($familyMembersData) && !empty($familyMembersData)){
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($familyMembersData as $key=>$fm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditFamilyMember', $key]),
                          'data-title' => 'Edit Family Member - '.$fm['full_name'],
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteFamilyMember', $key]), 'data-title'=>"Delete Family Member", 'data-text'=>"This record will be permanently deleted"]));

                      $dob = date("d-m-Y", strtotime($fm['dob']));

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">परिवार प्रमुख से संबंध:</span>
                            <span class="fw-semibold"><?php echo $fm['reletion_with_family_head'] ?? '';?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['full_name'] ?? '';?></span>
                          </div>                                                   
                          <!-- Row 3 -->
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="fw-semibold"><?php echo $dob ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?php echo $fm['age'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?php echo $fm['blood_group'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा:</span>
                            <span class="fw-semibold"><?php echo $fm['education'] ?? '';?></span>
                          </div>
                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">व्यवसाय:</span>
                            <span class="fw-semibold"><?php echo $fm['employment'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">वर्तमान पता:</span>
                            <span class="fw-semibold"><?php echo $fm['present_address'] ?? '';?></span>
                          </div>

                          

                          <div class="col-md-3">
                            <span class="text-muted">वैवाहिक स्थिति:</span>
                            <span class="fw-semibold"><?php echo trim($fm['marital_status']) ?? '';?></span>
                          </div>

                          <?php if (($fm['marital_status'] ?? '') === 'विवाहित'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_name'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण डाक पता:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_address'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_gotra'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_upjati'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">नगर / शहर :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_city'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">राज्य :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_state'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाईल :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_mobile'] ?? '';?></span>
                          </div>
                          
                          <?php elseif (($fm['marital_status'] ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">स्वर्गवासी पती/पत्नी का नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['late_husband_wife'] ?? '';?></span>
                          </div>
                          <?php endif; ?>

                          
                          
                          <div class="col-md-3">
                            <span class="fw-semibold"><?php echo $edit.'&nbsp;'.$delete;?></span>
                          </div>

                          <div class="col-md-12">
                            <span class="text-muted">व्यक्तित्व के बारे में:</span>
                            <span class="fw-semibold"><?php echo nl2br($fm['aboutme']) ?? '';?></span>
                          </div>

                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
                          }
                        }
                    ?>

                  </div>
                  
                </div>
                <?php }else{?>
                  <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body small">
                    <h6>शैक्षणिक विवरण (Educational Details)  - महत्वपूर्ण निर्देश | कृपया फॉर्म भरने से पहले नीचे दिए गए निर्देश ध्यानपूर्वक पढ़ें:</h6>                    
                    <ol class="list-group list-group-flush list-group-numbered">
                      <li class="list-group-item">शैक्षणिक जानकारी प्रमाणित दस्तावेज़ों (मार्कशीट / प्रमाणपत्र) के अनुसार ही भरें । सभी आवश्यक कक्षाओं/परीक्षाओं (जैसे 10वीं, 12वीं, स्नातक आदि) का विवरण अनिवार्य रूप से दर्ज करें । </li>                       
                      <li class="list-group-item">अंक प्रतिशत (%) या CGPA सही प्रारूप में भरें ।  यदि परिणाम प्रतीक्षित (Result Awaited) है, तो संबंधित विकल्प चुनें।</li>
                      <li class="list-group-item">विद्यालय / महाविद्यालय का नाम पूर्ण रूप से लिखें, संक्षिप्त नाम से बचें । बोर्ड / विश्वविद्यालय का नाम सही-सही दर्ज करें । </li>
                      <li class="list-group-item">सभी जानकारी तैयार होने के बाद ही फॉर्म भरना प्रारंभ करें । सभी जानकारी जांचकर सेव (Save) बटन दबाएँ | कृपया गलत या अधूरी जानकारी न भरें।</li>
                    </ol>
                    
                  </div>
                </div>

                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php echo $this->Html->link(
                    '<i class="bi bi-person"></i> शैक्षणिक विवरण (Educational Details) जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditEducations']),
                        'data-title' => 'शैक्षणिक विवरण (Educational Details)',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?> 
                
              </div>

          </div>

          

        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseOne">
                  सिफारिशकर्ता विवरण (Recommended By Details) 
                  </button>
                </h4>
                <?php if(isset($familyMembersData) && !empty($familyMembersData)){
                
                ?>
                <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php 
                  if(isset($familyMembersData) && !empty($familyMembersData)){
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($familyMembersData as $key=>$fm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditFamilyMember', $key]),
                          'data-title' => 'Edit Family Member - '.$fm['full_name'],
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteFamilyMember', $key]), 'data-title'=>"Delete Family Member", 'data-text'=>"This record will be permanently deleted"]));

                      $dob = date("d-m-Y", strtotime($fm['dob']));

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">परिवार प्रमुख से संबंध:</span>
                            <span class="fw-semibold"><?php echo $fm['reletion_with_family_head'] ?? '';?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['full_name'] ?? '';?></span>
                          </div>                                                   
                          <!-- Row 3 -->
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="fw-semibold"><?php echo $dob ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?php echo $fm['age'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?php echo $fm['blood_group'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा:</span>
                            <span class="fw-semibold"><?php echo $fm['education'] ?? '';?></span>
                          </div>
                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">व्यवसाय:</span>
                            <span class="fw-semibold"><?php echo $fm['employment'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">वर्तमान पता:</span>
                            <span class="fw-semibold"><?php echo $fm['present_address'] ?? '';?></span>
                          </div>

                          

                          <div class="col-md-3">
                            <span class="text-muted">वैवाहिक स्थिति:</span>
                            <span class="fw-semibold"><?php echo trim($fm['marital_status']) ?? '';?></span>
                          </div>

                          <?php if (($fm['marital_status'] ?? '') === 'विवाहित'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_name'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण डाक पता:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_address'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_gotra'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_upjati'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">नगर / शहर :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_city'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">राज्य :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_state'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाईल :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_mobile'] ?? '';?></span>
                          </div>
                          
                          <?php elseif (($fm['marital_status'] ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">स्वर्गवासी पती/पत्नी का नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['late_husband_wife'] ?? '';?></span>
                          </div>
                          <?php endif; ?>

                          
                          
                          <div class="col-md-3">
                            <span class="fw-semibold"><?php echo $edit.'&nbsp;'.$delete;?></span>
                          </div>

                          <div class="col-md-12">
                            <span class="text-muted">व्यक्तित्व के बारे में:</span>
                            <span class="fw-semibold"><?php echo nl2br($fm['aboutme']) ?? '';?></span>
                          </div>

                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
                          }
                        }
                    ?>

                  </div>
                  
                </div>
                <?php }else{?>
                  <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body small">
                    <h6>सिफारिशकर्ता विवरण (Recommended By Details)  - महत्वपूर्ण निर्देश | कृपया फॉर्म भरने से पहले नीचे दिए गए निर्देश ध्यानपूर्वक पढ़ें:</h6>                    
                    <ol class="list-group list-group-flush list-group-numbered">
                      <li class="list-group-item">सिफारिशकर्ता वही व्यक्ति हों जो आवेदक को व्यक्तिगत या शैक्षणिक रूप से अच्छी तरह जानते हों । सिफारिशकर्ता का नाम, पदनाम एवं संस्था का नाम सही और पूर्ण रूप से दर्ज करें।</li>                       
                      <li class="list-group-item">मोबाइल नंबर एवं ई-मेल आईडी सक्रिय और सही होना चाहिए । सिफारिशकर्ता से पूर्व अनुमति (Consent) अवश्य प्राप्त करें।</li>
                      <li class="list-group-item">गलत या फर्जी जानकारी देने पर आवेदन निरस्त किया जा सकता है । यदि सिफारिश पत्र (Recommendation Letter) आवश्यक हो, तो निर्धारित प्रारूप में अपलोड करें । </li>
                      <li class="list-group-item">एक से अधिक सिफारिशकर्ता की आवश्यकता होने पर सभी का विवरण अलग-अलग भरें । आवेदन सबमिट करने से पहले सभी विवरण पुनः जांच लें।</li>
                    </ol>
                    
                  </div>
                </div>

                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php echo $this->Html->link(
                    '<i class="bi bi-person"></i> सिफारिशकर्ता विवरण (Recommended By Details) जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditEducations']),
                        'data-title' => 'सिफारिशकर्ता विवरण (Recommended By Details)',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?> 
                
              </div>

          </div>

          

        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseOne">
                  दस्तावेज़ों की सूची (List of Required Documents) 
                  </button>
                </h4>
                <?php if(isset($familyMembersData) && !empty($familyMembersData)){
                
                ?>
                <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php 
                  if(isset($familyMembersData) && !empty($familyMembersData)){
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($familyMembersData as $key=>$fm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditFamilyMember', $key]),
                          'data-title' => 'Edit Family Member - '.$fm['full_name'],
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteFamilyMember', $key]), 'data-title'=>"Delete Family Member", 'data-text'=>"This record will be permanently deleted"]));

                      $dob = date("d-m-Y", strtotime($fm['dob']));

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">परिवार प्रमुख से संबंध:</span>
                            <span class="fw-semibold"><?php echo $fm['reletion_with_family_head'] ?? '';?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['full_name'] ?? '';?></span>
                          </div>                                                   
                          <!-- Row 3 -->
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="fw-semibold"><?php echo $dob ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?php echo $fm['age'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?php echo $fm['blood_group'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा:</span>
                            <span class="fw-semibold"><?php echo $fm['education'] ?? '';?></span>
                          </div>
                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">व्यवसाय:</span>
                            <span class="fw-semibold"><?php echo $fm['employment'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">वर्तमान पता:</span>
                            <span class="fw-semibold"><?php echo $fm['present_address'] ?? '';?></span>
                          </div>

                          

                          <div class="col-md-3">
                            <span class="text-muted">वैवाहिक स्थिति:</span>
                            <span class="fw-semibold"><?php echo trim($fm['marital_status']) ?? '';?></span>
                          </div>

                          <?php if (($fm['marital_status'] ?? '') === 'विवाहित'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_name'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">ससुराल/मायका पूर्ण डाक पता:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_full_address'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_gotra'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?php echo $fm['marital_upjati'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">नगर / शहर :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_city'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">राज्य :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_state'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाईल :</span>
                            <span class="fw-semibold"><?php echo $fm['marital_mobile'] ?? '';?></span>
                          </div>
                          
                          <?php elseif (($fm['marital_status'] ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                          <div class="col-md-3">
                            <span class="text-muted">स्वर्गवासी पती/पत्नी का नाम:</span>
                            <span class="fw-semibold"><?php echo $fm['late_husband_wife'] ?? '';?></span>
                          </div>
                          <?php endif; ?>

                          
                          
                          <div class="col-md-3">
                            <span class="fw-semibold"><?php echo $edit.'&nbsp;'.$delete;?></span>
                          </div>

                          <div class="col-md-12">
                            <span class="text-muted">व्यक्तित्व के बारे में:</span>
                            <span class="fw-semibold"><?php echo nl2br($fm['aboutme']) ?? '';?></span>
                          </div>

                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
                          }
                        }
                    ?>

                  </div>
                  
                </div>
                <?php }else{?>
                  <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body small">
                    <h6>दस्तावेज़ों की सूची (List of Required Documents)  - महत्वपूर्ण निर्देश | कृपया फॉर्म भरने से पहले नीचे दिए गए निर्देश ध्यानपूर्वक पढ़ें:</h6>                    
                    <ol class="list-group list-group-flush list-group-numbered">
                      <li class="list-group-item">सभी दस्तावेज़ स्पष्ट, पढ़ने योग्य एवं वैध होने चाहिए ।  दस्तावेज़ निर्धारित प्रारूप (PDF / JPG / PNG) और निर्धारित आकार सीमा में ही अपलोड करें । </li>                       
                      <li class="list-group-item">प्रत्येक दस्तावेज़ स्वयं के नाम से संबंधित होना चाहिए ।  गलत, अपूर्ण या अस्पष्ट दस्तावेज़ होने पर आवेदन निरस्त किया जा सकता है । </li>
                      <li class="list-group-item">सभी दस्तावेज़ों की जानकारी आवेदन फॉर्म में भरी गई जानकारी से मेल खानी चाहिए ।  अंतिम सबमिट करने से पहले सभी अपलोड किए गए दस्तावेज़ों की जांच अवश्य करें । </li>
                      <li class="list-group-item"><b>दस्तावेज़ों की सूची</b> - ☑ मार्कशीट्स - (10वीं (दसवीं), 12वीं (बारहवीं), ☑ डिप्लोमा, ☑ स्नातक (डिग्री), ☑ स्नातकोत्तर (पीजी), आई.टी.आई., ☑ पॉलीटेक्निक), ☑ आय प्रमाण पत्र, ☑ पासपोर्ट साइज फोटो, ☑ आय प्रमाण पत्र, ☑ जाति प्रमाण पत्र (यदि लागू हो), ☑ बैंक पासबुक की कॉपी, ☑ निवास प्रमाण पत्र, ☑ स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट, ☑ आपका हस्ताक्षर, ☑ पिता / माता का हस्ताक्षर, ☑ स्कूल / कॉलेज प्राचार्य का  हस्ताक्षर, ☑ सिफारिशकर्ता सम्मति पत्र, ☑ सिफारिशकर्ता का हस्ताक्षर, ☑ कोई अन्य प्रासंगिक दस्तावेज़</li>
                    </ol>
                    
                  </div>
                </div>

                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php echo $this->Html->link(
                    '<i class="bi bi-person"></i> दस्तावेज़ों की सूची (List of Required Documents) जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditDocuments']),
                        'data-title' => 'दस्तावेज़ों की सूची (List of Required Documents)',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?> 
                
              </div>

          </div>

          

        </div>

        <div class="row">
          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">

                <?php 
                echo htmlspecialchars_decode($this->Html->link('रद्द करें','javascript:void(0);',['title'=>'रद्द करें','class'=>'btn btn-lg btn-danger btn-float', 'onclick'=>"confirmClearAll();"])); 

                echo '&nbsp; &nbsp';

                if(isset($familyHeadData) && !empty($familyHeadData) && isset($familyMembersData) && !empty($familyMembersData)){
                  echo htmlspecialchars_decode($this->Html->link('सबमिट करें','javascript:void(0);',['title'=>'सबमिट करें','class'=>'btn btn-lg btn-success btn-float', 'onclick'=>"confirmSubmit();"])); 
                }
                ?>
              </div>

          </div>

        </div>

      </div>
</section><!-- /Contact Section -->

<?php 
echo $this->Html->script('/js/validations/scholarship_add_edit_personal_info.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_other_info.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_educations.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_recommended.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_documents.js'); 
?>

<script type="text/javascript">
const familyHeadData = <?php echo json_encode($familyHeadData);?>;
const familyMembersData = <?php echo json_encode($familyMembersData);?>;


function confirmSubmit() {  
  const count = Object.keys(familyMembersData || {}).length;
  alert(count); return false;
  //alert(count);
  if (count === 0) {
    Swal.fire({
      icon: 'error',
      title: 'कोई परिवार सदस्य नहीं जोड़ा गया',
      text: 'कृपया फॉर्म सबमिट करने से पहले कम से कम एक परिवार सदस्य जोड़ें।',
    });
    return; // Stop form submission
  }

  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप वाकई यह सभी स्कॉलरशिप आवेदन फॉर्म सबमिट करना चाहते हैं?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, सबमिट करें!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-success me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {              
      window.location.href = `/scholarships/submit/`;
    }
  });

}

function confirmClearAll() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप यह पूरा स्कॉलरशिप आवेदन फॉर्म साफ़ करना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, साफ़ करें',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {      
      window.location.href = `/scholarships/clear/`;
    }
  });
}


</script>






