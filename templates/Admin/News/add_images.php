<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
?>
<!-- Modal with Add Family Member Form STARTS -->

<?php 
/* echo $this->Form->create($news,[
    'url' => ['controller'=>'News','action'=>'addImages',$news->id],
    'id'=>'newsimagesform',
    'name'=>'newsimagesform',
    'type'=>'file',
    'data-validation' => 'news-images'
]); */
//echo $this->Form->create($news,['id'=>'newsimagesform', 'name'=>'newsimagesform', 'enctype'=>"multipart/form-data", 'data-validation' => 'news-images']); 
echo $this->Form->create($news,['id'=>'eventform', 'name'=>'eventform', 'enctype'=>"multipart/form-data", 'data-validation' => 'news-images']);
?>

  

  <div class="row">

      <div class="col-12 mb-3">

          <div class="border rounded p-4 text-center"
              data-dropzone
              style="cursor:pointer">

              <i class="bi bi-cloud-upload fs-1"></i>

              <p class="mb-1">Drag & Drop Images</p>

              <small class="text-muted">
                  or click to select files
              </small>

              <input
                  type="file" required
                  name="files[]"
                  id="files"
                  multiple
                  accept="image/*"
                  data-init="galleryUploader"
                  class="form-control mt-3">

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


