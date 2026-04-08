<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$executiveMemberTypes = Configure::read('executive_member_types'); //print_r($executiveMemberTypes); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
?>
<!-- Modal with Add Family Member Form STARTS -->

<?php 
echo $this->Form->create($executiveMember,['id'=>'eventform', 'name'=>'eventform', 'enctype'=>"multipart/form-data", 'data-validation' => 'executive-member-add']); ?>

  <div class="row mt-3">
    

      <div class="col-sm-6">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
                        
          <?php echo $this->Form->input('type', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$executiveMemberTypes,'empty'=>' -- Select Member Type* -- ','id'=>'State', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"Member Type",'required'=>false, 'id'=>"type"));  ?> 
          <div class="invalid-feedback"></div>

        </div>
      </div>

      <div class="col-sm-6">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
                        
          <?php echo $this->Form->input('designation_id', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$designations,'empty'=>' -- Select Member Designation* -- ','id'=>'State', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"Member Designation",'required'=>false, 'id'=>"designation_id"));  ?>
          <div class="invalid-feedback"></div>

        </div>
      </div>

    
  </div>

  <div class="row mt-3">
      <div class="">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
                        
          <?php echo $this->Form->input('historical_record_id', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$historicalRecords,'empty'=>' -- Select Historical Records * -- ','id'=>'State', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"Historical Records",'required'=>false, 'id'=>"historical_record_id"));  ?> 
          <div class="invalid-feedback"></div>

        </div>
      </div>
    
  </div>
  
  <div class="row mt-3">
    <div class="">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Full Name *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Full Name *", 'id'=>"full_name"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>
  </div>

  <div class="row mt-3">
    

      <div class="col-sm-6">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
                        
          <?php echo $this->Form->input('state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"राज्य",'required'=>false, 'id'=>"state"));  ?> 
          <div class="invalid-feedback"></div>

        </div>
      </div>

      <div class="col-sm-6">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
                        
          <?php echo $this->Form->input('city',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"City *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"City *", 'id'=>"city"]);?>
          <div class="invalid-feedback"></div>

        </div>
      </div>

    
  </div>

                  

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
        <?php echo $this->Form->input('address',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"Address",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Address *", 'id'=>"address"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>

  </div>

  <div class="row">

      <div class="col-12 mb-3">

        <h5>Upload Profile Picture:</h5>
        <p class="text-warning">Note: Only image files are allowed. Maximum file size should not be more than 300 KB.</p>

        <input type="file" required name="file" id="file" accept="application/pdf" class="form-control mt-3" data-init="galleryUploader">

        <div class="invalid-feedback"></div>
      </div>

  </div>

  <!-- <div class="row g-3" id="preview"></div> -->

       

  <div class="modal-footer mt-5">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-primary">Save</button>
  </div>

<?php echo $this->Form->end(); ?>


