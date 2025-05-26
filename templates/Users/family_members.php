<?php 
$session = $this->getRequest()->getSession();
$userData = $session->read('UserRegistrationData'); //print_r($userData); //exit;
$familyMembersData = $session->read('FamilyMembersData'); //print_r($familyMembersData); //exit;

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
            <li class="current">Parichay Patra -  <b class="text-danger"> <?php echo $userData['user_detail']['full_name'] ?? '';?> </b> - Family Members</li>
            <li class="current"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ Add Family Members</button> </li>
          </ol>

          <!-- <div class="d-flex">
            <div class="ms-auto"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ Add Family Members</button> </div>
          </div> -->

        </div>
      </nav>
    </div><!-- End Page Title -->

<!-- Team Section -->
<section id="team" class="team section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row mt-2">                  
            <div class="text-center">
              <?php echo htmlspecialchars_decode((string)$this->Flash->render()); ?> 
            </div>
          </div> <br>

        <?php 
          if(!empty($familyMembersData)){              
        ?>

        <div class="row g-5">    
          <?php foreach($familyMembersData as $key => $row){ ?>      

          <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                
                <?php 
                $profilePic = (isset($row['profile_picture']) && $row['profile_picture'] !='') ? '/uploads/temp/'.$row['profile_picture'] : '/img/nophoto.jpg';
                echo htmlspecialchars_decode($this->Html->image($profilePic, array('class'=>'img-fluid', 'alt' => $row['full_name'], 'title' => $row['full_name'], 'height'=>"", 'width'=>"")));?>
                <div class="team-overlay">
                  <p>
                    <?php echo '<b>Marital Status : </b>'.$row['marital_status'];?>, <br>
                    <?php 
                    $dob = $this->Time->format($row['dob'], 'Y-MM-d');
                    echo '<b>Birth Date : </b>'.date('l, d F Y',strtotime($dob));?>,<br> 
                    <?php echo '<b>Education : </b>'.$row['education'];?>,<br>
                    <?php echo '<b>Employment : </b>'.$row['employment'];?>,<br> 
                    <?php echo '<b>Blood Group : </b>'.$row['blood_group'];?>,<br> 
                  </p>
                  

                  <div class="team-social">
                    <a href="javascript:void(0);"><i class="bi bi-facebook"></i></a>
                    <a href="javascript:void(0);"><i class="bi bi-instagram"></i></a>
                    <!-- <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a> -->
                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#addPhotoModal" data-family-key="<?php echo $key; ?>" data-family-full-name="<?php echo $row['full_name']; ?>" title="Upload Photo"><i class="bi bi-person-circle"></i></a>
                    <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $key;?>)" data-family-key="<?php echo $key; ?>" title="Delete"><i class="bi bi-trash"></i></a>
                    <!-- <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#editFamilyMemberModal" data-edit-key="<?php //echo $key; ?>" data-edit-full-name="<?php //echo htmlspecialchars($row['full_name']); ?>" title="Edit"><i class="bi bi-pencil-square"></i></a> -->
                    
                  </div>
                </div> 
              </div>
              <div class="team-content">
                <h4><?php echo $row['full_name'];?> </h4>
                <span class="position"><?php echo $row['reletion_with_family_head'];?></span> 
                <span class="position"><?php echo $row['age'].' Years Old';?></span> <br>
               
              </div>
            </div>
          </div>
          <?php } ?>
          

        
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="100">
 	
 	            <?php //echo $this->Form->create($user,['id'=>'registerform','class'=>'', 'name'=>'registerform']);?>

                <div class="row mt-3">                  
                  <div class="text-center">                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Back','/parichay-online-registration',['title'=>'Back To Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float'])); ?> &nbsp; &nbsp;
                    <?php //echo $this->Form->button(__('Submit'),['class'=>'btn  btn-lg  btn-primary btn-float']); ?>

                    <a href="javascript:void(0);" onclick="confirmFinalSubmit(<?php echo $key;?>)" class="btn  btn-lg  btn-primary btn-float" title="Delete">Submit</a>

                  </div>

                </div>

              <!-- </form> -->
              <?php //echo $this->Form->end(); ?>
            </div>
          </div>

        </div>
       
      <?php }else{ ?>

      <div class="row">
          <div class="col-lg-12">
          <div class="text-center">
            <h3 class="text-danger">No family members added. </h3> 
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ Add Family Members</button>
          </div>
        </div>
      </div>

      <?php }?>

        
        
        
      </div>

