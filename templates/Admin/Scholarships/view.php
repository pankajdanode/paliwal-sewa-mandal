<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
//print_r($scholarship); //exit;
$dob = date("d-m-Y", strtotime($scholarship->date_of_birth));

?>

<div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  आवेदक की व्यक्तिगत जानकारी , संपर्क विवरण, परिवारिक विवरण, बैंक विवरण 
                  </button>
                </h4>
                

                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h5>आवेदक की व्यक्तिगत जानकारी (Personal Details)</h5>
                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">पूरा नाम : </span>
                            <span class="fw-semibold"><?= h($scholarship->student_name ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">पिता / माता का नाम : </span>
                            <span class="fw-semibold"><?= h($scholarship->parents_name ?? ''); ?></span>
                          </div>

                          <!-- Row 2 -->
                          <div class="col-md-6">
                            <span class="text-muted">लिंग:</span>
                            <span class="fw-semibold"><?= h($scholarship->gender ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="badge bg-info text-dark"><?= h($dob ?? ''); ?></span>
                          </div>

                          
                          
                          <div class="col-md-6">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?= h($scholarship->age ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?= h($scholarship->blood_group ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?= h($scholarship->gotra ?? ''); ?></span>
                          </div>

                          
                          <div class="col-md-6">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?= h($scholarship->upjati ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">मूल गांव:</span>
                            <span class="fw-semibold"><?= h($scholarship->marwad_gaon ?? ''); ?></span>
                          </div>

                        </div>

                      </div>
                    </div>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">संपर्क विवरण (Contact Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-12">
                            <span class="text-muted">पूरा पता : </span>
                            <span class="fw-semibold"><?= h($scholarship->student_address ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">ई-मेल : </span>
                            <span class="fw-semibold"><?= h($scholarship->email ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">मोबाईल नंबर : </span>
                            <span class="fw-semibold"><?= h($scholarship->mobile ?? ''); ?></span>
                          </div>
                         

                        </div>

                      </div>
                    </div>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">परिवारिक विवरण (Family Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">पिता / माता का पेशा : </span>
                            <span class="fw-semibold"><?= h($scholarship->income_source ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">वार्षिक पारिवारिक आय : </span>
                            <span class="fw-semibold"><?= h($scholarship->annual_income ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">परिवार के अन्य व्यक्तीयो कि आय : </span>
                            <span class="fw-semibold"><?= h($scholarship->other_family_members_income ?? ''); ?></span>
                          </div>
                         

                        </div>

                      </div>
                    </div>


                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <h6 class="mt-3">बैंक विवरण (Bank Details) </h6>
                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">खाता धारक का नाम : </span>
                            <span class="fw-semibold"><?= h($scholarship->bank_account_name ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">बैंक का नाम (Bank Name) : </span>
                            <span class="fw-semibold"><?= h($scholarship->bank_name ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">खाता संख्या : </span>
                            <span class="fw-semibold"><?= h($scholarship->bank_account_number ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">IFSC कोड (IFSC Code) : </span>
                            <span class="fw-semibold"><?= h($scholarship->bank_ifsc_code ?? ''); ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">शाखा का नाम, पता  : </span>
                            <span class="fw-semibold"><?= h($scholarship->bank_branch_address ?? ''); ?></span>
                          </div>
                          

                        </div>

                      </div>
                    </div>

                  </div>
                  
                </div>
                
              </div>
              
            </div>

            
          </div>
</div>

<div class="row mt-3">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                  शैक्षणिक विवरण (Educational Details) 
                  </button>
                </h4>
                <?php if(isset($scholarship->scholarship_educations) && !empty($scholarship->scholarship_educations)){
                
                ?>
                <input type="hidden" id="educationsSubmitted" value="true">
                <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php 
                  
                    //print_r($educations);
                    $i=1; 

                    foreach ($scholarship->scholarship_educations as $key=>$edu){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditEducations', $key]),
                          'data-title' => 'अपडेट शैक्षणिक विवरण (Educational Details)',
                          'data-form' => 'familyMember',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteEducations', $key]), 'data-title'=>"शैक्षणिक विवरण हटाएँ", 'data-text'=>"यह रिकॉर्ड स्थायी रूप से हटा दिया जाएगा ।", 'data-confirmbuttontext'=>"हाँ, इसे हटा दें !", 'data-cancelbuttontext'=>"रद्द करें ।"]));

                      //$dob = date("d-m-Y", strtotime($edu['dob']));

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">शिक्षा स्तर (Class / Course):</span>
                            <span class="fw-semibold"><?php echo $edu['education_level'] ?? '';?></span>
                          </div>

                          <div class="col-md-6">
                            <span class="text-muted">परीक्षा का नाम(Course Name):</span>
                            <span class="fw-semibold"><?php echo $edu['course_name'] ?? '';?></span>
                          </div>                                                   
                          
                          <div class="col-md-6">
                            <span class="text-muted">अध्ययन पद्धति(Study Mode):</span>
                            <span class="fw-semibold"><?php echo $edu['study_mode'] ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">उत्तीर्ण वर्ष (Pasing Year):</span>
                            <span class="badge bg-danger"><?php echo $edu['pasing_year'] ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">सेमेस्टर (Semester) चुने:</span>
                            <span class="fw-semibold"><?php echo $edu['semester'] ?? '';?></span>
                          </div>
                          <!-- Row 5 -->
                          <div class="col-md-6">
                            <span class="text-muted">परीक्षा में प्राप्त अंक (% / CGPA):</span>
                            <span class="fw-semibold"><?php echo $edu['marks_percentage'] ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">बोर्ड / विश्वविद्यालय का नाम:</span>
                            <span class="fw-semibold"><?php echo $edu['board_university_name'] ?? '';?></span>
                          </div>

                          <div class="col-md-6">
                            <span class="text-muted">स्कूल/कॉलेज का पता:</span>
                            <span class="fw-semibold"><?php echo trim($edu['school_college_name']) ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <?php //echo $edit.' &nbsp;'.$delete; ?>
                          </div>

                          

                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
                          }
                       
                    ?>

                  </div>
                  
                </div>
                

                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php /* echo $this->Html->link(
                    '<i class="bi bi-person"></i> शैक्षणिक विवरण (Educational Details) जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-success ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditEducations']),
                        'data-title' => 'शैक्षणिक विवरण (Educational Details)',
                        'data-form' => 'familyMember',
                        'escape' => false
                    ]
                ); */ ?> 
                
              </div>

          </div>

          

</div>


<div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseOne">
                  सिफारिशकर्ता विवरण (Recommended By Details) 
                  </button>
                </h4>
                <?php if(isset($scholarship->scholarship_recommendations) && !empty($scholarship->scholarship_recommendations)){
                
                ?>
                <input type="hidden" id="recommendedSubmitted" value="true">
                <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                
                <div class="accordion-body">

                    <?php                   
                    //print_r($familyMembersData);
                    $i=1; 

                    foreach ($scholarship->scholarship_recommendations as $key=>$rcm){
                       
                      $edit = $this->Html->link(
                        '<i class="bi bi-pencil"></i>',
                        'javascript:void(0)',
                        [
                          'class' => 'btn btn-xs btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'addEditRecommended', $key]),
                          'data-title' => 'अपडेट सिफारिशकर्ता विवरण (Recommended By Details) - '.$rcm['name'],
                          'data-form' => 'recommendedForm',
                          'escape' => false
                        ]
                      );

                      $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-xs btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteRecommended', $key]), 'data-title'=>"सिफारिशकर्ता विवरण हटाएँ", 'data-text'=>"यह रिकॉर्ड स्थायी रूप से हटा दिया जाएगा ।", 'data-confirmbuttontext'=>"हाँ, इसे हटा दें !", 'data-cancelbuttontext'=>"रद्द करें ।"]));

                      

                    ?>

                    <div class="card border-0 shadow-lg small mb-3">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का नाम:</span>
                            <span class="fw-semibold"><?php echo $rcm['name'] ?? '';?></span>
                          </div>

                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का मोबाईल नंबर:</span>
                            <span class="fw-semibold"><?php echo $rcm['mobile_number'] ?? '';?></span>
                          </div>                                                   
                          <!-- Row 3 -->
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का ई-मेल:</span>
                            <span class="fw-semibold"><?php echo $rcm['email'] ?? '';?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">सिफारिशकर्ता का पता:</span>
                            <span class="fw-semibold"><?php echo $rcm['address'] ?? '';?></span>
                          </div>
                          
                          
                          <div class="col-md-3">
                            <span class="fw-semibold"><?php //echo $edit.'&nbsp;'.$delete;?></span>
                          </div>

                          
                        </div>

                      </div>
                    </div>
                    <?php 
                          $i++;
                          }
                        
                    ?>

                  </div>
                  
                </div>
                <?php }?>
              </div>
              
            </div>

            
          </div>

          <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php /* echo $this->Html->link(
                    '<i class="bi bi-person"></i> सिफारिशकर्ता विवरण (Recommended By Details) जोड़ें',
                    'javascript:void(0)',
                    [
                        'class' => 'btn btn-lg btn-primary ajax-modal',
                        'data-url' => $this->Url->build(['action' => 'addEditRecommended']),
                        'data-title' => 'सिफारिशकर्ता विवरण (Recommended By Details)',
                        'data-form' => 'recommendedForm',
                        'escape' => false
                    ]
                );*/ ?> 
                
              </div>

          </div>

          

</div>


<div class="row">
          <div class="col-lg-12">
            
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseOne">
                  दस्तावेज़ों की सूची (List of Required Documents) 
                  </button>
                </h4>
                
                  <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body small">


                      <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                          <thead>
                            <tr>
                              <th>#</th>
                              <th>File Name</th>
                              <th>Original File Name</th>
                              <th>Type</th>
                              <th>Size (MB)</th>
                              <th>Actions</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php 
                            if (!empty($scholarship->scholarship_documents)): 
                              $i=0; 
                              foreach ($scholarship->scholarship_documents as $doc): 
                                $i++; 
                            ?>
                              <tr>
                                <td><?= $i ?></td>
                                <td>
                                  <a href="<?php echo trim($doc->public_url); ?>" target="_blank">
                                    <?php 
                                    $headers = get_headers($doc->public_url, 1);
                                    $contentType = $headers["Content-Type"] ?? '';
                                    if ($contentType == 'application/pdf') {
                                        echo '<i class="bi bi-file-pdf text-danger"></i> '.$doc->original_file_name;
                                    }else{
                                    ?>
                                    <img src="<?php echo trim($doc->public_url); ?>" height="100px" width="">
                                    <?php }?>
                                  </a>
                                </td>
                                <td><?php echo $doc->original_file_name; ?></td>
                                <td><?php echo $doc->file_type ?? ''; ?></td>
                                <td><?php echo number_format(((float)($doc->file_size ?? 0)) / (1024*1024), 2) ?> MB</td>
                                <td>
                                  <?php echo $this->Html->link('<i class="bi bi-box-arrow-up-right"></i>', trim($doc->public_url), ['escape' => false, 'class' => 'btn btn-sm btn-info', 'target' => '_blank']); ?>
                                  &nbsp;
                                  <!-- <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="confirmDeleteDocument(<?php // $doc->scholarship_id; ?>, <?php //echo $doc->id; ?>);"><i class="bi bi-trash"></i></a> -->
                                  
                                </td>
                              </tr>
                            <?php endforeach; else: ?>
                              <tr><td colspan="5" class="text-center">No documents uploaded.</td></tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>
                    
                    
                  </div>
                </div>

                
              </div>
              
            </div>

            
          </div>

          <!-- <div class="col-lg-12">
              <div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-center">
                <?php //echo $this->Html->link('<i class="bi bi-person"></i> दस्तावेज़ों की सूची (List of Required Documents) जोड़ें', 'javascript:void(0)', [ 'class' => 'btn btn-lg btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'addEditDocuments']), 'data-title' => 'दस्तावेज़ों की सूची (List of Required Documents)', 'data-form' => 'familyMember', 'escape' => false ] ); ?>
                
              </div>

          </div> -->

</div>

<!-- Modal with Add Family Member Form END -->






