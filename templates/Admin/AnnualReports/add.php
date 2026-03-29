<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
?>
<!-- Modal with Add Family Member Form STARTS -->

<?php 
echo $this->Form->create($annualReports,['id'=>'eventform', 'name'=>'eventform', 'enctype'=>"multipart/form-data", 'data-validation' => 'news']); ?>

  <!-- <div class="row mt-3">
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php //echo $this->Form->input('event_date',['type'=>'date', 'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Event Date * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"event_date",'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Event Date *", 'value'=>$annualReports['dob'] ?? '']);?>
        <div class="invalid-feedback"></div>

      </div>
    </div>
  </div> -->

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
        <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
        <?php echo $this->Form->input('fin_year',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Financial Year *",'escape' => false,'label'=>false,'required'=>true,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"left", 'title'=>"Financial Year *", 'id'=>"fin_year"]);?>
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

  <div class="row">

      <div class="col-12 mb-3">

          <div class="border rounded p-4 text-center" data-dropzone style="cursor:pointer">

              <!-- <i class="bi bi-cloud-upload fs-1"></i>

              <p class="mb-1">Drag & Drop Images</p>

              <small class="text-muted">
                  or click to select files
              </small>
              <input type="file" required name="files[]" id="files" accept="image/*" data-init="galleryUploader" class="form-control mt-3"> -->

              <input type="file" required name="file" id="file" accept="application/pdf" class="form-control mt-3" data-init="galleryUploader">

              <div class="invalid-feedback"></div>

          </div>

      </div>

  </div>

  <div class="row g-3" id="preview"></div> 

       

  <div class="modal-footer mt-5">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-primary">Save</button>
  </div>

<?php echo $this->Form->end(); ?>


