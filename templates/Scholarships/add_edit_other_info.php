<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Other']) && !empty($scholarshipData['Other'])){
  $otherInfo = $scholarshipData['Other']; //print_r($otherInfo); //exit;  
}


?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($scholarship, ['id'=>'otherInfoForm', 'name'=>'otherInfoForm', 'data-validation' => 'scholarship-other-info']); ?>

          <h5>संपर्क विवरण (Contact Details) </h5>

          <div class="row mb-3">
            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('student_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा पता (Full Address):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$otherInfo['student_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा पता ", 'id'=>'student_address']);?>
                <div class="invalid-feedback"></div>

              </div>
            
          </div>

          <div class="row mb-3 g-2">

              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                 <?php echo $this->Form->input('email',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'required'=>true, 'value'=>$otherInfo['email'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"ई-मेल", 'id'=>'email']);?>
                  <div class="invalid-feedback"></div>

                </div>
              </div>

              <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                 <?php echo $this->Form->input('mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$otherInfo['mobile'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर", 'id'=>'mobile']);?>
                  <div class="invalid-feedback"></div>

                </div>
              </div>
            
          </div>

          

          <h5>परिवारिक विवरण (Family Details)</h5>

          <div class="row mt-3">

            <div class="col-md-12 form-group">
                <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('income_source',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिता / माता का पेशा (Occupation):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$otherInfo['income_source'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पिता / माता का पेशा", 'id'=>'income_source']);?>
                      <div class="invalid-feedback"></div>

                  </div>
              </div>

              
                       
          </div>

          
          <div class="row mt-3 g-2">

            <div class="col-md-6 form-group">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <?php echo $this->Form->input('annual_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वार्षिक पारिवारिक आय (Annual Family Income):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$otherInfo['annual_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वार्षिक पारिवारिक आय", 'id'=>'annual_income']);?>
                  <div class="invalid-feedback"></div>
                </div>
                
            </div>

            <div class="col-md-6 form-group">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('other_family_members_income',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार के अन्य व्यक्तीयो कि आय (Other Family Members Income)",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'value'=>$otherInfo['other_family_members_income'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार के अन्य व्यक्तीयो कि आय", 'id'=>'other_family_members_income']);?>
                <div class="invalid-feedback"></div>
              </div>               
                    
            </div>

          </div>

          <h5 class="mt-3">बैंक विवरण (Bank Details)</h5>


          <div class="row mt-3 g-2">
             <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता धारक का नाम (Account Holder Name):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_name", 'value'=>$otherInfo['bank_account_name'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता धारक का नाम "]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>
                
              
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"बैंक का नाम (Bank Name) ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_name", 'value'=>$otherInfo['bank_name'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"बैंक का नाम (Bank Name)"]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>

          </div>

          <div class="row mt-3 g-2">
             <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_account_number',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"खाता संख्या (Account Number): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_account_number", 'value'=>$otherInfo['bank_account_number'] ?? '' ,'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"खाता संख्या "]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>
                
              
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_ifsc_code',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"IFSC कोड (IFSC Code):",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_ifsc_code", 'value'=>$otherInfo['bank_ifsc_code'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"IFSC कोड (IFSC Code)"]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>

          </div>

          <div class="row mt-3 mb-5">
             <div class="col-md-12 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('bank_branch_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शाखा का नाम (Branch Name): ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"bank_branch_address", 'value'=>$otherInfo['bank_branch_address'] ?? '','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"शाखा का नाम, पता " ]);?>
                      <div class="invalid-feedback"></div>

                    </div>
                  </div>

          </div>

          

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
