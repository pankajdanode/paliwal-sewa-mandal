<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();


?>

<style>
    .custom-file-label {
      display: inline-block;
      margin-top: 5px;
      font-weight: 500;
    }

    .form-control.file-sm {
      padding: 0.25rem 0.5rem;
      height: calc(1.5em + 0.5rem + 2px);
      font-size: 0.875rem;
    }
  </style>

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">Upload Files To Minio</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Upload Files To Minio</h2>
        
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
 	
 	            <?php echo $this->Form->create(null,['id'=>'scholarshipform','class'=>'needs-validation', 'name'=>'scholarshipform', 'enctype'=>"multipart/form-data", 'novalidate'=>'novalidate']);?>


                <div class="row mt-3">  
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
                      <input class="form-control form-control-sm" name="photo" multiple accept="image/*" id="photo" type="file" required="true" placeholder="photo *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="photo *" data-bs-original-title="photo *">

                      <div class="invalid-feedback">
                        Upload Files / photo
                      </div>
                     
                      
                    </div> 
                </div>

               <!-- <div class="row mt-3">  
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
                      <input class="form-control form-control-sm" name="documents[]" multiple accept="image/*" id="files" type="file" required="true" placeholder="Upload Files / Documents *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Upload Files / Documents *" data-bs-original-title="Upload Files / Documents *">
                     
                      <div class="invalid-feedback">
                        Upload Files / Documents
                      </div>
                    </div> 
                </div> -->

                <div class="row mt-3 g-3" id="preview"></div>
                <hr />


                <div class="row mt-3">               
                  

                  <div class="text-center">
                    
                    
                    <?php echo $this->Form->button(__('सबमिट करें'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

          https://storage.swashinfotech.com/media-paliwal/uploads/696a08057e864_logo-2.jpeg

            <img src="https://storage.swashinfotech.com/media-paliwal/uploads/696a08057e864_logo-2.jpeg">
        </div>

      </div>
</section><!-- /Contact Section -->







<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->



<?php echo $this->Html->script('/js/scholarship.js'); ?>




