<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('UserScholarshipData'); //print_r($userData); //exit;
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

<style>
    .custom-file-label {
      display: inline-block;
      margin-top: 5px;
      font-weight: 500;
    }

    .form-control.file-sm {
      padding: 0.25rem 0.5rem;
      height: calc(1.5em + 0.5rem + 2px);
      font-size: 0.875rem;
    }
  </style>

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
      <div class="container section-title" data-aos="fade-up">
        <h2>स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</h2>
        <p>यह प्लेटफ़ॉर्म आवेदक को सुरक्षित तरीके से अपनी व्यक्तिगत, पारिवारिक और शैक्षणिक जानकारी ऑनलाइन जमा करने की सुविधा देता है, जिससे पूरी प्रक्रिया अधिक प्रभावी, सुलभ और काग़ज़ रहित हो जाती है । स्कॉलरशिप आवेदन फॉर्म — परिचय ऑनलाइन पंजीकरण यह सुनिश्चित करता है कि समुदाय के आवेदक/सदस्य अपने घर बैठे, कंप्यूटर या स्मार्टफोन के माध्यम से आसानी से पंजीकरण कर सकें।</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">
 	
 	            <?php echo $this->Form->create($scholarship,['id'=>'scholarshipform','class'=>'needs-validation', 'name'=>'scholarshipform', 'enctype'=>"multipart/form-data", 'novalidate'=>'novalidate']);?>

              
                <div class="row">

                  <h5>आवेदक की व्यक्तिगत जानकारी (Personal Details) </h5>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('student_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम (Full Name):", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा नाम (Full Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['student_name'] ?? '']);?>
                      <div class="invalid-feedback">
                        पूरा नाम (Full Name):.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('parents_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का नाम (Father's / Mother's Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['parents_name'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>" पिता / माता का नाम (Father's / Mother's Name)"]);?>
                      <div class="invalid-feedback">
                        पिता / माता का नाम:
                      </div>

                    </div>
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'Gender','required'=>true, 'value'=>$userData['gender'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आप कौन हैं"));  ?>
                      <div class="invalid-feedback">
                        आप कौन हैं.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">            
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('date_of_birth',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth", 'value'=>$userData['date_of_birth'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"जन्म तिथि"]);?>
                      <div class="invalid-feedback">जन्म तिथि.</div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age", 'value'=>$userData['age'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आयु" ]);?>
                        <div class="invalid-feedback">आयु.</div>
                      </div>   
                    
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                      <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रक्त समूह",'required'=>true, 'id'=>"blood_group", 'value'=>$userData['blood_group'] ?? ''));  ?>
                      <div class="invalid-feedback"> रक्त समूह. </div>

                    </div>    
                  
                  </div>


                </div>

                <div class="row mt-3">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->input('gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','id'=>'Gotra','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$userData['gotra'] ?? ''));
                      ?>
                      <div class="invalid-feedback">गोत्र.</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      //$gotraSelected = $upjatisHindi[$userData['gotra']];
                      $gotraSelected = isset($userData['gotra']) ? $upjatisHindi[$userData['gotra']] : [] ;
                      //print_r($gotraSelected); exit;

                      echo $this->Form->input('upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraSelected ?? [],'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उपजाती",'required'=>true, 'value'=>$userData['upjati'] ?? ''));
                      ?>
                      <div class="invalid-feedback">उपजाती</div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['marwad_gaon'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"राजस्थान  का  मूल गाव"]);?>
                      <div class="invalid-feedback">राजस्थान  का  मूल गाव </div>

                    </div>

                  </div>

                  

                </div>


                <div class="row mt-3">

                  <h5>संपर्क विवरण (Contact Details) </h5>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('student_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा पता (Full Address):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['student_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा पता "]);?>
                      <div class="invalid-feedback">
                        पूरा पता (Full Address):
                      </div>

                    </div>
                  </div>

                  <div class="col-md-4 form-group">   

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$userData['email'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"ई-मेल"]);?>
                      <div class="invalid-feedback">
                        ई-मेल.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['mobile'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर"]);?>
                      <div class="invalid-feedback">
                        मोबाईल नंबर.
                      </div>
                    </div>
                  </div>

                </div>
                
                
                <div class="row mt-3">
                  <h5>शैक्षणिक विवरण (Educational Details) </h5>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('present_school_standard',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान शिक्षा स्तर (Current Class / Course):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['present_school_standard'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वर्तमान शिक्षा स्तर"]);?>
                      <div class="invalid-feedback">वर्तमान शिक्षा स्तर (Current Class / Course):</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('last_exam_details',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिछली परीक्षा का नाम (Last Exam Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['last_exam_details'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिछली परीक्षा का नाम"]);?>
                      <div class="invalid-feedback">पिछली परीक्षा का नाम (Last Exam Name):</div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('last_exam_marks_percentage',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिछली परीक्षा में प्राप्त अंक (% / CGPA):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['last_exam_marks_percentage'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिछली परीक्षा में प्राप्त अंक"]);?>
                      <div class="invalid-feedback">पिछली परीक्षा में प्राप्त अंक (% / CGPA): </div>

                    </div>

                  </div>
                
                </div>

                <div class="row mt-3">

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('preset_board_university_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"बोर्ड / विश्वविद्यालय का नाम (Board/University Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['preset_board_university_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"बोर्ड / विश्वविद्यालय का नाम"]);?>
                      <div class="invalid-feedback">बोर्ड / विश्वविद्यालय का नाम (Board/University Name): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('present_school_college_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का नाम (Current School/College Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['present_school_college_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का नाम"]);?>
                      <div class="invalid-feedback">स्कूल/कॉलेज का नाम (Current School/College Name): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('preset_school_college_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का पता (Institution Address):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['preset_school_college_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का पता"]);?>
                      <div class="invalid-feedback">स्कूल/कॉलेज का पता (Institution Address): </div>

                    </div>

                  </div>
                  


                </div>

                <div class="row mt-3">

                  <h5>परिवारिक विवरण (Family Details)</h5>
                  

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('income_source',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का पेशा (Occupation):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['income_source'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिता / माता का पेशा"]);?>
                      <div class="invalid-feedback">पिता / माता का पेशा (Occupation): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('annual_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वार्षिक पारिवारिक आय (Annual Family Income):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['annual_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वार्षिक पारिवारिक आय"]);?>
                      <div class="invalid-feedback">वार्षिक पारिवारिक आय (Annual Family Income): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('other_family_members_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार के अन्य व्यक्तीयो कि आय (Other Family Members Income)",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['other_family_members_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार के अन्य व्यक्तीयो कि आय"]);?>
                      <div class="invalid-feedback">परिवार के अन्य व्यक्तीयो कि आय (Other Family Members Income) </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">

                  <h5>बैंक विवरण (Bank Details)</h5>
          
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता धारक का नाम (Account Holder Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_name", 'value'=>$userData['bank_account_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता धारक का नाम "]);?>
                      <div class="invalid-feedback">खाता धारक का नाम </div>

                    </div>
                  </div>
                
              
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"बैंक का नाम (Bank Name) ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_name", 'value'=>$userData['bank_name'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर"]);?>
                      <div class="invalid-feedback">बैंक का नाम :</div>

                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_number',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता संख्या (Account Number): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_number", 'value'=>$userData['bank_account_number'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता संख्या "]);?>
                      <div class="invalid-feedback">खाता संख्या </div>

                    </div>
                  </div>

                
                </div>

                <div class="row mt-3">
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_ifsc_code',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"IFSC कोड (IFSC Code):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_ifsc_code", 'value'=>$userData['bank_ifsc_code'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"IFSC कोड (IFSC Code)"]);?>
                      <div class="invalid-feedback">IFSC कोड </div>

                    </div>
                  </div>
                
              
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_branch_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शाखा का नाम (Branch Name): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_branch_address", 'value'=>$userData['bank_branch_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"शाखा का नाम, पता " ]);?>
                      <div class="invalid-feedback">शाखा का नाम, पता  (Branch Name & Address):</div>

                    </div>
                  </div>

                
                </div>

                <div class="row mt-3">

                  <h5>सिफारिशकर्ता विवरण (Recommended By Details)</h5>
          
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('recommend_1_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 1 का नाम ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_1_name", 'value'=>$userData['recommend_1_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 1 का नाम"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 1 का नाम </div>

                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('recommend_1_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 1 का पता",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_1_address", 'value'=>$userData['recommend_1_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 1 का  पता"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 1 का  पता</div>

                    </div>
                  </div>
                
                
                </div>

                <div class="row mt-3">
                                    
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('recommend_2_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 2 का नाम ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_2_name", 'value'=>$userData['recommend_2_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 2 का नाम"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 2 का नाम </div>

                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('recommend_2_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 2 का पता",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_2_address", 'value'=>$userData['recommend_2_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 2 का  पता"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 2 का  पता</div>

                    </div>
                  </div>
                
                
                </div>


                

                <!--
                <div class="row mt-3">

                  <h5>घोषणा (Declaration)</h5>

                  <div class="input-group">
                    <div class="form-check mb-3">
                      <input name="declaration" class="form-check-input" type="checkbox" id="declaration" required="true">
                      <label class="form-check-label" for="copyAddress">मैं सत्यापित करता/करती हूँ कि इस फॉर्म में दी गई जानकारी मेरी जानकारी के अनुसार सही है। अगर कोई भी जानकारी गलत पाई जाती है, तो मेरी छात्रवृत्ति रद्द की जा सकती है।</label>

                      <div class="invalid-feedback">घोषणा (Declaration)</div>

                    </div>
                  </div>

                  
                         
                </div> -->


                <div class="row mt-3">

                  <h3>🔍 महत्वपूर्ण सलाह (Important Tips)</h3>
                    <p>सभी विवरण ध्यान से भरें – गलती से आवेदन रद्द हो सकता है।

                    दस्तावेज़ स्कैन करते समय स्पष्टता का ध्यान रखें।

                    फॉर्म भरने की अंतिम तिथि से पहले आवेदन करें।

                    रजिस्ट्रेशन नंबर या आवेदन संख्या सुरक्षित रखें। </p>
                 

                  
                         
                </div>

                <div class="row mt-3">               
                  

                  <div class="text-center">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> 
                    <?php echo $this->Form->button(__('अगले चरण के फॉर्म पर जाएं'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">
const upjatis = <?php echo json_encode($upjatisHindi);?>;
const marital_titles = <?php echo json_encode($marital_titles);?>;
</script>

<?php echo $this->Html->script('/js/scholarship.js'); ?>




