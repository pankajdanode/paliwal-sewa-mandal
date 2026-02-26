<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Recommended']) && !empty($scholarshipData['Recommended'])){
  $recommended = $scholarshipData['Recommended']; //print_r($recommended); //exit;  
}

$education_level = Configure::read('education_level');
$study_mode = Configure::read('study_mode');
$semester = Configure::read('semester');


?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($scholarship, ['id'=>'recommendedForm', 'name'=>'recommendedForm', 'data-validation' => 'scholarship-recommended']); ?>

          <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का नाम",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का नाम", 'id'=>"name", 'value'=>$recommended[$id]['name'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('mobile_number',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का मोबाईल नंबर", 'id'=>"mobile_number", 'value'=>$recommended[$id]['mobile_number'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का ई-मेल",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का ई-मेल", 'id'=>"email", 'value'=>$recommended[$id]['email'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"सिफारिशकर्ता का पता",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"सिफारिशकर्ता का पता", 'id'=>"address", 'value'=>$recommended[$id]['address'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

          

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
