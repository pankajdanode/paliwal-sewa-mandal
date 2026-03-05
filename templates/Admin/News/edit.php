<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$event_date = !empty($news->event_date) ? date('Y-m-d', strtotime($news->event_date)) : null;
?>
<!-- Modal with Add Family Member Form STARTS -->

<?php 
echo $this->Form->create($news,['id'=>'eventform', 'name'=>'eventform', 'enctype'=>"multipart/form-data", 'data-validation' => 'news']); ?>

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php echo $this->Form->input('event_date',['type'=>'date', 'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Event Date * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"event_date",'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Event Date *", 'value'=>$event_date ?? '']);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php echo $this->Form->input('title',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Title *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Title *", 'id'=>"title"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>
  </div>

                  

  <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
        <?php echo $this->Form->input('description',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"Description",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Description *", 'id'=>"description"]);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>

  </div>

       

  <div class="modal-footer mt-5">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-primary">Save</button>
  </div>

<?php echo $this->Form->end(); ?>


