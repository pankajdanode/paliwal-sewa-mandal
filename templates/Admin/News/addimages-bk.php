<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <ol class="mb-0">
            <li>
              <?= htmlspecialchars_decode(
                  $this->Html->link(
                      '<i class="tm-icon zmdi zmdi-home"></i> Home',
                      '/admin/users/dashboard/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>News & Media - Add Images - <?php echo $news->title; ?> </b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link('<i class="bi bi-arrow-left"></i> Back',['action'=>'view', $news->id],['class' => 'btn btn-sm btn-warning'])); ?>
        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section id="contact" class="contact section">
     

  <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row d-flex justify-content-center align-items-center">
          <div class="col-md-8 col-lg-6">

            <div class="form-wrapper bg-white p-4 shadow rounded" data-aos="fade-up" data-aos-delay="400">
              
            <?php echo $this->Form->create($news,['id'=>'eventform','class'=>'needs-validation', 'name'=>'eventform', 'novalidate'=>'novalidate', 'enctype'=>"multipart/form-data"]);?>
                  
                  <?php echo $this->Form->input('news_id', array('type'=>'hidden', 'value'=>$news->id));  ?>

                  <div class="mb-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-images"></i></span>
                      
                      <input class="form-control form-control-sm" name="files[]" multiple accept="image/*" id="files" type="file" required="true" placeholder="Gallery Images *" required="required" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Gallery Images *" data-bs-original-title="Gallery Images *">
                     
                      <div class="invalid-feedback">
                        Select Gallery Pictures
                      </div>
                      

                    </div>                   

                  </div>

                  <div class="row g-3" id="preview"></div>

                  

                <div class="mt-3">
                  
                  <div class="text-center">
                    <?php echo $this->Form->button(__('Submit'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              
              <!-- </form> -->
              <?php echo $this->Form->end(); ?>

            </div>
          </div>

        </div>

  </div>
      

</section>


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">

  
   
  (() => {
    'use strict';    

    const eventform = document.querySelectorAll('#eventform');
    Array.from(eventform).forEach(form => {
      form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          // Bootstrap validation class
          form.classList.add('was-validated');

          // Find the first invalid field
          const firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) {
            // Scroll to the first invalid element smoothly
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Optional: highlight the field (visually if needed)
            firstInvalid.focus({ preventScroll: true }); // focus but don't scroll again
          }

          // Show SweetAlert in Hindi
          Swal.fire({
            icon: 'error',
            title: 'Enter all required fields.',
            text: 'To submmit a form make sure all necessary fields.',
            confirmButtonText: 'OK',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          

          Swal.fire({
            title: 'Are you Sure ?',
            text: 'You want submit this form details?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes!',
            cancelButtonText: 'Cancel',
            customClass: {
              confirmButton: 'btn btn-success me-2',
              cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {              
              form.submit();
              //window.location.href = `/users/clear-parichay-patra/`;

              //return;
            }
          });
        }

        form.classList.add('was-validated');
      }, false);
    });


    let storedFiles = [];
    const fileInput = document.getElementById('files');
    const preview = document.getElementById('preview');

    fileInput.addEventListener('change', function () {
        storedFiles = [...storedFiles, ...Array.from(this.files)];

        // Remove duplicates
        storedFiles = storedFiles.filter(
            (file, index, self) =>
                index === self.findIndex(f => f.name === file.name && f.size === file.size)
        );

        updateInputFiles();
        renderPreviews();
    });

    function updateInputFiles() {
        const dt = new DataTransfer();
        storedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function renderPreviews() {
        preview.innerHTML = '';

        storedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = e => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3';

                col.innerHTML = `
                    <div class="card shadow-sm">
                        <img src="${e.target.result}" class="card-img-top img-thumbnail"
                            style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 text-center">
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger remove-btn"
                                    data-index="${index}">
                                Remove
                            </a> 
                        </div>
                    </div>
                `;

                preview.appendChild(col);

                col.querySelector('.remove-btn').addEventListener('click', () => {
                    removeFile(index);
                });
            };

            reader.readAsDataURL(file);
        });
    }

    function removeFile(index) {
        storedFiles.splice(index, 1);
        updateInputFiles();
        renderPreviews();
    }

  })();



</script>

