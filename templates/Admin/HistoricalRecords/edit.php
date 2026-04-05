<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();

//print_r($annualReport);

?>
<!-- Modal with Add Family Member Form STARTS -->

<?php 
echo $this->Form->create($historicalRecords,['id'=>'eventform', 'name'=>'eventform', 'enctype'=>"multipart/form-data", 'data-validation' => 'designation-edit']); ?>

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php echo $this->Form->input('name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Name *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"name *", 'id'=>"name"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>
  </div>

  

                  

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
        <?php echo $this->Form->input('description',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>4, 'placeholder'=>"Description",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Description *", 'id'=>"description"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>

  </div>


  <div class="modal-footer mt-5">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-primary">Save</button>
  </div>

<?php echo $this->Form->end(); ?>



