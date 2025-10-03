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

<section class="section">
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

        <div class="card shadow-sm">
          <div class="card-header">Scholarship Details</div>
          <div class="card-body">
            <?= $this->Form->create($scholarship, ['type' => 'file', 'id' => 'schForm', 'novalidate' => 'novalidate']) ?>
              <div class="row g-3">
                <div class="col-md-4">
                  <?= $this->Form->control('unique_id', ['label' => 'Unique ID', 'class' => 'form-control', 'readonly' => true]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('email', ['label' => 'Email', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('mobile', ['label' => 'Mobile', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-6">
                  <?= $this->Form->control('student_name', ['label' => 'Student Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-6">
                  <?= $this->Form->control('student_address', ['label' => 'Student Address', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('city', ['label' => 'City', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('date_of_birth', ['label' => 'Date of Birth', 'type' => 'date', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('age', ['label' => 'Age', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('gender', ['label' => 'Gender', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('blood_group', ['label' => 'Blood Group', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('parents_name', ['label' => "Parent's Name", 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-6">
                  <?= $this->Form->control('parents_address', ['label' => "Parent's Address", 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-3">
                  <?= $this->Form->control('upjati', ['label' => 'Upjati', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-3">
                  <?= $this->Form->control('gotra', ['label' => 'Gotra', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('marwad_gaon', ['label' => 'Native Place (Rajasthan)', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('annual_income', ['label' => 'Annual Income', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('income_source', ['label' => 'Occupation (Parent)', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('other_family_members_income', ['label' => 'Other Family Members Income', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('last_exam_details', ['label' => 'Last Exam Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('last_exam_marks_percentage', ['label' => 'Last Exam Marks (%/CGPA)', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('present_school_standard', ['label' => 'Current Class/Course', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('present_school_college_name', ['label' => 'Current School/College Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('preset_board_university_name', ['label' => 'Board / University Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-12">
                  <?= $this->Form->control('preset_school_college_address', ['label' => 'School/College Address', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('bank_account_name', ['label' => 'Bank Account Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('bank_name', ['label' => 'Bank Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('bank_branch_address', ['label' => 'Branch Name & Address', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-4">
                  <?= $this->Form->control('bank_account_number', ['label' => 'Account Number', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('bank_ifsc_code', ['label' => 'IFSC Code', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-4">
                  <?= $this->Form->control('school_college_principle_name', ['label' => 'Principal Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-6">
                  <?= $this->Form->control('recommend_1_name', ['label' => 'Recommender 1 Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-6">
                  <?= $this->Form->control('recommend_1_address', ['label' => 'Recommender 1 Address', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-6">
                  <?= $this->Form->control('recommend_2_name', ['label' => 'Recommender 2 Name', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>
                <div class="col-md-6">
                  <?= $this->Form->control('recommend_2_address', ['label' => 'Recommender 2 Address', 'class' => 'form-control', 'disabled' => empty($canEdit)]) ?>
                </div>

                <div class="col-md-3">
                  <?= $this->Form->control('status', ['label' => 'Status', 'type' => 'select', 'options' => $statusOptions ?? [], 'empty' => false, 'class' => 'form-select', 'disabled' => empty($canEdit)]) ?>
                </div>
              </div>

              <div class="mt-3">
                <label class="form-label">Upload New Documents</label>
                <?php if (!empty($canEdit)): ?>
                  <input type="file" name="new_documents[]" class="form-control" multiple>
                  <div class="form-text">You can select multiple files.</div>
                <?php else: ?>
                  <input type="file" class="form-control" disabled>
                <?php endif; ?>
              </div>

              <div class="mt-3">
                <?php if (!empty($canEdit)): ?>
                  <?= $this->Form->button('Save', ['class' => 'btn btn-success']) ?>
                <?php else: ?>
                  <button class="btn btn-success" disabled>Save</button>
                <?php endif; ?>
              </div>

            <?= $this->Form->end() ?>
          </div>
        </div>

        <div class="card shadow-sm mt-4">
          <div class="card-header">आवश्यक दस्तावेज़ (Required Documents)</div>
          <div class="card-body">
            <?php 
              $presentTitles = [];
              if (!empty($scholarship->scholarship_documents)) {
                foreach ($scholarship->scholarship_documents as $d) {
                  $presentTitles[] = (string)($d->file_title ?? '');
                }
              }
            ?>
            <ul class="list-group">
              <?php if (!empty($docCategories)):
                foreach ($docCategories as $cat):
                  $hasIt = in_array($cat, $presentTitles, true);
              ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <span><?= h($cat) ?></span>
                  <?php if ($hasIt): ?>
                    <span class="text-success"><i class="bi bi-check-circle"></i></span>
                  <?php else: ?>
                    <span class="text-danger"><i class="bi bi-x-circle"></i></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; endif; ?>
            </ul>
            <div class="form-text mt-2">Map each uploaded document to its correct category using the Edit control in the table below.</div>
          </div>
        </div>

        <div class="card shadow-sm mt-4">
          <div class="card-header">Documents</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Original File Name</th>
                    <th>Title/Category</th>
                    <th>Type</th>
                    <th>Size</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($scholarship->scholarship_documents)): $i=0; foreach ($scholarship->scholarship_documents as $doc): $i++; ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><?= h($doc->original_file_name ?? $doc->file_name) ?></td>
                      <td>
                        <?php if (!empty($canEdit)): ?>
                          <?= $this->Form->create(null, ['url' => ['action' => 'updateDocument', (int)$scholarship->id, (int)$doc->id], 'class' => 'd-flex gap-2 align-items-center']) ?>
                            <select name="file_title" class="form-select form-select-sm" style="max-width: 340px;">
                              <option value="">— Select Document Type —</option>
                              <?php foreach (($docCategories ?? []) as $cat): ?>
                                <option value="<?= h($cat) ?>" <?= ($doc->file_title === $cat) ? 'selected' : '' ?>><?= h($cat) ?></option>
                              <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i> Edit</button>
                          <?= $this->Form->end() ?>
                        <?php else: ?>
                          <?= h($doc->file_title ?? '') ?>
                        <?php endif; ?>
                      </td>
                      <td><?= h($doc->file_type ?? '') ?></td>
                      <td><?= h($doc->file_size ?? '') ?></td>
                      <td>
                        <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-box-arrow-up-right"></i> View', ['action' => 'viewDocument', (int)$doc->id], ['class' => 'btn btn-sm btn-info', 'target' => '_blank'])) ?>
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
                    <tr><td colspan="6" class="text-center">No documents uploaded.</td></tr>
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
