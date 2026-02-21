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
            <li class="current">परिचय पत्र - ऑनलाइन पंजीकरण</li>
            
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <!-- <div class="container section-title" data-aos="fade-up">
        <h2>परिचय पत्र - ऑनलाइन पंजीकरण</h2>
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
                  परिवार प्रमुख की जाणकारी 
                  </button>
                </h4>
                <?php if(isset($familyHeadData) && !empty($familyHeadData)){
                $dob = date("d-m-Y", strtotime($familyHeadData['dob']));
                ?>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body">

                    <ul class="list-group">
                      <li class="list-group-item">
                        <strong>पुरा नाम </strong> - <?= h($familyHeadData['full_name'] ?? '') ?>, 
                        <strong>मोबाईल नंबर</strong> - <?= h($familyHeadData['mobile'] ?? '') ?>,
                        <strong>ई-मेल</strong> - <?= h($familyHeadData['email']) ?> , 
                      </li>                      
                      
                      <li class="list-group-item">
                        
                        <strong>आप कौन हैं</strong> - <?= h($familyHeadData['gender'] ?? '') ?>, 
                        <strong>जन्म तिथि</strong> - <?php echo $dob; ?>
                        <strong>आयु</strong> - <?= h($familyHeadData['age'] ?? '') ?> , 
                        <strong>रक्त समूह</strong> - <?= h($familyHeadData['blood_group'] ?? '') ?>


                      </li>
                      <li class="list-group-item">
                        <strong>गोत्र</strong> - <?= h($familyHeadData['gotra'] ?? '') ?> , 
                        <strong>उपजाती</strong> - <?= h($familyHeadData['upjati'] ?? '') ?> , 
                        <strong>राजस्थान  का  मूल गाव</strong> - <?= h($familyHeadData['marwad_gaon'] ?? '') ?>


                      </li>
                      <li class="list-group-item">
                        <strong>राज्य</strong> - <?= h($familyHeadData['state'] ?? '') ?> , 
                        <strong>जिला</strong> - <?= h($familyHeadData['district'] ?? '') ?> , 
                        <strong>तहसील/तालुका/प्रखंड</strong> - <?= h($familyHeadData['sub_district'] ?? '') ?> , 
                        <strong>पिन कोड (डाक-कोड)</strong> - <?= h($familyHeadData['pincode'] ?? '') ?>

                      
                      </li>
                      <li class="list-group-item">
                        <strong>पूर्ण डाक पता</strong> - <?= nl2br(h($familyHeadData['address'] ?? '')) ?>
                      
                      </li>
                      <li class="list-group-item">
                        <strong>शिक्षा</strong> - <?= h($familyHeadData['education'] ?? '') ?> , 
                        <strong>रोज़गार/व्यवसाय</strong> - <?= h($familyHeadData['employment'] ?? '') ?>

                      
                      </li>
                      <li class="list-group-item">
                        <strong>व्यक्तित्व के बारे में</strong> - <?= nl2br(h($familyHeadData['aboutme'] ?? '')) ?>
                      </li>
                      
                    </ul>
                    
                  </div>
                </div>
                <?php }else{?>
                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <h5>परिचय पत्र – ऑनलाइन पंजीकरण (महत्वपूर्ण निर्देश)</h5>
                    <p>कृपया फॉर्म भरने से पहले नीचे दिए गए निर्देश ध्यानपूर्वक पढ़ें:</p>
                    <ol class="list-group list-group-flush list-group-numbered">
                      <li class="list-group-item">यह फॉर्म परिवार प्रमुख (Head of Family) द्वारा भरा जाएगा।</li> 
                      <li class="list-group-item">पहले परिवार प्रमुख की पूरी जानकारी भरें, उसके बाद परिवार के सभी सदस्यों को जोड़ें।  </li>
                      <li class="list-group-item">मोबाइल नंबर चालू होना चाहिए — इसी पर सूचना प्राप्त होगी।</li>
                      <li class="list-group-item">सभी परिवार सदस्यों को जोड़ना अनिवार्य है (बच्चों सहित)।</li>
                      <li class="list-group-item">जानकारी सेव करने के बाद जांच लें — अंतिम सबमिट के बाद बदलाव नहीं होगा। </li>
                      <li class="list-group-item">गलत जानकारी देने पर आवेदन निरस्त किया जा सकता है।</li>
                      
                      <li class="list-group-item"><b>सभी जानकारी तैयार होने के बाद ही फॉर्म भरना प्रारंभ करें। </b></li>                    
                      
                     
                      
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
                    '<i class="bi bi-person"></i> परिवार प्रमुख की जाणकारी जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-sm btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditFamilyHead']),
                        'data-title' => 'परिवार प्रमुख की जाणकारी जोड़ें',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?>
              </div>

          </div>

        </div>

        <div class="row">
          <div class="col-lg-12">

            <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-between">

                <h5 class="mb-0">परिवार के सदस्य</h5>

                <?php echo $this->Html->link(
                    '<i class="bi bi-person-fill-add"></i> परिवार के सदस्य जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-sm btn-warning ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditFamilyMember']),
                        'data-title' => 'परिवार के सदस्य जोड़ें',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); ?>

            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                  <thead>
                    <tr>
                      <th width="5%">अनु.क्र.</th>
                      <th width="20%">परिवार प्रमुख से संबंध</th>
                      <th width="30%">नाम एवं अन्य जानकारी</th>
                      <th width="10%">वैवाहिक स्थिति</th>
                      <th width="25%">वैवाहिक विवरण</th>
                      <th width="10%">क्रियाएँ</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php 
                  if(isset($familyMembersData) && !empty($familyMembersData)){
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($familyMembersData as $key=>$fm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-sm btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditFamilyMember', $key]),
                          'data-title' => 'Edit Family Member - '.$fm['full_name'],
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteFamilyMember', $key]), 'data-title'=>"Delete Family Member", 'data-text'=>"This record will be permanently deleted"]));
                  ?>
                    <tr>
                      <td valign="top"><?php echo $i; ?></td>
                      <td valign="top"><?= h($fm['reletion_with_family_head'] ?? '') ?></td>
                      <td valign="top">
                        <div><strong>नाम:</strong> <?= h($fm['full_name'] ?? '') ?></div>
                        <div><?= h($fm['gender'] ?? '') ?>, <strong>आयु:</strong> <?= h($fm['age'] ?? '') ?>, <strong>रक्त समूह:</strong> <?= h($fm['blood_group'] ?? '') ?></div>
                        <div><strong>जन्म तिथि:</strong> <?= $fm['dob'] ?></div>
                        <div><strong>उच्च शिक्षा:</strong> <?= h($fm['education'] ?? '') ?></div>
                        <div><strong>रोज़गार/व्यवसाय:</strong> <?= h($fm['employment'] ?? '') ?></div>
                        <div><strong>वर्तमान पता:</strong> <?= h($fm['present_address'] ?? '') ?></div>
                        <div><strong>व्यक्तित्व के बारे में:</strong> <?= nl2br(h($fm['aboutme'] ?? '')) ?></div>
                      </td>
                      <td valign="top"><?= h($fm['marital_status'] ?? '') ?></td>
                      <td valign="top">
                        <?php if (($fm['marital_status'] ?? '') === 'विवाहित'): ?>
                        <div><strong>नाम:</strong> <?= h($fm['marital_full_name'] ?? '') ?></div>
                        <div><strong>पता:</strong> <?= nl2br(h($fm['marital_full_address'] ?? '')) ?></div>
                        <div><strong>गोत्र:</strong> <?= h($fm['marital_gotra'] ?? '') ?>, <strong>उपजाती:</strong> <?= h($fm['marital_upjati'] ?? '') ?></div>
                        <div><strong>नगर/शहर:</strong> <?= h($fm['marital_city'] ?? '') ?>, <strong>राज्य:</strong> <?= h($fm['marital_state'] ?? '') ?></div>
                        <div><strong>मोबाईल नंबर:</strong> <?= h($fm['marital_mobile'] ?? '') ?></div>
                        <?php elseif (($fm['marital_status'] ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                        <div><strong>स्वर्गवासी पती/पत्नी:</strong> <?= h($fm['late_husband_wife'] ?? '') ?></div>
                        <?php endif; ?>
                      </td>

                      <td valign="top">
                        <?php echo $edit.'&nbsp;'.$delete;?>
                      </td>

                    </tr>
                    <?php 
                      $i++;
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
                
                    


          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">

                <?php 
                echo htmlspecialchars_decode($this->Html->link('रद्द करें','javascript:void(0);',['title'=>'रद्द करें','class'=>'btn btn-lg btn-warning btn-float', 'onclick'=>"confirmClearAll();"])); 

                echo '&nbsp; &nbsp';

                if(isset($familyHeadData) && !empty($familyHeadData) && isset($familyMembersData) && !empty($familyMembersData)){
                  echo htmlspecialchars_decode($this->Html->link('सबमिट करें','javascript:void(0);',['title'=>'सबमिट करेंParichay','class'=>'btn btn-lg btn-success btn-float', 'onclick'=>"confirmSubmit();"])); 
                }
                ?>
              </div>

          </div>

        </div>

      </div>
</section><!-- /Contact Section -->

<?php echo $this->Html->script('/js/validations/add-edit-family-head.js'); ?>
<?php echo $this->Html->script('/js/validations/add-edit-family-member.js'); ?>

<script type="text/javascript">
const familyHeadData = <?php echo json_encode($familyHeadData);?>;
const familyMembersData = <?php echo json_encode($familyMembersData);?>;


function confirmSubmit() {
  //alert(familyMembersData); return false;
  const count = Object.keys(familyMembersData || {}).length;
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
    text: 'क्या आप वाकई यह सभी परिचय विवरण सबमिट करना चाहते हैं?',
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
      window.location.href = `/parichaypatra/submit/`;
    }
  });

}

function confirmClearAll() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप यह पूरा परिचय विवरण साफ़ करना चाहते हैं? ',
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
      window.location.href = `/parichaypatra/clear/`;
    }
  });
}


</script>






