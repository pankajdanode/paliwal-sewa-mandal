<?php
$session = $this->getRequest()->getSession();
?>

<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <ol class="mb-0">
            <li>
              <?= htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home'])) ?>
            </li>
            <li class="current"><b>Edit Scholarship - <?= h($scholarship->unique_id ?? ('#'.$scholarship->id)) ?></b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-left"></i> Back', ['action'=>'index'], ['class' => 'btn btn-sm btn-warning'])) ?>
        </div>
      </div>
    </div>
  </nav>
</div>

<section id="contact" class="contact section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row d-flex justify-content-center text-center">
      <div class="col-lg-8">
        <?= htmlspecialchars_decode($this->Flash->render() ?? '') ?>
      </div>
    </div>

    <?php if (empty($canEdit)): ?>
      <div class="alert alert-info">Editing of fields and documents is allowed only when status is <strong>Under Review</strong>.</div>
    <?php endif; ?>

    <div class="row d-flex justify-content-center">
      <div class="col-lg-10">

        <div class="form-wrapper bg-white p-4 shadow rounded" data-aos="fade-up" data-aos-delay="400">
          <h5 class="mb-4 text-center">Scholarship Details</h5>
          
          <?= $this->Form->create($scholarship, ['type' => 'file', 'id' => 'schForm', 'class' => 'needs-validation', 'novalidate' => 'novalidate']) ?>
            <!-- Row 1: Unique ID, Email, Mobile -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-hash"></i></span>
                    <?= $this->Form->input('unique_id', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Unique ID', 'readonly' => true, 'data-bs-toggle' => 'tooltip', 'title' => 'Unique ID']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <?= $this->Form->input('email', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Email', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Email']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <?= $this->Form->input('mobile', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Mobile', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Mobile']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 2: Student Name, Address -->
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <?= $this->Form->input('student_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Student Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Student Name']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-house"></i></span>
                    <?= $this->Form->input('student_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Student Address', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Student Address']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 3: City, DOB, Age -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <?= $this->Form->input('city', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'City', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'City']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                    <?= $this->Form->input('date_of_birth', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'type' => 'text', 'class' => 'form-control', 'placeholder' => 'Date of Birth', 'id' => 'dob_date', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Date of Birth']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-123"></i></span>
                    <?= $this->Form->input('age', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Age', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Age']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 4: Gender, Blood Group, Parents Name -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                    <?= $this->Form->input('gender', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Gender', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Gender']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-droplet"></i></span>
                    <?= $this->Form->input('blood_group', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Blood Group', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Blood Group']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-people"></i></span>
                    <?= $this->Form->input('parents_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => "Parent's Name", 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => "Parent's Name"]) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 5: Parents Address, Upjati, Gotra -->
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-house"></i></span>
                    <?= $this->Form->input('parents_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => "Parent's Address", 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => "Parent's Address"]) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                    <?= $this->Form->input('upjati', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Upjati', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Upjati']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                    <?= $this->Form->input('gotra', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Gotra', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Gotra']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 6: Marwad Gaon, Annual Income, Income Source -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo"></i></span>
                    <?= $this->Form->input('marwad_gaon', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Native Place (Rajasthan)', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Native Place']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                    <?= $this->Form->input('annual_income', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Annual Income', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Annual Income']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                    <?= $this->Form->input('income_source', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Occupation (Parent)', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Occupation']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 7: Other Income, Last Exam, Marks -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                    <?= $this->Form->input('other_family_members_income', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Other Family Members Income', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Other Income']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-book"></i></span>
                    <?= $this->Form->input('last_exam_details', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Last Exam Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Last Exam']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-percent"></i></span>
                    <?= $this->Form->input('last_exam_marks_percentage', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Marks (%/CGPA)', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Marks']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 8: Class/Course, College Name, Board -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-bookmark"></i></span>
                    <?= $this->Form->input('present_school_standard', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Current Class/Course', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Current Class']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                    <?= $this->Form->input('present_school_college_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'School/College Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'School/College']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                    <?= $this->Form->input('preset_board_university_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Board/University', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Board/University']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 9: School/College Address -->
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                    <?= $this->Form->input('preset_school_college_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'School/College Address', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'School Address']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 10: Bank Details -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <?= $this->Form->input('bank_account_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Bank Account Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Account Name']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-bank"></i></span>
                    <?= $this->Form->input('bank_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Bank Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Bank Name']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <?= $this->Form->input('bank_branch_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Branch Name & Address', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Branch']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 11: Account Number, IFSC, Principal -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-credit-card"></i></span>
                    <?= $this->Form->input('bank_account_number', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Account Number', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Account Number']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-bank2"></i></span>
                    <?= $this->Form->input('bank_ifsc_code', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'IFSC Code', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'IFSC Code']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                    <?= $this->Form->input('school_college_principle_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Principal Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Principal Name']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 12: Recommender 1 -->
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-check"></i></span>
                    <?= $this->Form->input('recommend_1_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Recommender 1 Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Recommender 1']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <?= $this->Form->input('recommend_1_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Recommender 1 Address', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Recommender 1 Address']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 13: Recommender 2 -->
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-check"></i></span>
                    <?= $this->Form->input('recommend_2_name', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Recommender 2 Name', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Recommender 2']) ?>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <?= $this->Form->input('recommend_2_address', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'class' => 'form-control', 'placeholder' => 'Recommender 2 Address', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Recommender 2 Address']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Row 14: Status -->
            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                    <?= $this->Form->input('status', ['templates' => ['inputContainer' => '{{content}}'], 'label' => false, 'type' => 'select', 'options' => $statusOptions ?? [], 'empty' => false, 'class' => 'form-select', 'disabled' => empty($canEdit), 'data-bs-toggle' => 'tooltip', 'title' => 'Status']) ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Upload Documents -->
            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-file-earmark-arrow-up"></i></span>
                <?php if (!empty($canEdit)): ?>
                  <input type="file" name="new_documents[]" id="new_documents" class="form-control" multiple>
                <?php else: ?>
                  <input type="file" class="form-control" disabled>
                <?php endif; ?>
              </div>
              <div class="form-text">You can select multiple files to upload. Max 2 MB per file.</div>
            </div>

            <!-- Submit Button -->
            <div class="mb-3">
              <div class="text-center">
                <?php if (!empty($canEdit)): ?>
                  <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-login btn-danger btn-float']) ?>
                <?php else: ?>
                  <button class="btn btn-danger btn-float" disabled>Submit</button>
                <?php endif; ?>
              </div>
            </div>

          <?= $this->Form->end() ?>
        </div>

        <!-- <div class="card shadow-sm mt-4">
          <div class="card-header">आवश्यक दस्तावेज़ (Required Documents)</div>
          <div class="card-body">
            <?php 
              /* $presentTitles = [];
              if (!empty($scholarship->scholarship_documents)) {
                foreach ($scholarship->scholarship_documents as $d) {
                  $presentTitles[] = (string)($d->file_title ?? '');
                }
              }*/
            ?>
            <ul class="list-group">
              <?php /* if (!empty($docCategories)):
                foreach ($docCategories as $cat):
                  $hasIt = in_array($cat, $presentTitles, true); */
              ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <span><?php // echo $cat; ?></span>
                  <?php //if ($hasIt): ?>
                    <span class="text-success"><i class="bi bi-check-circle"></i></span>
                  <?php //else: ?>
                    <span class="text-danger"><i class="bi bi-x-circle"></i></span>
                  <?php //endif; ?>
                </li>
              <?php //endforeach; endif; ?>
            </ul>
            <div class="form-text mt-2">Below is the list of required document categories. Ensure you upload the relevant documents.</div>
          </div>
        </div>
        -->

        <div class="card shadow-sm mt-4">
          <div class="card-header">Documents</div>
          <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Original File Name</th>
                    <th>Type</th>
                    <th>Size (MB)</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($scholarship->scholarship_documents)): $i=0; foreach ($scholarship->scholarship_documents as $doc): $i++; ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><?= h($doc->original_file_name ?? $doc->file_name) ?></td>
                      <td><?= h($doc->file_type ?? '') ?></td>
                      <td><?= number_format(((float)($doc->file_size ?? 0)) / (1024*1024), 2) ?> MB</td>
                      <td>
                        <?= $this->Html->link('<i class="bi bi-box-arrow-up-right"></i> View', '/admin/scholarships/view-document/' . (int)$doc->id, ['escape' => false, 'class' => 'btn btn-sm btn-info', 'target' => '_blank']) ?>
                        <?php if (!empty($canEdit)): ?>
                          <?= $this->Form->postLink('<i class="bi bi-trash"></i> Delete', ['action' => 'deleteDocument', (int)$scholarship->id, (int)$doc->id], [
                            'class' => 'btn btn-sm btn-danger',
                            'escapeTitle' => false,
                            'confirm' => 'Delete this document?'
                          ]) ?>
                        <?php else: ?>
                          <button class="btn btn-sm btn-danger" disabled title="Not allowed"><i class="bi bi-trash"></i> Delete</button>
                        <?php endif; ?>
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
</section>

<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->
<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">

  flatpickr("#dob_date", {
    dateFormat: "d-m-Y", // Example format: 20-05-2025
  }); 
   
  (() => {
    'use strict';    

    // 2 MB per-file size validation for uploads
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB
    const fileInputEl = document.getElementById('new_documents');
    const validateFiles = (input) => {
      const tooBig = [];
      if (input && input.files) {
        for (const f of input.files) {
          if (f.size > MAX_FILE_SIZE) tooBig.push(f.name);
        }
      }
      return tooBig;
    };
    if (fileInputEl) {
      fileInputEl.addEventListener('change', () => {
        const tooBig = validateFiles(fileInputEl);
        if (tooBig.length) {
          Swal.fire({
            icon: 'error',
            title: 'Each file must be 2 MB or less',
            html: 'Too large:<br>' + tooBig.map(n => `<code>${n}</code>`).join('<br>'),
            confirmButtonText: 'OK',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
          fileInputEl.value = '';
        }
      });
    }

    const schForm = document.querySelectorAll('#schForm');
    Array.from(schForm).forEach(form => {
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

          // Show SweetAlert
          Swal.fire({
            icon: 'error',
            title: 'Enter all required fields.',
            text: 'To submit a form make sure all necessary fields are filled.',
            confirmButtonText: 'OK',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          
          // Check per-file size limit (2 MB) before confirmation
          const fileInput = form.querySelector('#new_documents');
          const tooBig = validateFiles(fileInput);
          if (tooBig.length) {
            Swal.fire({
              icon: 'error',
              title: 'Each file must be 2 MB or less',
              html: 'Too large:<br>' + tooBig.map(n => `<code>${n}</code>`).join('<br>'),
              confirmButtonText: 'OK',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            });
            return;
          }

          Swal.fire({
            title: 'Are you Sure ?',
            text: 'You want to submit this form details?',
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
            }
          });
        }

        form.classList.add('was-validated');
      }, false);
    });

  })();

</script>
