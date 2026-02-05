<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); 
//print_r($marital_statuses); exit; 
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;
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
                      '/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Parichay Patras - Family Heads List</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFamilyHeadModal">
            <i class="bi bi-plus"></i>  Add Family Head
          </button>
          <?php //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-plus"></i> Add','parichay-online-registration', ['class' => 'btn btn-sm btn-primary', 'target'=>'_blank'])); ?> &nbsp;

          <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'xlsx'], ['class' => 'btn btn-sm btn-success ms-2'])) ?>

        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section class="section">

    <!-- Section Title -->
    <!--<div class="container section-title" data-aos="fade-up">
      <h2>Members List</h2>
       
    </div>  -->
    <!-- End Section Title -->
       

    <div class="container" data-aos="fade-up" data-aos-delay="100">     
      
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <!-- Search Form -->
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-2 mb-3']) ?>
          <div class="col-auto">
            <?= $this->Form->control('search', [
              'label' => false,
              'value' => $search,
              'class' => 'form-control',
              'placeholder' => 'Search users...'
            ]) ?>
          </div>
          <div class="col-auto">
            <?php echo htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])); ?>
            <?= $this->Html->link('Reset', ['action' => 'members'], ['class' => 'btn btn-secondary']) ?>
          </div>
         
        <?= $this->Form->end() ?>

        
      <div class="table-responsive">
        <!-- Table -->
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th><?= $this->Paginator->sort('FamilyHeads.id', 'S.N') ?></th>  
              <th><?= $this->Paginator->sort('FamilyHeads.unique_id', 'Member ID') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.full_name', 'Full Name') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.email', 'Email') ?></th>
              <th>Contact
                <?php // echo $this->Paginator->sort('email'); ?>
              </th>
                      
              <th><?= $this->Paginator->sort('Users.created') ?></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($familyheads->count()): ?>
            <?php foreach ($familyheads as $familyhead): 
              $familyHeadID = $familyhead->id;
              $view = htmlspecialchars_decode($this->Html->link('<i class="bi bi-search"></i>', ['action' => 'view_family', $familyHeadID], ['class' => 'btn btn-sm btn-info']));
              $edit ='';
              //$edit = htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', ['action' => 'edit', $userID], ['class' => 'btn btn-sm btn-warning'])); 
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick'=>'confirmdelete('.$familyHeadID.');']));
             
            ?>
            <tr>
              <td><?= h($familyhead->id) ?></td>
              <td><?php echo htmlspecialchars_decode($this->Html->link($familyhead->unique_id, ['action' => 'view_family', $familyHeadID], ['class' => 'btn btn-sm btn-primary'])); ?></td>
              <td><?php echo htmlspecialchars_decode($this->Html->link($familyhead->full_name, ['action' => 'view_family', $familyHeadID], ['class' => ''])); ?> </td>
              <td><?= h($familyhead->email) ?></td>
              <td><?= h($familyhead->mobile ?? '') ?></td>
                              
              <td><?= $familyhead->created->format('d-M-Y H:i') ?></td>
              <td>
                <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$delete;?> 
              </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
              <td colspan="7" class="text-center">No records found.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
        <!-- Pagination -->
        <div class="d-flex justify-content-between">
          <div>
            <?= $this->Paginator->counter('{{current}} of {{count}}') ?>
          </div>
          <ul class="pagination">
            <?= $this->Paginator->first('<< First', ['class' => 'page-item']) ?>
            <?= $this->Paginator->prev('< Prev', ['class' => 'page-item']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-item']) ?>
            <?= $this->Paginator->next('Next >', ['class' => 'page-item']) ?>
            <?= $this->Paginator->last('Last >>', ['class' => 'page-item']) ?>
          </ul>
        </div>
    </div>
      

</section>





<div class="modal fade" id="addFamilyHeadModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addFamilyHeadForm" data-url="<?= $this->Url->build('/admin/users/add-family-head') ?>">
        <div class="modal-header">
          <h5>Add Family Head</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="row mb-3">
            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार प्रमुख का नाम*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"full_name", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार प्रमुख का नाम*"]);?>
                <div class="invalid-feedback"></div>

              </div>
            
          </div>

          <div class="row mb-3">
            
              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"email", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"ई-मेल*"]);?>
                  <div class="invalid-feedback"></div>

                </div>
              </div>

              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-phone"></i></span>
                  <?php echo $this->Form->input('mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'maxlength'=>100, 'id'=>"mobile", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर*"]);?>
                  <div class="invalid-feedback"></div>
                </div> 
              </div>
            
          </div>

          <div class="row mb-3">

            <div class="col-md-6 form-group">
                <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('user_detail.gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"आप कौन हैं",'required'=>true, 'value'=>$userData['user_detail']['gender'] ?? ''));  ?>
                      <div class="invalid-feedback">
                        आप कौन हैं.
                      </div>

                  </div>
              </div>

              <div class="col-md-6 form-group">
                  <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('user_detail.dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"user_dateofbirth"]);?>
                      <div class="invalid-feedback">जन्म तिथि.</div>
                  </div>
                
              </div>
                       
          </div>

          <div class="row mt-3">


                  <div class="col-md-6 form-group">
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <?php echo $this->Form->input('user_detail.age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age" ]);?>
                        <div class="invalid-feedback">आयु.</div>
                      </div>   
                    
                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                      <?php echo $this->Form->input('user_detail.blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"blood_group"));  ?>
                      <div class="invalid-feedback"> रक्त समूह. </div>

                    </div>    
                  
                  </div>


          </div>


          <div class="row mt-3">


            <div class="col-md-6 form-group">

              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->input('user_detail.gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','id'=>'Gotra','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"गोत्र",'required'=>true, 'value'=>$userData['user_detail']['gotra'] ?? ''));
                      ?>
                      <div class="invalid-feedback">गोत्र.</div>
              </div>
                      
                    
            </div>

            <div class="col-md-6 form-group">

              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      echo $this->Form->input('user_detail.upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>[],'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"उपजाती",'required'=>true, 'value'=>$userData['user_detail']['upjati'] ?? ''));
                      ?>
                      <div class="invalid-feedback">उपजाती</div>

              </div>
                       
                  
            </div>


          </div>


          <div class="row mt-3">
             <div class="col-md-12 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['marwad_gaon'] ?? '']);?>
                      <div class="invalid-feedback">राजस्थान  का  मूल गाव, पता </div>

                    </div>

              </div>

          </div>

          <div class="row mt-3">
                  <h5>पूर्ण डाक पता </h5>
          </div>

          <div class="row mt-3">


            <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>true, 'value'=>$userData['user_detail']['state'] ?? ''));  ?>                     
                      <div class="invalid-feedback">राज्य</div>

                    </div>

                  </div>

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जिला*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['district'] ?? '']);?>
                      <div class="invalid-feedback">जिला</div>
                    </div>
                  </div>


          </div>

                
          <div class="row mt-3">

                  

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"तहसील / तालुका / प्रखंड",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['sub_district'] ?? '']);?>
                      <div class="invalid-feedback">तहसील / तालुका / प्रखंड</div>

                    </div>

                  </div>

                 

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिन कोड (डाक-कोड)*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['pincode'] ?? '']);?>
                      <div class="invalid-feedback">पिन कोड (डाक-कोड) </div>

                    </div>

                  </div>
                  


          </div>

          <div class="row mt-3">

            <div class="col-md-12 form-group">
              <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूर्ण डाक पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$userData['user_detail']['address'] ?? '', 'id'=>"mainAddress"]);?>
                      <div class="invalid-feedback">पूर्ण डाक पता</div>

              </div>
            </div>

          </div>

          <div class="row mt-3">
          
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('user_detail.education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"education"]);?>
                      <div class="invalid-feedback">शिक्षा.</div>

                    </div>
                  </div>
                
              
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('user_detail.employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"employment" ]);?>
                      <div class="invalid-feedback">रोज़गार / व्यवसाय विवरण.</div>

                    </div>
                  </div>
                
          </div>

                <div class="row mt-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                    <?php echo $this->Form->input('user_detail.aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"aboutme", 'style'=>"min-height: 80px !important;"]);?>
                  
                  </div>          
                </div>





          
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
          <button type="submit" class="btn btn-primary">सबमिट करें</button>
        </div>

        
      </form>
    </div>
  </div>
</div>

<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">
const upjatis = <?php echo json_encode($upjatisHindi);?>;
const marital_titles = <?php echo json_encode($marital_titles);?>;
</script>

<!-- Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<!-- JustValidate -->
<script src="https://cdn.jsdelivr.net/npm/just-validate@latest/dist/just-validate.production.min.js"></script>

<script type="text/javascript">
   
  (() => {
    'use strict';   
    
    const validation = new JustValidate('#addFamilyHeadForm', {
      errorFieldCssClass: 'is-invalid',
      successFieldCssClass: 'is-valid',
      errorLabelCssClass: 'text-danger',
    });


    validation
      .addField('#full_name', [
        { rule: 'required', errorMessage: 'Enter परिवार प्रमुख का नाम' }
      ])
      .addField('#email', [
        { rule: 'required', errorMessage: 'Enter ई-मेल' },
        { rule: 'email', errorMessage: 'Enter valid ई-मेल.' }
      ])
      .addField('#mobile', [
        { rule: 'required', errorMessage: 'Enter मोबाईल नंबर.' }
      ])
      .onSuccess((event) => {
        submitAddForm(event.target);
    });

    function submitAddForm(form){
        const url = form.dataset.url;
        const data = new FormData(form);

        axios.post(url, data)
          .then(res => {
            //Swal.fire('Success', res.data.message, 'success');
            
            form.reset();
            bootstrap.Modal.getInstance(
              document.getElementById('addFamilyHeadModal')
            ).hide();

            Swal.fire({
              title: 'Success',
              text: res.data.message,
              icon: 'success',
              confirmButtonText: 'OK'
            }).then(() => {
              window.location.href = "/admin/users/families"; // 👈 your listing page
            });

          })
          .catch(err => {
            Swal.fire('Error', err.response.data.message, 'error');
          });
    }

      
  

  })();

function confirmdelete(userID) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'Delete this member? This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `/admin/users/delete/`+userID;
      //const form = document.getElementById('delete-form-' + userID);
      //if (form) form.submit();
    }
  });
}

</script>

<?php echo $this->Html->script('/js/addfamilyhead.js'); ?>

