<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Personal']) && !empty($scholarshipData['Personal'])){
  $personalInfo = $scholarshipData['Personal']; //print_r($personalInfo); //exit;
  $gotra = $personalInfo['gotra'] ?? '';

}

$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;


$upjatiSelected = [];

// check only gotra exists
if (isset($gotra) && !empty($gotra) && array_key_exists($gotra, $upjatisHindi)) {
    // get all upjatis of that gotra (for dropdown)
    $upjatiSelected = $upjatisHindi[$gotra];
}

?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($scholarship, ['id'=>'personalInfoForm', 'name'=>'personalInfoForm', 'data-validation' => 'scholarship-personal-info']); ?>

          <div class="row mb-3">
            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('student_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम (Full Name)", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा नाम (Full Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$personalInfo['student_name'] ?? '','id'=>'student_name']);?>
                <div class="invalid-feedback"></div>

              </div>
            
          </div>

          <div class="row mb-3">
            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('parents_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का नाम (Father's / Mother's Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$personalInfo['parents_name'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>" पिता / माता का नाम (Father's / Mother's Name)",'id'=>'parents_name']);?>
                <div class="invalid-feedback"></div>

              </div>
            
          </div>

          <div class="row mb-3 g-3">
            
              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'gender','required'=>true, 'value'=>$personalInfo['gender'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आप कौन हैं"));  ?>
                  <div class="invalid-feedback"></div>

                </div>
              </div>

              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-phone"></i></span>
                  <?php echo $this->Form->input('date_of_birth',['type'=>'date', 'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"date_of_birth",'max' => date('Y-m-d', strtotime('-1 year')),'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"जन्म तिथि", 'value'=>$personalInfo['date_of_birth'] ?? '']);?>
                  <div class="invalid-feedback"></div>
                </div> 
              </div>
            
          </div>

          <div class="row mb-3 g-3">

            <div class="col-md-6 form-group">
                <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age", 'value'=>$personalInfo['age'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आयु" ]);?>
                      <div class="invalid-feedback"></div>

                  </div>
              </div>

              <div class="col-md-6 form-group">
                  <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रक्त समूह",'required'=>true, 'id'=>"blood_group", 'value'=>$personalInfo['blood_group'] ?? ''));  ?>
                      <div class="invalid-feedback"></div>
                  </div>
                
              </div>
                       
          </div>

          
          <div class="row mt-3 g-3">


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
                          'label'=>false, 'div' => false,'class'=>'form-control select', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$personalInfo['gotra'] ?? ''
                      ]);
                      
                      ?>
                      <div class="invalid-feedback"></div>
              </div>
                      
                    
            </div>

            <div class="col-md-6 form-group">

              

              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      echo $this->Form->input('upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$upjatiSelected,'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उपजाती",'required'=>true,'value'=>$personalInfo['upjati'] ?? ''));
                      ?>
                      <div class="invalid-feedback"></div>

              </div>
                       
                  
            </div>


          </div>


          <div class="row mt-3 mb-5">
             <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"राजस्थान  का  मूल गाव", 'value'=>$personalInfo['marwad_gaon'] ?? '','id'=>'marwad_gaon']);?>
                      <div class="invalid-feedback"></div>
                      

                    </div>

              </div>

          </div>

          

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
