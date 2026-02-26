<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$isSubmit = false;
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Personal']) && !empty($scholarshipData['Personal'])){
  $personalInfo = $scholarshipData['Personal']; //print_r($personalInfo); //exit;  
}

if(isset($scholarshipData['Other']) && !empty($scholarshipData['Other'])){
  $otherInfo = $scholarshipData['Other']; //print_r($otherInfo); //exit;
}

if(isset($scholarshipData['Educations']) && !empty($scholarshipData['Educations'])){
  $educations = $scholarshipData['Educations']; //print_r($educations); //exit;
}

if(isset($scholarshipData['Recommended']) && !empty($scholarshipData['Recommended'])){
  $recommended = $scholarshipData['Recommended']; //print_r($recommended); //exit;
}
if(isset($scholarshipData['Personal']) && !empty($scholarshipData['Personal']) && isset($scholarshipData['Other']) && !empty($scholarshipData['Other']) && isset($scholarshipData['Educations']) && !empty($scholarshipData['Educations']) && isset($scholarshipData['Recommended']) && !empty($scholarshipData['Recommended'])){
  $isSubmit = true;
}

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

      <?php echo $this->Form->create(null,['url' => ['controller' => 'Scholarships', 'action' => 'submit'
    ],'id'=>'scholarshipform','class'=>'needs-validation', 'name'=>'scholarshipform', 'enctype'=>"multipart/form-data", 'novalidate'=>'novalidate']);?>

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
                <?php if(isset($personalInfo) && !empty($personalInfo)){
                $dob = date("d-m-Y", strtotime($personalInfo['date_of_birth']));
                ?>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h5>आवेदक की व्यक्तिगत जानकारी (Personal Details)</h5>
                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">पूरा नाम : </span>
                            <span class="fw-semibold"><?= h($personalInfo['student_name'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">पिता / माता का नाम : </span>
                            <span class="fw-semibold"><?= h($personalInfo['parents_name'] ?? ''); ?></span>
                          </div>

                          <!-- Row 2 -->
                          <div class="col-md-3">
                            <span class="text-muted">लिंग:</span>
                            <span class="fw-semibold"><?= h($personalInfo['gender'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="badge bg-info text-dark"><?= h($dob ?? ''); ?></span>
                          </div>

                          
                          
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?= h($personalInfo['age'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?= h($personalInfo['blood_group'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?= h($personalInfo['gotra'] ?? ''); ?></span>
                          </div>

                          
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?= h($personalInfo['upjati'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मूल गांव:</span>
                            <span class="fw-semibold"><?= h($personalInfo['marwad_gaon'] ?? ''); ?></span>
                          </div>

                        </div>

                      </div>
                    </div>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">संपर्क विवरण (Contact Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">पूरा पता : </span>
                            <span class="fw-semibold"><?= h($otherInfo['student_address'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">ई-मेल : </span>
                            <span class="fw-semibold"><?= h($otherInfo['email'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाईल नंबर : </span>
                            <span class="fw-semibold"><?= h($otherInfo['mobile'] ?? ''); ?></span>
                          </div>
                         

                        </div>

                      </div>
                    </div>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">परिवारिक विवरण (Family Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-4">
                            <span class="text-muted">पिता / माता का पेशा : </span>
                            <span class="fw-semibold"><?= h($otherInfo['income_source'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-4">
                            <span class="text-muted">वार्षिक पारिवारिक आय : </span>
                            <span class="fw-semibold"><?= h($otherInfo['annual_income'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-4">
                            <span class="text-muted">परिवार के अन्य व्यक्तीयो कि आय : </span>
                            <span class="fw-semibold"><?= h($otherInfo['other_family_members_income'] ?? ''); ?></span>
                          </div>
                         

                        </div>

                      </div>
                    </div>


                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">बैंक विवरण (Bank Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-4">
                            <span class="text-muted">खाता धारक का नाम : </span>
                            <span class="fw-semibold"><?= h($otherInfo['bank_account_name'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-4">
                            <span class="text-muted">बैंक का नाम (Bank Name) : </span>
                            <span class="fw-semibold"><?= h($otherInfo['bank_name'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-4">
                            <span class="text-muted">खाता संख्या : </span>
                            <span class="fw-semibold"><?= h($otherInfo['bank_account_number'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-4">
                            <span class="text-muted">IFSC कोड (IFSC Code) : </span>
                            <span class="fw-semibold"><?= h($otherInfo['bank_ifsc_code'] ?? ''); ?></span>
                          </div>
                          <div class="col-md-8">
                            <span class="text-muted">शाखा का नाम, पता  : </span>
                            <span class="fw-semibold"><?= h($otherInfo['bank_branch_address'] ?? ''); ?></span>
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
                <?php if(isset($educations) && !empty($educations)){
                
                ?>
                <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php 
                  
                    //print_r($educations);
                    $i=1; 

                    foreach ($educations as $key=>$edu){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditEducations', $key]),
                          'data-title' => 'अपडेट शैक्षणिक विवरण (Educational Details)',
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteEducations', $key]), 'data-title'=>"शैक्षणिक विवरण हटाएँ", 'data-text'=>"यह रिकॉर्ड स्थायी रूप से हटा दिया जाएगा ।", 'data-confirmbuttontext'=>"हाँ, इसे हटा दें !", 'data-cancelbuttontext'=>"रद्द करें ।"]));

                      //$dob = date("d-m-Y", strtotime($edu['dob']));

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा स्तर (Class / Course):</span>
                            <span class="fw-semibold"><?php echo $edu['education_level'] ?? '';?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">परीक्षा का नाम(Course Name):</span>
                            <span class="fw-semibold"><?php echo $edu['course_name'] ?? '';?></span>
                          </div>                                                   
                          
                          <div class="col-md-3">
                            <span class="text-muted">अध्ययन पद्धति(Study Mode):</span>
                            <span class="fw-semibold"><?php echo $edu['study_mode'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">उत्तीर्ण वर्ष (Pasing Year):</span>
                            <span class="badge bg-danger"><?php echo $edu['pasing_year'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">सेमेस्टर (Semester) चुने:</span>
                            <span class="fw-semibold"><?php echo $edu['semester'] ?? '';?></span>
                          </div>
                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">परीक्षा में प्राप्त अंक (% / CGPA):</span>
                            <span class="fw-semibold"><?php echo $edu['marks_percentage'] ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">बोर्ड / विश्वविद्यालय का नाम:</span>
                            <span class="fw-semibold"><?php echo $edu['board_university_name'] ?? '';?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">स्कूल/कॉलेज का पता:</span>
                            <span class="fw-semibold"><?php echo trim($edu['school_college_name']) ?? '';?></span>
                          </div>
                          <div class="col-md-3">
                            <?php echo $edit.' &nbsp;'.$delete; ?>
                          </div>

                          

                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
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
                        'class' => 'btn btn-lg btn-success ajax-modal',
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
                <?php if(isset($recommended) && !empty($recommended)){
                
                ?>
                <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php                   
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($recommended as $key=>$rcm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditRecommended', $key]),
                          'data-title' => 'अपडेट सिफारिशकर्ता विवरण (Recommended By Details) - '.$rcm['name'],
                          'data-form' => 'recommendedForm',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteRecommended', $key]), 'data-title'=>"सिफारिशकर्ता विवरण हटाएँ", 'data-text'=>"यह रिकॉर्ड स्थायी रूप से हटा दिया जाएगा ।", 'data-confirmbuttontext'=>"हाँ, इसे हटा दें !", 'data-cancelbuttontext'=>"रद्द करें ।"]));

                      

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का नाम:</span>
                            <span class="fw-semibold"><?php echo $rcm['name'] ?? '';?></span>
                          </div>

                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का मोबाईल नंबर:</span>
                            <span class="fw-semibold"><?php echo $rcm['mobile_number'] ?? '';?></span>
                          </div>                                                   
                          <!-- Row 3 -->
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का ई-मेल:</span>
                            <span class="fw-semibold"><?php echo $rcm['email'] ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का पता:</span>
                            <span class="fw-semibold"><?php echo $rcm['address'] ?? '';?></span>
                          </div>
                          
                          
                          <div class="col-md-3">
                            <span class="fw-semibold"><?php echo $edit.'&nbsp;'.$delete;?></span>
                          </div>

                          
                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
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
                        'data-url' => $this->Url->build(['action' => 'addEditRecommended']),
                        'data-title' => 'सिफारिशकर्ता विवरण (Recommended By Details)',
                        'data-form' => 'recommendedForm',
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

                
              </div>
              
            </div>

            
          </div>

          <!-- <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php //echo $this->Html->link('<i class="bi bi-person"></i> दस्तावेज़ों की सूची (List of Required Documents) जोड़ें', 'javascript:void(0)', [ 'class' => 'btn btn-lg btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'addEditDocuments']), 'data-title' => 'दस्तावेज़ों की सूची (List of Required Documents)', 'data-form' => 'familyMember', 'escape' => false ] ); ?>
                
              </div>

          </div> -->

        </div>

        <div class="row mt-3">  
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
            <input class="form-control form-control-sm" name="documents[]" multiple accept="image/*" id="files" type="file" required="true" placeholder="Upload Files / Documents *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Upload Files / Documents *" data-bs-original-title="Upload Files / Documents *">
                     
            <div class="invalid-feedback">
              Upload Files / Documents.  Each file must not be greater than <b>300 KB</b> in size.
            </div>

            <div class="valid-feedback">
              Looks good!
            </div>

          </div> 
        </div>

        <div class="row mt-3 g-3" id="preview"></div>
        <hr />

        <div class="row mt-3">

                  <h5><i class="bi bi-search"></i> महत्वपूर्ण सलाह (Important Tips)</h5>
                  <p>सभी विवरण ध्यान से भरें – गलती से आवेदन रद्द हो सकता है। दस्तावेज़ स्कैन करते समय स्पष्टता का ध्यान रखें। फॉर्म भरने की अंतिम तिथि से पहले आवेदन करें। रजिस्ट्रेशन नंबर या आवेदन संख्या सुरक्षित  रखें।                     
                  </p>  
                    
                  <h5>घोषणा (Declaration)</h5>

                  <div class="input-group">
                    <div class="form-check mb-3">
                      <input name="declaration" class="form-check-input" type="checkbox" id="declaration" required="true">
                      <label class="form-check-label" for="copyAddress">मैं सत्यापित करता/करती हूँ कि इस फॉर्म में दी गई जानकारी मेरी जानकारी के अनुसार सही है। अगर कोई भी जानकारी गलत पाई जाती है, तो मेरी छात्रवृत्ति रद्द की जा सकती है।</label>

                      <div id="file-error" class="invalid-feedback d-none"> Please upload at least one file.</div>

                    </div>
                  </div>


        </div>

        <div class="row">
          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">

                <?php 
                echo htmlspecialchars_decode($this->Html->link('रद्द करें','javascript:void(0);',['title'=>'रद्द करें','class'=>'btn btn-lg btn-danger btn-float', 'onclick'=>"confirmClearAll();"])); 

                echo '&nbsp; &nbsp';

                if($isSubmit){
                  echo $this->Form->button(__('सबमिट करें'),['title'=>'सबमिट करें','class'=>'btn btn-lg btn-success btn-float']);
                  //echo htmlspecialchars_decode($this->Html->link('सबमिट करें','javascript:void(0);',['title'=>'सबमिट करें','class'=>'btn btn-lg btn-success btn-float', 'onclick'=>"confirmSubmit();"])); 
                }
                ?>
              </div>

          </div>

        </div>

      </div>

      <?php echo $this->Form->end(); ?>

</section><!-- /Contact Section -->

<?php 
echo $this->Html->script('/js/validations/scholarship_add_edit_personal_info.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_other_info.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_educations.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_recommended.js'); 
echo $this->Html->script('/js/validations/scholarship_add_edit_documents.js'); 
 echo $this->Html->script('/js/scholarship_files.js');
?>

<script type="text/javascript">
const personal = <?php echo json_encode($scholarshipData['Personal']);?>;
const other = <?php echo json_encode($scholarshipData['Other']);?>;
const educations = <?php echo json_encode($scholarshipData['Educations']);?>;
const recommended = <?php echo json_encode($scholarshipData['Recommended']);?>;
//const documents = <?php //echo json_encode($scholarshipData['Documents']);?>;



function confirmSubmit() {  
  const countpersonal = Object.keys(personal || {}).length;
  const countother = Object.keys(other || {}).length;
  const counteducations = Object.keys(educations || {}).length;
  const countrecommended = Object.keys(recommended || {}).length;  
  const countdocuments = Object.keys(documents || {}).length;
  alert(countpersonal); return false;
  //alert(count);
  if (countpersonal === 0) {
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






