<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('UserRegistrationData'); //print_r($userData); //exit;
$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); //print_r($marital_statuses); exit;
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
      <div class="container section-title" data-aos="fade-up">
        <h2>परिचय पत्र - ऑनलाइन पंजीकरण</h2>
        <!-- <p>Parichay Online Registration is a digital platform designed to simplify and streamline the registration process for community members who wish to be part of the Parichay Sammelan or community directory. This platform allows individuals to securely submit their personal, family, and professional details online, making the registration process more efficient, accessible, and paperless. Whether it's for matrimonial purposes, community records, or participation in community events, Parichay Online Registration ensures that members of the community can easily register from the comfort of their homes using a computer or smartphone.</p>-->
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

             
 	
 	            <?php echo $this->Form->create($user,['id'=>'registerform','class'=>'needs-validation', 'name'=>'registerform', 'novalidate'=>'novalidate']);?>

              
                <div class="row">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार के मुख्य व्यक्ती का नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['full_name'] ?? '']);?>
                      <div class="invalid-feedback">
                        परिवार के मुख्य व्यक्ती का नाम.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-6 form-group">

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('username',['type'=>"email",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$userData['username'] ?? '']);?>
                      <div class="invalid-feedback">
                        ई-मेल.
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['mobile'] ?? '']);?>
                      <div class="invalid-feedback">
                        मोबाईल नंबर.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('user_detail.gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- लिंग चुनें* -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true, 'value'=>$userData['user_detail']['gender'] ?? ''));  ?>
                      <div class="invalid-feedback">
                        लिंग चुनें.
                      </div>

                    </div>

                  </div>


                </div>
                  
                <div class="row mt-3">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->input('user_detail.gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','id'=>'Gotra','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$userData['user_detail']['gotra'] ?? ''));
                      //echo $this->Form->input('user_detail.gotra',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"गोत्र*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['gotra'] ?? '']);?>
                      <div class="invalid-feedback">गोत्र.</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php 
                      //echo $this->Form->input('user_detail.upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$upjatisHindi,'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"उपजाती",'required'=>true, 'value'=>$userData['user_detail']['upjati'] ?? ''));

                      echo $this->Form->input('user_detail.upjati',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उपजाती*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['upjati'] ?? '']);?>
                      <div class="invalid-feedback">उपजाती</div>

                    </div>

                  </div>

                  <!-- <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php //echo $this->Form->input('user_detail.marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Marwad Gaon*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['marwad_gaon'] ?? '']);?>
                      <div class="invalid-feedback">
                        Please provide a Marwad Gaon.
                      </div>

                    </div>

                  </div> -->

                  

                </div>

                <div class="row mt-3">
                  <h5>पूर्ण डाक पता </h5>
                </div>
                
                <div class="row">

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>true, 'value'=>$userData['user_detail']['state'] ?? ''));  ?>                     
                      <div class="invalid-feedback">राज्य</div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जिला*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['district'] ?? '']);?>
                      <div class="invalid-feedback">जिला</div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"नगर / शहर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['sub_district'] ?? '']);?>
                      <div class="invalid-feedback">नगर / शहर</div>

                    </div>

                  </div>

                 

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिन कोड (डाक-कोड)*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['pincode'] ?? '']);?>
                      <div class="invalid-feedback">पिन कोड (डाक-कोड) </div>

                    </div>

                  </div>
                  


                </div>

                <div class="row mt-3">
                  

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूर्ण डाक पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['address'] ?? '', 'id'=>"mainAddress"]);?>
                      <div class="invalid-feedback">पूर्ण डाक पता</div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3"> 
                       
                  <div class="d-flex">
                      <div class="ms-auto">
                        <button type="button" class="btn-getstarted" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ परिवार के सदस्य जोड़ें</button>
                      </div>
                    </div>
                </div>

                <div class="row mt-3">

                  <div class="col-md-12">
                    <h5>परिवार के सदस्य </h5>
                    
                    <div class="table-responsive">
                      <table class="table table-bordered" id="memberTable">
                        <thead class="table-light">
                          <tr>
                            <th width="10%">परिवार प्रमुख से संबंध</th>
                            <th width="20%">नाम</th>
                            <th width="40%">वैवाहिक स्थिति</th>
                            <th width="10">आयु</th>
                            <th width="10%">लिंग</th>
                            <th width="10%">क्रियाएँ</th>
                          </tr>
                        </thead>
                        <tbody id="memberTableBody">
                          <!-- Rows will be added here -->
                          
                        </tbody>
                      </table>
                    </div>

                  </div>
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> &nbsp; &nbsp;
                    <?php echo $this->Form->button(__('सबमिट करें'),['class'=>'btn btn-login btn-danger btn-float']); ?>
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
        <h5 class="modal-title" id="modalLabel">परिवार के सदस्य जोड़ें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

      <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('reletion_with_family_head',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार मुखिया से संबंध*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_reletion_with_family_head" ]);?>
              <?php echo $this->Form->input('reletion_with_family_head', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$reletionHindi,'empty'=>' -- परिवार मुखिया से संबंध चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"परिवार मुखिया से संबंध",'required'=>true, 'id'=>"fm_reletion_with_family_head"));  ?>     
              <div class="invalid-feedback">परिवार मुखिया से संबंध.</div> 
              

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_full_name"]);?>
              <div class="invalid-feedback">
                पूरा नाम.
              </div>

            </div>
          
        </div>

        

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>'लिंग चुनें','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"लिंग चुनें",'required'=>true, 'id'=>"fm_gender"));  ?>
                <div class="invalid-feedback"> लिंग चुनें. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_age" ]);?>
                <div class="invalid-feedback">आयु.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth"]);?>
                <div class="invalid-feedback">जन्म तिथि.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','id'=>'BloodGroup','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"fm_blood_group"));  ?>
                  <div class="invalid-feedback"> रक्त समूह. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उच्च शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_education"]);?>
              <div class="invalid-feedback">उच्च शिक्षा.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_employment" ]);?>
              <div class="invalid-feedback">रोज़गार / व्यवसाय विवरण.</div>

            </div>
          
        </div>


        <div class="row mb-3">
          
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$marital_statuses,'empty'=>' -- वैवाहिक स्थिति * -- ','id'=>'marital_status','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"वैवाहिक स्थिति",'required'=>true, 'id'=>"fm_marital_status", 'onchange'=>"toggleDivIfMarried();"));  ?>
              <div class="invalid-feedback">वैवाहिक स्थिति.</div>
              

            </div>
         
        </div>

        <div class="row mb-3" id="ifMarried" style="display:none;">

            <h6>अगर शादीशुदा हैं, तो पति/पत्नी का नाम, ससुराल/मायका का पूर्ण नाम, पता इत्यादी वैवाहिक विवरण दर्ज करें</h6>

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php //echo $this->Form->input('marital_full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पति/पत्नी का नाम, ससुराल/मायका का पता पूर्ण नाम*",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_full_name"]);?>
                <?php echo $this->Form->input('marital_full_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>5, 'placeholder'=>"पति/पत्नी, सास/ससुर/मायका/माता/पिता का पूर्ण नाम इत्यादी वैवाहिक विवरण दर्ज करें *.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_name"]);?>
            </div>
            
            
            <div class="input-group mt-3">
                <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                <?php echo $this->Form->input('marital_full_address',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"ससुराल/मायका पूर्ण डाक पता.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_address"]);?>
              
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_city',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"नगर / शहर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_city"]);?>
              
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>false, 'id'=>"fm_marital_state"));  ?>   
            </div>
             
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_mobile"]);?>
              
            </div>

            <hr class="mt-3" />
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="copyAddress" onchange="copyMainAddress();">
                <label class="form-check-label" for="copyAddress">Same as Main Address</label>
              </div>
            </div>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_present_address"]);?>
              <div class="invalid-feedback"> वर्तमान पता.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"अपने व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"fm_aboutme"]);?>
              <div class="invalid-feedback">अपने व्यक्तित्व के बारे में.</div>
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

    const registerform = document.querySelectorAll('#registerform');
    Array.from(registerform).forEach(form => {
      form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.checkValidity()) {
          //event.preventDefault();
          event.stopPropagation();
        }else{
          const memberInputs = document.querySelectorAll('input[name="members[]"]');
          const count = memberInputs.length;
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
              form.submit();
              //window.location.href = `/users/clear-parichay-patra/`;

              //return;
            }
          });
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
          var marital_status = document.getElementById('fm_marital_status').value.trim();
          const maritalStatuses = <?php echo json_encode($marital_statuses);?>;
          var isMarried = maritalStatuses[marital_status];
          var marital_full_name = document.getElementById('fm_marital_full_name').value.trim();
          var marital_full_address = document.getElementById('fm_marital_full_address').value.trim();
          var marital_city = document.getElementById('fm_marital_city').value.trim();
          var marital_state = document.getElementById('fm_marital_state').value.trim();
          var marital_mobile = document.getElementById('fm_marital_mobile').value.trim();
          var maritalDetails ='';
          if(marital_status ==='2' &&  !['पिता', 'माता'].includes(reletion)){
            maritalDetails ='<br>पति/पत्नी, सास/ससुर/मायका/माता/पिता का पूर्ण नाम इत्यादी वैवाहिक विवरण * - <br>'+marital_full_name+' <br> पूर्ण डाक पता. - '+marital_full_address+'<br> नगर / शहर - '+marital_city+' <br> राज्य - '+marital_state+' <br> मोबाईल नंबर - '+marital_mobile+' ';
          }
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
            <td><b>${isMarried}</b> ${maritalDetails}</td>
            <td>${age}</td>
            <td>${gender}</td>
            <td>
               
              <button class="btn btn-sm btn-danger" onclick="confirmDeleteMember(${memberID});"><i class="bi bi-trash"></i></button>
            </td>
          `;
          memberTableBody.appendChild(row);  
          
          let familyMembersArray = [];
          const newMember = { reletion_with_family_head: reletion, full_name: fullName, gender: gender, age: age, dob: formattedDOB, blood_group: blood_group, education: education, employment: employment, marital_status: marital_status, marital_full_name: marital_full_name, marital_full_address: marital_full_address, marital_city: marital_city, marital_state: marital_state, marital_mobile: marital_mobile, present_address: present_address, aboutme: aboutme};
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
          const ifMarriedDiv = document.getElementById('ifMarried');
          ifMarriedDiv.style.display = 'none';

          modal.hide();
          

        }
        form.classList.add('was-validated');
      }, false);
    });


  })();

  
function confirmDeleteMember(memberID) {
  //alert(memberID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस परिवार सदस्य को हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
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
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'आप सभी परिचय विवरण मिटाना चाहते हैं! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, इसे साफ़ करें!',
    cancelButtonText: 'रद्द करें',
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

function toggleDivIfMarried() {
    //alert('showIfMarried'); //return false;
    const reletion = document.getElementById('fm_reletion_with_family_head'); //alert(reletion.value);
    const select = document.getElementById('fm_marital_status'); //alert(select.value); 
    const ifMarriedDiv = document.getElementById('ifMarried');

    if (select.value === '2' && !['पिता', 'माता'].includes(reletion.value)) {
      ifMarriedDiv.style.display = 'block';
    } else {
      ifMarriedDiv.style.display = 'none';
    }
  
}

function copyMainAddress() {
      const main = document.getElementById('mainAddress').value;
      const presentInput = document.getElementById('fm_present_address');
      const checkbox = document.getElementById('copyAddress');

      if (checkbox.checked) {
        presentInput.value = main;
      } else {
        presentInput.value = '';
      }
}


function formatDateToYMD(dateStr) {
    const parts = dateStr.split(/[-\/]/); // handles both "dd-mm-yyyy" and "dd/mm/yyyy"
    if (parts.length !== 3) return null;

    const [day, month, year] = parts;
    return `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
}

</script>

