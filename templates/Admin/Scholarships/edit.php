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
            <li class="current"><b>Edit Scholarship - <?= h($scholarship->unique_id ?? ('#'.$scholarship->id)) ?></b></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2><b>Edit Scholarship - <?= h($scholarship->unique_id ?? ('#'.$scholarship->id)) ?></b></h2>
        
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
                      
                      <?php echo $this->Form->input('student_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम (Full Name):", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा नाम (Full Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">
                        पूरा नाम (Full Name):.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('parents_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का नाम (Father's / Mother's Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>" पिता / माता का नाम (Father's / Mother's Name)"]);?>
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

                      <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'Gender','required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आप कौन हैं"));  ?>
                      <div class="invalid-feedback">
                        आप कौन हैं.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">            
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('date_of_birth',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth", 'value'=>$scholarship['date_of_birth'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"जन्म तिथि"]);?>
                      <div class="invalid-feedback">जन्म तिथि.</div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age", 'value'=>$scholarship['age'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आयु" ]);?>
                        <div class="invalid-feedback">आयु.</div>
                      </div>   
                    
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                      <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रक्त समूह",'required'=>true, 'id'=>"blood_group", 'value'=>$scholarship['blood_group'] ?? ''));  ?>
                      <div class="invalid-feedback"> रक्त समूह. </div>

                    </div>    
                  
                  </div>


                </div>

                <div class="row mt-3">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->input('gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','id'=>'Gotra','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$scholarship['gotra'] ?? ''));
                      ?>
                      <div class="invalid-feedback">गोत्र.</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      //$gotraSelected = $upjatisHindi[$userData['gotra']];
                      $gotraSelected = isset($scholarship['gotra']) ? $upjatisHindi[$scholarship['gotra']] : [] ;
                      //print_r($gotraSelected); exit;

                      echo $this->Form->input('upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraSelected ?? [],'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उपजाती",'required'=>true, 'value'=>$scholarship['upjati'] ?? ''));
                      ?>
                      <div class="invalid-feedback">उपजाती</div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['marwad_gaon'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"राजस्थान  का  मूल गाव"]);?>
                      <div class="invalid-feedback">राजस्थान  का  मूल गाव </div>

                    </div>

                  </div>

                  

                </div>

                <!--<div class="row mt-3"> 
                       
                  <div class="d-flex">
                      <div class="ms-auto">
                        <a href="javascript:void(0);" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addEducationalDetailsModal">+ शैक्षणिक विवरण जोड़ें</a>
                      </div>
                    </div>
                </div> -->

                <div class="row mt-3">

                  <div class="col-md-12">
                    <h5 class="mb-3">शैक्षणिक विवरण (Educational Details) 
                      <span class="ms-5">
                        <a href="javascript:void(0);" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addEducationalDetailsModal">+ शैक्षणिक विवरण जोड़ें</a>
                      </span>
                    </h5>
                    
                    <div class="table-responsive">
                      <table class="table table-bordered" id="EducationalDetailsTable">
                        <thead class="table-light">
                          <tr>
                            <th width="5%">S.N</th>
                            <th width="10%">शिक्षा स्तर</th>
                            <th width="15%">परीक्षा का नाम</th>
                            <th width="10%">परीक्षा में प्राप्त अंक</th>
                            <th width="20%">बोर्ड / विश्वविद्यालय का नाम</th>
                            <th width="20%">स्कूल/कॉलेज का नाम</th>
                            <th width="15%">स्कूल/कॉलेज का पता</th>
                            <th width="5%">क्रियाएँ</th>
                          </tr>
                        </thead>
                        <tbody id="EducationalDetailsTableBody">
                          <!-- Rows will be added here -->
                          <?php
                          $i=1;
                          foreach($scholarship->scholarship_educations as $education){
                            ?>
                            <tr>	
                              <td><?php echo $i; ?></td>	
                              <td><?php echo trim($education->school_standard); ?></td>
                              <td><?php echo trim($education->exam_details); ?></td>
                              <td><?php echo trim($education->marks_percentage); ?></td>		
                              <td><?php echo trim($education->board_university_name); ?></td>
                              <td><?php echo trim($education->school_college_name); ?></td>
                              <td><?php echo trim($education->school_college_address); ?></td>
                              <td>&nbsp;</td>
                            </tr>
                          <?php  
                          $i++;
                          }
                          ?>
                          
                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>


                <div class="row mt-3">

                  <h5>संपर्क विवरण (Contact Details) </h5>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('student_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा पता (Full Address):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['student_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा पता "]);?>
                      <div class="invalid-feedback">
                        पूरा पता (Full Address):
                      </div>

                    </div>
                  </div>

                  <div class="col-md-4 form-group">   

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$scholarship['email'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"ई-मेल"]);?>
                      <div class="invalid-feedback">
                        ई-मेल.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['mobile'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर"]);?>
                      <div class="invalid-feedback">
                        मोबाईल नंबर.
                      </div>
                    </div>
                  </div>

                </div>
                
                <!--
                <div class="row mt-3">
                  <h5>शैक्षणिक विवरण (Educational Details) </h5>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php //echo $this->Form->input('present_school_standard',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान शिक्षा स्तर (Current Class / Course):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['present_school_standard'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वर्तमान शिक्षा स्तर"]);?>
                      <div class="invalid-feedback">वर्तमान शिक्षा स्तर (Current Class / Course):</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php //echo $this->Form->input('last_exam_details',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिछली परीक्षा का नाम (Last Exam Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['last_exam_details'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिछली परीक्षा का नाम"]);?>
                      <div class="invalid-feedback">पिछली परीक्षा का नाम (Last Exam Name):</div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php //echo $this->Form->input('last_exam_marks_percentage',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिछली परीक्षा में प्राप्त अंक (% / CGPA):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['last_exam_marks_percentage'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिछली परीक्षा में प्राप्त अंक"]);?>
                      <div class="invalid-feedback">पिछली परीक्षा में प्राप्त अंक (% / CGPA): </div>

                    </div>

                  </div>
                
                </div>

                <div class="row mt-3">

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php //echo $this->Form->input('preset_board_university_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"बोर्ड / विश्वविद्यालय का नाम (Board/University Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['preset_board_university_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"बोर्ड / विश्वविद्यालय का नाम"]);?>
                      <div class="invalid-feedback">बोर्ड / विश्वविद्यालय का नाम (Board/University Name): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php //echo $this->Form->input('present_school_college_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का नाम (Current School/College Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['present_school_college_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का नाम"]);?>
                      <div class="invalid-feedback">स्कूल/कॉलेज का नाम (Current School/College Name): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php //echo $this->Form->input('preset_school_college_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का पता (Institution Address):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['preset_school_college_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का पता"]);?>
                      <div class="invalid-feedback">स्कूल/कॉलेज का पता (Institution Address): </div>

                    </div>

                  </div>
                  


                </div>
                -->

                <div class="row mt-3">

                  <h5>परिवारिक विवरण (Family Details)</h5>
                  

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('income_source',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का पेशा (Occupation):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['income_source'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिता / माता का पेशा"]);?>
                      <div class="invalid-feedback">पिता / माता का पेशा (Occupation): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('annual_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वार्षिक पारिवारिक आय (Annual Family Income):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['annual_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वार्षिक पारिवारिक आय"]);?>
                      <div class="invalid-feedback">वार्षिक पारिवारिक आय (Annual Family Income): </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('other_family_members_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार के अन्य व्यक्तीयो कि आय (Other Family Members Income)",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$scholarship['other_family_members_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार के अन्य व्यक्तीयो कि आय"]);?>
                      <div class="invalid-feedback">परिवार के अन्य व्यक्तीयो कि आय (Other Family Members Income) </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">

                  <h5>बैंक विवरण (Bank Details)</h5>
          
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता धारक का नाम (Account Holder Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_name", 'value'=>$scholarship['bank_account_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता धारक का नाम "]);?>
                      <div class="invalid-feedback">खाता धारक का नाम </div>

                    </div>
                  </div>
                
              
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"बैंक का नाम (Bank Name) ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_name", 'value'=>$scholarship['bank_name'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर"]);?>
                      <div class="invalid-feedback">बैंक का नाम :</div>

                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_number',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता संख्या (Account Number): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_number", 'value'=>$scholarship['bank_account_number'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता संख्या "]);?>
                      <div class="invalid-feedback">खाता संख्या </div>

                    </div>
                  </div>

                
                </div>

                <div class="row mt-3">
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_ifsc_code',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"IFSC कोड (IFSC Code):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_ifsc_code", 'value'=>$scholarship['bank_ifsc_code'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"IFSC कोड (IFSC Code)"]);?>
                      <div class="invalid-feedback">IFSC कोड </div>

                    </div>
                  </div>
                
              
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_branch_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शाखा का नाम (Branch Name): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_branch_address", 'value'=>$scholarship['bank_branch_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"शाखा का नाम, पता " ]);?>
                      <div class="invalid-feedback">शाखा का नाम, पता  (Branch Name & Address):</div>

                    </div>
                  </div>

                
                </div>

                <!--
                <div class="row mt-3">

                  <h5>सिफारिशकर्ता विवरण (Recommended By Details)</h5>
          
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php //echo $this->Form->input('recommend_1_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 1 का नाम ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_1_name", 'value'=>$userData['recommend_1_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 1 का नाम"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 1 का नाम </div>

                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php //echo $this->Form->input('recommend_1_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 1 का पता",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_1_address", 'value'=>$userData['recommend_1_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 1 का  पता"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 1 का  पता</div>

                    </div>
                  </div>
                
                
                </div>

                <div class="row mt-3">
                                    
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php //echo $this->Form->input('recommend_2_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 2 का नाम ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_2_name", 'value'=>$userData['recommend_2_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 2 का नाम"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 2 का नाम </div>

                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php //echo $this->Form->input('recommend_2_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता 2 का पता",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"recommend_2_address", 'value'=>$userData['recommend_2_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सिफारिशकर्ता 2 का  पता"]);?>
                      <div class="invalid-feedback">सिफारिशकर्ता 2 का  पता</div>

                    </div>
                  </div>
                
                
                </div>
                -->


                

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


                <!-- <div class="row mt-3"> 
                       
                  <div class="d-flex">
                      <div class="ms-auto">
                        <a href="javascript:void(0);" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addRecommendedByModal">+ सिफारिशकर्ता विवरण जोड़ें</a>
                      </div>
                    </div>
                </div> -->

                <div class="row mt-5">

                  <div class="col-md-12">
                    <h5 class="mb-3">सिफारिशकर्ता विवरण (Recommended By Details) 
                      <span class="ms-5">
                        <a href="javascript:void(0);" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addRecommendedByModal">+ सिफारिशकर्ता विवरण जोड़ें</a>
                      </span>
                    </h5>
                    
                    <div class="table-responsive">
                      <table class="table table-bordered" id="RecommendedByTable">
                        <thead class="table-light">
                          <tr>
                            <th width="5%">#</th>
                            <th width="20%">सिफारिशकर्ता का नाम</th>
                            <th width="20%">सिफारिशकर्ता का मोबाईल नंबर</th>
                            <th width="20%">सिफारिशकर्ता का ई-मेल</th>
                            <th width="25%">सिफारिशकर्ता का पता</th>
                            <th width="5%">क्रियाएँ</th>
                          </tr>
                        </thead>
                        <tbody id="RecommendedByTableBody">
                          <!-- Rows will be added here -->
                           <?php
                          $i=1;
                          foreach($scholarship->scholarship_recommendations as $recommendations){
                            ?>
                            <tr>	
                              <td><?php echo $i; ?></td>	
                              <td><?php echo trim($recommendations->name); ?></td>
                              <td><?php echo trim($recommendations->mobile_number); ?></td>
                              <td><?php echo trim($recommendations->email); ?></td>		
                              <td><?php echo trim($recommendations->address); ?></td>                              
                              <td>&nbsp;</td>
                            </tr>
                          <?php  
                          $i++;
                          }
                          ?>
                          
                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>

                <div class="row mt-3">
                  <div class="col-md-12 form-group">
                    <h4> दस्तावेज़ों की सूची (List of Required Documents - Upload or Attach)</h4>
                    <ul style="list-style: none;">
                      <li>☑ पासपोर्ट साइज फोटो, ☑ आधार कार्ड की कॉपी, ☑ मार्कशीट्स (10वीं/12वीं/UG/PG), ☑ आय प्रमाण पत्र, ☑ जाति प्रमाण पत्र (यदि लागू हो)</li>
                      <li>☑ बैंक पासबुक की कॉपी, ☑ निवास प्रमाण पत्र, ☑ स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट</li>
                      <li>☑ आपका हस्ताक्षर, पिता / माता का हस्ताक्षर, स्कूल / कॉलेज प्राचार्य का हस्ताक्षर, सिफारिशकर्ता सम्मति पत्र, सिफारिशकर्ता का हस्ताक्षर, </li>
                      <li>☑ कोई अन्य प्रासंगिक दस्तावेज़</li>
                    </ul>
                  </div>
                </div>

                <div class="row mt-3">  
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
                      <input class="form-control form-control-sm" name="documents[]" multiple accept="image/*" id="files" type="file" required="true" placeholder="Upload Files / Documents *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Upload Files / Documents *" data-bs-original-title="Upload Files / Documents *">
                     
                      <div class="invalid-feedback">
                        Upload Files / Documents
                      </div>
                    </div> 
                </div>

                <div class="row mt-3 g-3" id="preview"></div>
                <hr />

                <div class="row mt-3">

                  <div class="card shadow-sm mt-4">
                    <div class="card-header">Documents</div>
                    <div class="card-body">
                      <div class="table-responsive">
                          <table class="table table-bordered table-striped align-middle">
                          <thead>
                            <tr>
                              <th>#</th>
                              <th>Original File Name</th>
                              <th>Type</th>
                              <th>Size (MB)</th>
                              <th>Actions</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php 
                            if (!empty($scholarship->scholarship_documents)): 
                              $i=0; 
                              foreach ($scholarship->scholarship_documents as $doc): 
                                $i++; 
                                $attachedFile = Configure::read('SITEURL').'uploads/scholarships/'.trim($doc->file_name);
				                        $attachedFilePath = '/uploads/scholarships/'.trim($doc->file_name);
                            ?>
                              <tr>
                                <td><?= $i ?></td>
                                <td>
                                  <img src="<?php echo $attachedFilePath; ?>" height="100px" width="">
                                  <?php 
                                
                                //echo $doc->original_file_name ?? $doc->file_name; ?></td>
                                <td><?= h($doc->file_type ?? '') ?></td>
                                <td><?= number_format(((float)($doc->file_size ?? 0)) / (1024*1024), 2) ?> MB</td>
                                <td>
                                  <?= $this->Html->link('<i class="bi bi-box-arrow-up-right"></i> View', '/admin/scholarships/view-document/' . (int)$doc->id, ['escape' => false, 'class' => 'btn btn-sm btn-info', 'target' => '_blank']) ?>
                                  <?php if (!empty($canEdit)): ?>
                                    <?php //echo $this->Form->postLink('<i class="bi bi-trash"></i> Delete', ['action' => 'deleteDocument', (int)$scholarship->id, (int)$doc->id], ['class' => 'btn btn-sm btn-danger', 'escapeTitle' => false, 'confirm' => 'Delete this document?']); ?>
                                  <?php else: ?>
                                    <!-- <button class="btn btn-sm btn-danger" disabled title="Not allowed"><i class="bi bi-trash"></i> Delete</button> -->
                                  <?php endif; ?>
                                </td>
                              </tr>
                            <?php endforeach; else: ?>
                              <tr><td colspan="5" class="text-center">No documents uploaded.</td></tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>

                      
                    </div>
                  </div>

                </div>


                <div class="row mt-3">

                  <h5>🔍 महत्वपूर्ण सलाह (Important Tips)</h5>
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

                <div class="row mt-3">               
                  

                  <div class="text-center">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> 
                    <?php echo $this->Form->button(__('Save'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->


<!-- Modal with Add Educational Details Modal Form STARTS -->
<div class="modal fade" id="addEducationalDetailsModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content needs-validation" name="addeducationaldetailsform" id="addeducationaldetailsform" novalidate>    
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">शैक्षणिक विवरण जोड़ें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('school_standard',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शिक्षा स्तर (Class / Course):",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"शिक्षा स्तर (Current Class / Course):", 'id'=>"ed_school_standard"]);?>
              <div class="invalid-feedback">
                शिक्षा स्तर (Class / Course)
              </div>
            </div>          
        </div>             

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('exam_details',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परीक्षा का नाम",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"परीक्षा का नाम ?", 'id'=>"ed_exam_details"]);?>
              <div class="invalid-feedback">परीक्षा का नाम.</div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marks_percentage',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परीक्षा में प्राप्त अंक (% / CGPA)",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"परीक्षा में प्राप्त अंक (% / CGPA)", 'id'=>"ed_marks_percentage" ]);?>
              <div class="invalid-feedback">परीक्षा में प्राप्त अंक (% / CGPA).</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('board_university_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"बोर्ड / विश्वविद्यालय का नाम",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"बोर्ड / विश्वविद्यालय का नाम", 'id'=>"ed_board_university_name"]);?> 
              <div class="invalid-feedback">बोर्ड / विश्वविद्यालय का नाम.</div>            
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('school_college_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का नाम (School/College Name): ",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"स्कूल/कॉलेज का नाम (School/College Name)", 'id'=>"ed_school_college_name" ]);?>
              <div class="invalid-feedback">स्कूल/कॉलेज का नाम (School/College Name).</div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('school_college_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का पता (Institution Address): ",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"स्कूल/कॉलेज का पता (Institution Address): ", 'id'=>"ed_school_college_address" ]);?>
              <div class="invalid-feedback">स्कूल/कॉलेज का पता (Institution Address): .</div>
            </div>          
        </div>
        

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal with Add Educational Details Form END -->


<!-- Modal with Add Recommended By  Modal Form STARTS -->
<div class="modal fade" id="addRecommendedByModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content needs-validation" name="addrecommendedform" id="addrecommendedform" novalidate>    
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">सिफारिशकर्ता विवरण (Recommended By Details) जोड़ें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का नाम",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का नाम", 'id'=>"rb_name" ]);?>
              <div class="invalid-feedback">सिफारिशकर्ता का नाम .</div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('mobile_number',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का मोबाईल नंबर", 'id'=>"rd_mobile_number" ]);?>
              <div class="invalid-feedback">सिफारिशकर्ता का मोबाईल नंबर .</div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का ई-मेल",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का ई-मेल", 'id'=>"rb_email" ]);?>
              <div class="invalid-feedback">सिफारिशकर्ता का ई-मेल .</div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का पता",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का पता", 'id'=>"rb_address" ]);?>
              <div class="invalid-feedback">सिफारिशकर्ता का पता .</div>
            </div>          
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal with Add Recommended By Form END -->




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




