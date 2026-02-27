<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Documents']) && !empty($scholarshipData['Documents'])){
  $documents = $scholarshipData['Documents']; //print_r($documents); //exit;  
}



?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($scholarship, ['id'=>'documentsForm', 'name'=>'documentsForm', 'data-validation' => 'scholarship-documents']); ?>

        <div class="row mt-3">  
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
            <input class="form-control form-control-sm" name="documents[]" multiple accept="image/*" id="files" type="file" required="true" placeholder="Upload Files / Documents *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Upload Files / Documents *" data-bs-original-title="Upload Files / Documents *">
                     
            <div class="invalid-feedback">
            </div>

            <div class="valid-feedback">
              Looks good!
            </div>

          </div> 
        </div>

        <div class="row mt-3 g-3" id="preview"></div>
        <hr />
            
       

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
