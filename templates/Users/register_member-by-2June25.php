<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('UserRegistrationData'); //print_r($userData); //exit;
$statesHindi = [
    'AP' => 'आंध्र प्रदेश', 
    'AR' => 'अरुणाचल प्रदेश',
    'AS' => 'असम',
    'BR' => 'बिहार',
    'CT' => 'छत्तीसगढ़',
    'GA' => 'गोवा',
    'GJ' => 'गुजरात',
    'HR' => 'हरियाणा',
    'HP' => 'हिमाचल प्रदेश',
    'JH' => 'झारखंड',
    'KA' => 'कर्नाटक',
    'KL' => 'केरल',
    'MP' => 'मध्य प्रदेश',
    'MH' => 'महाराष्ट्र',
    'MN' => 'मणिपुर',
    'ML' => 'मेघालय',
    'MZ' => 'मिज़ोरम',
    'NL' => 'नगालैंड',
    'OR' => 'ओडिशा',
    'PB' => 'पंजाब',
    'RJ' => 'राजस्थान',
    'SK' => 'सिक्किम',
    'TN' => 'तमिलनाडु',
    'TG' => 'तेलंगाना',
    'TR' => 'त्रिपुरा',
    'UP' => 'उत्तर प्रदेश',
    'UT' => 'उत्तराखंड',
    'WB' => 'पश्चिम बंगाल',
    'AN' => 'अंडमान और निकोबार द्वीपसमूह',
    'CH' => 'चंडीगढ़',
    'DN' => 'दादरा और नगर हवेली और दमन और दीव',
    'DL' => 'दिल्ली',
    'JK' => 'जम्मू और कश्मीर',
    'LA' => 'लद्दाख',
    'LD' => 'लक्षद्वीप',
    'PY' => 'पुदुचेरी'
];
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
      <div class="container section-title" data-aos="fade-up">
        <h2>परिचय पत्र - ऑनलाइन पंजीकरण</h2>
        <!-- <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>-->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-12">
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">

              <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>  
 	
 	            <?php echo $this->Form->create($user,['id'=>'registerform','class'=>'needs-validation', 'name'=>'registerform', 'novalidate'=>'novalidate']);?>

              
                <div class="row">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Full Name*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['full_name'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Full Name.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-6 form-group">

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('username',['type'=>"email",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"Email address*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$userData['username'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Email.
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Mobile Number*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['mobile'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a mobile Number.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('user_detail.gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Male'=>'Male', 'Female'=>'Female'),'empty'=>' -- Select Gender* -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true, 'value'=>$userData['user_detail']['gender'] ?? ''));  ?>
                      <div class="invalid-feedback">
                        Please select gender.
                      </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">
                  <h5>Gotra Details <h3>
                </div>
                  
                <div class="row ">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.gotra',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Your Gotra*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['gotra'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Gotra.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.upjati',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Upjati*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['upjati'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Upjati.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Marwad Gaon*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['marwad_gaon'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Marwad Gaon.
                      </div>

                    </div>

                  </div>

                  

                </div>

                <div class="row mt-3">
                  <h5>Full Postal Address </h5>
                </div>
                
                <div class="row">
                  
                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.plot_no',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Plot Number*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['plot_no'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Plot Number.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.ward_road',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Ward Number / Road*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['ward_road'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Ward Number / Road.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.mukkam',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Mukkam*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['mukkam'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Mukkam.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Sub District*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['sub_district'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Sub District.
                      </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">
                  
                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"District*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['district'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a District.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.prant',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Prant*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['prant'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Prant.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Pincode*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['pincode'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Pincode.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Complete Address*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['address'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Complete address.
                      </div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">                  
                  <div class="d-flex">
                      <div class="ms-auto">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ Add Family Members</button>
                      </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <h5>Family Members </h5>

                  <table class="table table-bordered" id="memberTable">
                    <thead class="table-light">
                      <tr>
                        <th width="20%">Relation</th>
                        <th width="35%">Name</th>
                        <th width="10%">Marital Status</th>
                        <th width="10">Age</th>
                        <th width="10%">Gender</th>
                        <th width="15%">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="memberTableBody">
                      <!-- Rows will be added here -->
                       
                    </tbody>
                  </table>

                </div>


                <div class="row mt-3">
                  
                  <!--
                  <div class="form-group mt-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                       <?php //echo $this->Form->input('user_detail.aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"About Yourself ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'value'=>$userData['user_detail']['aboutme'] ?? '']);?>
                    </div>
                  </div>
                  -->

                  <div class="my-3">
                    
                  </div> 
                  <div class="text-center">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> &nbsp; &nbsp;
                    <?php echo $this->Form->button(__('Submit'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->


<!-- Modal with Add Family Member Form STARTS -->
<div class="modal fade" id="addFamilyMemberModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content needs-validation" name="addfamilyform" id="addfamilyform" novalidate>
    <?php //echo $this->Form->create(null,['url' => ['action' => 'addFamilyMember'],'type'=>'file','id'=>'addfamilyform','class'=>'modal-content needs-validation', 'name'=>'addfamilyform','novalidate'=>'novalidate']);?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Add Family Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

      <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('reletion_with_family_head',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Reletion With Family Head*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_reletion_with_family_head" ]);?>
              <div class="invalid-feedback">Please enter a Reletion With Family Head.</div> 
              

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Full Name*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_full_name"]);?>
              <div class="invalid-feedback">
                Please provide a Full Name.
              </div>

            </div>
          
        </div>

        

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Male'=>'Male', 'Female'=>'Female'),'empty'=>'Select Gender','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true, 'id'=>"fm_gender"));  ?>
                <div class="invalid-feedback"> Select Gender. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Age*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_age" ]);?>
                <div class="invalid-feedback">Enter a age.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Date Of Birth * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth"]);?>
                <div class="invalid-feedback">Select Birth Date.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('A+'=>'A+', 'A−'=>'A−', 'B+'=>'B+', 'B−'=>'B−', 'AB+'=>'AB+', 'AB−'=>'AB−', 'O+'=>'O+', 'O−'=>'O−'),'empty'=>'Select Blood Group','id'=>'BloodGroup','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"fm_blood_group"));  ?>
                  <div class="invalid-feedback"> Select Blood Group. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Higher Education*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_education"]);?>
              <div class="invalid-feedback">Please enter a Higher education.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Employment / Business Details * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_employment" ]);?>
              <div class="invalid-feedback">Please enter Employment / Business Details.</div>

            </div>
          
        </div>


        <div class="row mb-3">
          
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Married'=>'Married', 'Un-Married'=>'Un-Married'),'empty'=>' -- Select Status * -- ','id'=>'marital_status','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Marital Status",'required'=>true, 'id'=>"fm_marital_status"));  ?>
              <div class="invalid-feedback">Please select Marital Status.</div>
              

            </div>
         
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('marital_details',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"If Marrried. Enter Marital Details.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_details"]);?>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Present Address*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_present_address"]);?>
              <div class="invalid-feedback">Enter Present Address.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"About Himself / Herself ?",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"fm_aboutme"]);?>
              <div class="invalid-feedback">Enter About Himself / Herself.</div>
            </div>          
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal with Add Family Member Form END -->


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">

  flatpickr("#dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
  });
  
  (() => {
    'use strict';

    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add('was-validated');
      }, false);
    });

    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addFamilyMemberModal');
      if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
          const form = document.getElementById('addfamilyform');
          if (form) {
            form.reset();
            form.classList.remove('was-validated'); // Remove previous validation
          }
        });
      }
    });

    const addfamilyform = document.querySelectorAll('#addfamilyform');    

    Array.from(addfamilyform).forEach(form => {      

      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          form.classList.add('was-validated'); // Add only if invalid
          return;
        } else {
          event.preventDefault(); // Prevent actual form submission
          form.classList.add('was-validated');

          const reletion = document.getElementById('fm_reletion_with_family_head').value.trim(); //alert(reletion); //return false;
          const fullName = document.getElementById('fm_full_name').value.trim();
          const gender = document.getElementById('fm_gender').value.trim();
          const age = document.getElementById('fm_age').value.trim();
          const dateofbirth = document.getElementById('dateofbirth').value.trim();
          const formattedDOB = formatDateToYMD(dateofbirth);
          const blood_group = document.getElementById('fm_blood_group').value.trim();
          const education = document.getElementById('fm_education').value.trim();
          const employment = document.getElementById('fm_employment').value.trim();
          const marital_status = document.getElementById('fm_marital_status').value.trim();
          const marital_details = document.getElementById('fm_marital_details').value.trim();
          const present_address = document.getElementById('fm_present_address').value.trim();
          const aboutme = document.getElementById('fm_aboutme').value.trim();
          
          const memberID = Date.now()+Math.floor(Math.random() * 10000); 
          
          const familyMemberTable = document.getElementById('memberTable');
          const memberTableBody = document.getElementById('memberTableBody');
          if (!memberTableBody) {
            console.error('Error: Table body with ID "memberTableBody" not found in the DOM.');
            return;
          }

          const row = document.createElement('tr');
          row.id = `row_${memberID}`; // Set a unique ID
          // <button class="btn btn-xm btn-warning"><i class="bi bi-pencil"></i></button> 
          row.innerHTML = `
            <td>${reletion}</td>
            <td>${fullName}</td>
            <td>${marital_status}</td>
            <td>${age}</td>
            <td>${gender}</td>
            <td>
               
              <button class="btn btn-sm btn-danger" onclick="confirmDeleteMember(${memberID});"><i class="bi bi-trash"></i></button>
            </td>
          `;
          memberTableBody.appendChild(row);  
          
          let familyMembersArray = [];
          const newMember = { reletion_with_family_head: reletion, full_name: fullName, gender: gender, age: age, dob: formattedDOB, blood_group: blood_group, education: education, employment: employment, marital_status: marital_status, marital_details: marital_details, present_address: present_address, aboutme: aboutme};
          // Add to the array
          familyMembersArray.push(newMember);
          const memberIndex = familyMembersArray.length - 1;
          // Append hidden inputs to the main form
          const hiddenContainer = document.getElementById('registerform'); 
          const hiddenInput = document.createElement('input');
          hiddenInput.type = 'hidden';
          hiddenInput.name = 'members[]';
          hiddenInput.id = memberID;          
          hiddenInput.value = JSON.stringify(familyMembersArray);
          hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)

          /* Object.entries(newMember).forEach(([key, value]) => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `family_members[${memberIndex}][${key}]`;
            hiddenInput.value = value;
            hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)
          }); */
          
          
          // Reset form
          form.reset();
          form.classList.remove('was-validated'); // Reset validation state

          const modalEl = document.getElementById('addFamilyMemberModal');

          // Check if modal element is valid
          if (!modalEl) {
            console.error("Modal element with ID 'addFamilyMemberModal' not found.");
            return;
          }

          // Get or create the modal instance
          let modal = bootstrap.Modal.getInstance(modalEl);
          if (!modal) {
            modal = new bootstrap.Modal(modalEl, {
              backdrop: 'static',
              keyboard: false
            });
          }
          // Hide the modal
          modal.hide();
          

        }
        form.classList.add('was-validated');
      }, false);
    });


  })();

  
function confirmDeleteMember(memberID) {
  //alert(memberID); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'You want to delete this family member ! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, clear it!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      const row = document.getElementById(`row_${memberID}`);
      if (row) {
          row.remove();
      }
      // Remove hidden input
      const hiddenInput = document.getElementById(`${memberID}`);
      if (hiddenInput) {
          hiddenInput.remove();
      }
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      //window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}

function confirmClearAll() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'You want to clear all this parichay details ! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, clear it!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}


function formatDateToYMD(dateStr) {
    const parts = dateStr.split(/[-\/]/); // handles both "dd-mm-yyyy" and "dd/mm/yyyy"
    if (parts.length !== 3) return null;

    const [day, month, year] = parts;
    return `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
}

</script>

