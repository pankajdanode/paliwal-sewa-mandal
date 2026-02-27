<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$familyHeadData = $session->read('FamilyHead'); //print_r($familyHeadData); //exit;

$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); 
//print_r($marital_statuses); exit; 
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;

$gotra = $familyHeadData['gotra'] ?? '';
$upjatiSelected = [];

// check only gotra exists
if (isset($gotra) && !empty($gotra) && array_key_exists($gotra, $upjatisHindi)) {
    // get all upjatis of that gotra (for dropdown)
    $upjatiSelected = $upjatisHindi[$gotra];
}

?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($familyhead, ['id'=>'addFamilyHeadForm', 'name'=>'addFamilyHeadForm', 'data-validation' => 'family-head']); ?>

          <div class="row mb-3">
            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार प्रमुख का नाम*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"full_name", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार प्रमुख का नाम*",'value'=>$familyHeadData['full_name'] ?? '']);?>
                <div class="invalid-feedback"></div>

              </div>
            
          </div>

          <div class="row mb-3  g-2">
            
              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"email", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"ई-मेल*",'value'=>$familyHeadData['email'] ?? '']);?>
                  <div class="invalid-feedback"></div>

                </div>
              </div>

              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-phone"></i></span>
                  <?php echo $this->Form->input('mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"mobile", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर*",'value'=>$familyHeadData['mobile'] ?? '']);?>
                  <div class="invalid-feedback"></div>
                </div> 
              </div>
            
          </div>

          <div class="row mb-3  g-2">

            <div class="col-md-6 form-group">
                <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'gender','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"आप कौन हैं",'required'=>true,'value'=>$familyHeadData['gender'] ?? ''));  ?>
                      <div class="invalid-feedback"></div>

                  </div>
              </div>

              <div class="col-md-6 form-group">
                  <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('dob',['type'=>'date', 'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth",'max' => date('Y-m-d', strtotime('-1 year')),'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"जन्म तिथि", 'value'=>$familyHeadData['dob'] ?? '']);?>
                      <div class="invalid-feedback"></div>
                  </div>
                
              </div>
                       
          </div>

          <div class="row mt-3  g-2">


                  <div class="col-md-6 form-group">
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"आयु" ,'value'=>$familyHeadData['age'] ?? '']);?>
                        <div class="invalid-feedback"></div>
                      </div>   
                    
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                      <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रक्त समूह",'required'=>true, 'id'=>"blood_group",'value'=>$familyHeadData['blood_group'] ?? ''));  ?>
                      <div class="invalid-feedback"></div>

                    </div>    
                  
                  </div>


          </div>


          <div class="row mt-3  g-2">


            <div class="col-md-6 form-group">

              <div id="upjati-data" data-source='<?= h(json_encode($upjatisHindi)) ?>'> </div>

              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->control('gotra', [
                          'type' => 'select',
                          'options' => $gotraHindi,
                          'empty' => '-- गोत्र चुनें* --',
                          'id' => 'gotra',
                          'templates' => [
                              'inputContainer' => '{{content}}',
                              'selectContainer' => '{{content}}'
                          ],
                          'data-change' => 'dependentSelect',
                          'data-target' => '#upjati',
                          'data-source' => '#upjati-data',
                          'label'=>false, 'div' => false,'class'=>'form-control select', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$familyHeadData['gotra'] ?? ''
                      ]);
                      
                      ?>
                      <div class="invalid-feedback"></div>
              </div>
                      
                    
            </div>

            <div class="col-md-6 form-group">

              

              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      echo $this->Form->input('upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$upjatiSelected,'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उपजाती",'required'=>true,'value'=>$familyHeadData['upjati'] ?? ''));
                      ?>
                      <div class="invalid-feedback"></div>

              </div>
                       
                  
            </div>


          </div>


          <div class="row mt-3">
             <div class="col-md-12 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'value'=>$userData['user_detail']['marwad_gaon'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"राजस्थान  का  मूल गाव", 'value'=>$familyHeadData['marwad_gaon'] ?? '']);?>
                      

                    </div>

              </div>

          </div>

          <div class="row mt-3">
                  <h5>पूर्ण डाक पता </h5>
          </div>

          <div class="row mt-3  g-2">


            <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'state', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"राज्य",'required'=>true,'value'=>$familyHeadData['state'] ?? ''));  ?>                     
                      <div class="invalid-feedback"></div>

                    </div>

                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जिला*",'id'=>'district','escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"जिला",'value'=>$familyHeadData['district'] ?? '']);?>
                      <div class="invalid-feedback"></div>
                    </div>
                  </div>


          </div>

                
          <div class="row mt-3  g-2">

                  

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','id'=>'sub_district', 'placeholder'=>"तहसील / तालुका / प्रखंड",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"तहसील / तालुका / प्रखंड", 'value'=>$familyHeadData['sub_district'] ?? '']);?>
                      <div class="invalid-feedback"></div>

                    </div>

                  </div>

                 

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','id'=>'pincode', 'placeholder'=>"पिन कोड (डाक-कोड)*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"पिन कोड (डाक-कोड)", 'value'=>$familyHeadData['pincode'] ?? '']);?>
                      <div class="invalid-feedback"> </div>

                    </div>

                  </div>
                  


          </div>

          <div class="row mt-3  g-2">

            <div class="col-md-12 form-group">
              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूर्ण डाक पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"address", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"पूर्ण डाक पता", 'value'=>$familyHeadData['address'] ?? '']);?>
                      <div class="invalid-feedback">पूर्ण डाक पता</div>

              </div>
            </div>

          </div>

          <div class="row mt-3  g-2">
          
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"education", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"शिक्षा",'value'=>$familyHeadData['education'] ?? '']);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>
                
              
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"employment", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"रोज़गार / व्यवसाय विवरण", 'value'=>$familyHeadData['employment'] ?? '' ]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>
                
          </div>

          <div class="row mt-3 mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>true, 'id'=>"aboutme", 'style'=>"min-height: 80px !important;", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"व्यक्तित्व के बारे में",'value'=>$familyHeadData['aboutme'] ?? '']);?>

                <div class="invalid-feedback"></div>
                  
            </div>          
          </div>
            
       

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