</section><!-- /Team Section -->



<!-- Modal with Add Family Member Form STARTS -->
<div class="modal fade" id="addFamilyMemberModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <!-- <form class="modal-content needs-validation" novalidate> -->
    <?php echo $this->Form->create(null,['url' => ['action' => 'addFamilyMember'],'type'=>'file','id'=>'addfamilyform','class'=>'modal-content needs-validation', 'name'=>'addfamilyform','novalidate'=>'novalidate']);?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Add Family Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Full Name*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
              <div class="invalid-feedback">
                Please provide a Full Name.
              </div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('reletion_with_family_head',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Reletion With Family Head*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter a Reletion With Family Head.</div> 
              

            </div>
          
        </div>

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Male'=>'Male', 'Female'=>'Female'),'empty'=>'Select Gender','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true));  ?>
                <div class="invalid-feedback"> Select Gender. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Age*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
                <div class="invalid-feedback">Enter a age.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Date Of Birth * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth"]);?>
                <div class="invalid-feedback">Select Birth Date.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('A+'=>'A+', 'A−'=>'A−', 'B+'=>'B+', 'B−'=>'B−', 'AB+'=>'AB+', 'AB−'=>'AB−', 'O+'=>'O+', 'O−'=>'O−'),'empty'=>'Select Blood Group','id'=>'BloodGroup','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true));  ?>
                  <div class="invalid-feedback"> Select Blood Group. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Higher Education*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter a Higher education.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Employment / Business Details * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter Employment / Business Details.</div>

            </div>
          
        </div>


        <div class="row mb-3">
          
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Married'=>'Married', 'Un-Married'=>'Un-Married'),'empty'=>' -- Select Status * -- ','id'=>'marital_status','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Marital Status",'required'=>true));  ?>
              <div class="invalid-feedback">Please select Marital Status.</div>
              

            </div>
         
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('marital_details',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"If Marrried. Enter Marital Details.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?"]);?>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Present Address*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
              <div class="invalid-feedback">Enter Present Address.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"About Himself / Herself ?",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?"]);?>
              <div class="invalid-feedback">Enter About Himself / Herself.</div>
            </div>          
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal with Add Family Member Form END -->

<!-- Modal with Edit Family Member Form STARTS -->
<!-- <div class="modal fade" id="editFamilyMemberModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    
    <?php //echo $this->Form->create(null,['url' => ['action' => 'editFamilyMember'],'type'=>'file','id'=>'editfamilyform','class'=>'modal-content needs-validation', 'name'=>'editfamilyform','novalidate'=>'novalidate']);?>
    <input type="hidden" name="edit_key" id="editKey">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Update Family Member Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Full Name*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"editFullame" ]);?>
              <div class="invalid-feedback">
                Please provide a Full Name.
              </div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('reletion_with_family_head',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Reletion With Family Head*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter a Reletion With Family Head.</div> 
              

            </div>
          
        </div>

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php //echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Male'=>'Male', 'Female'=>'Female'),'empty'=>'Select Gender','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Gender",'required'=>true));  ?>
                <div class="invalid-feedback"> Select Gender. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php //echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Age*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
                <div class="invalid-feedback">Enter a age.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php //echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Date Of Birth * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth"]);?>
                <div class="invalid-feedback">Select Birth Date.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php //echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('A+'=>'A+', 'A−'=>'A−', 'B+'=>'B+', 'B−'=>'B−', 'AB+'=>'AB+', 'AB−'=>'AB−', 'O+'=>'O+', 'O−'=>'O−'),'empty'=>'Select Blood Group','id'=>'BloodGroup','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true));  ?>
                  <div class="invalid-feedback"> Select Blood Group. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Higher Education*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter a Higher education.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Employment / Business Details * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, ]);?>
              <div class="invalid-feedback">Please enter Employment / Business Details.</div>

            </div>
          
        </div>


        <div class="row mb-3">
          
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>array('Married'=>'Married', 'Un-Married'=>'Un-Married'),'empty'=>' -- Select Status * -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Marital Status",'required'=>true));  ?>
              <div class="invalid-feedback">Please select Marital Status.</div>
              

            </div>
         
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php //echo $this->Form->input('marital_details',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"If Marrried. Enter Marital Details.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?"]);?>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php //echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Present Address*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
              <div class="invalid-feedback">Enter Present Address.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php //echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>3, 'placeholder'=>"About Himself / Herself ?",'escape' => false,'label'=>false,'required'=>true,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?"]);?>
              <div class="invalid-feedback">Enter About Himself / Herself.</div>
            </div>          
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div> -->
<!-- Modal with Edit Family Member Form END -->

