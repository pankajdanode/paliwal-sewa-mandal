<?php
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->
<div class="page-title">

  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li>
          <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home', '/', ['title' => 'Home', 'class' => ''])); ?>
        </li>
        <li class="current">कार्यकारिणी १९६५ से २०२५ तक</li>
      </ol>
    </div>
  </nav>

  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">कार्यकारिणी १९६५ से २०२५ तक</h1>
          <!-- <h2 class="mb-0">कार्यकारिणी १९६५ से २०२५ तक</h2> -->
        </div>
      </div>
    </div>
  </div>

</div><!-- End Page Title -->

<section id="faq" class="faq section light-background">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-5">
      <div class="col-lg-10 mx-auto" data-aos="fade-up" data-aos-delay="300">
        <div class="faq-accordion">

          <?php
          $i = 1;
          foreach ($grouped as $karyakariniId => $data):
            $minDate = $data['min_date'] ? $data['min_date']->format('d.m.Y') : 'N/A';
            $maxDate = $data['max_date'] ? $data['max_date']->format('d.m.Y') : 'N/A';

            $title = $i . " कार्यकारिणी - " . $minDate . " से " . $maxDate . " तक";

            ?>
            <div class="faq-item <?= $i === 1 ? 'faq-active' : '' ?>">
              <div class="faq-header">
                <h3 class="font-bold"><?= $title ?></h3>
                <i class="bi bi-chevron-down faq-toggle"></i>
              </div>
              <div class="faq-content">
                <div class="table-responsive">
                  <table class="table table-bordered mx-auto" style="width: 800px;">
                    <tbody>
                      <?php
                      $sno = 1;
                      foreach ($data['members'] as $member): ?>
                        <tr>
                          <td><b><?= $sno++ ?></b></td>
                          <td><b><?= h($member->designation) ?></b></td>
                          <td><?= h($member->name) ?></td>
                          <td><b><?= h($member->city) ?></b></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <?php
            $i++;
          endforeach;
          ?>

        </div>
      </div>
    </div>
  </div>
</section>


<script>
  // Pass PHP array to JS
  const groupedData = <?= json_encode($grouped, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
  console.log('Grouped Data:', groupedData);
</script>

<!-- Parichay START -->
<?php echo $this->element('parichay'); ?>
<!-- Parichay END -->