<!-- Modal with Add Family Member Photo Form STARTS -->

<div class="modal fade" id="addPhotoModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">    
    <?php echo $this->Form->create(null,['url' => ['action' => 'addFamilyMemberPhoto'],'type'=>'file','id'=>'addphotoform','class'=>'modal-content needs-validation', 'name'=>'addphotoform','novalidate'=>'novalidate']);?>
    <input type="hidden" name="add_photo_key" id="addPhotoKey">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Add Photo - Family Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">        

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->control('profilepic',['type'=>'file','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"Profile Picture * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
              <div class="invalid-feedback">Select Profile Picture.</div>
            </div>          
        </div>


      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal with Add Family Member Photo Form END -->


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script>

  flatpickr("#dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
  });

  (() => {
  'use strict';
  const addfamilyform = document.querySelectorAll('#addfamilyform');

  Array.from(addfamilyform).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      } else {
        // ✅ Allow normal form submission (no event.preventDefault())
        form.classList.add('was-validated');
        return; // Let the form submit normally
      }
      form.classList.add('was-validated');
    }, false);
  });


  
  const addphotoform = document.querySelectorAll('#addphotoform');
  Array.from(addphotoform).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      } else {
        // ✅ Allow normal form submission (no event.preventDefault())
        form.classList.add('was-validated');
        return; // Let the form submit normally
      }
      form.classList.add('was-validated');
    }, false);
  });
  


})();


document.addEventListener('DOMContentLoaded', function () {

    /* Edit Family Member START */ 
    /* const editFamilyMemberModal = document.getElementById('editFamilyMemberModal');
    editFamilyMemberModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;

      // Get data from button
      const editKey = button.getAttribute('data-edit-key'); alert('editKey - '+editKey);
      const editFullName = button.getAttribute('data-edit-full-name'); alert('editFullName - '+editFullName);

      // Set modal input values
      document.getElementById('editKey').value = editKey;
      //document.getElementById('editFullame').value = userName;
    }); */
    /* Edit Family Member END */ 
  
    /* Upload Photo START */ 
    const addPhotoModal = document.getElementById('addPhotoModal');
    addPhotoModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;

      // Get data from button
      const familyKey = button.getAttribute('data-family-key');
      //const userName = button.getAttribute('data-user-name');

      // Set modal input values
      document.getElementById('addPhotoKey').value = familyKey;
      //document.getElementById('modalUserName').value = userName;
    });
    /* Upload Photo END */ 
});

function confirmDelete(keyId) {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure?',
    text: 'You want to delete this family member ! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = `/users/delete-family-member/${keyId}`;
    }
  });
}

function confirmFinalSubmit() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'Are you sure ? ',
    text: 'You want to submit the  parichay patra. ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, Submit it!',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-success me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = `/users/submit-parichay-patra/`;
    }
  });
}

</script>


