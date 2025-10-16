<?php
$session = $this->getRequest()->getSession();
$userData = $session->read('User');
?>

<!DOCTYPE html>
<html lang="hi">

<head>
  <meta charset="UTF-8">
  <title><?= h($pageTitle) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <!-- Breadcrumb -->
  <!-- Breadcrumb -->
  <nav class="bg-white shadow mt-[100px]">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <ol class="flex items-center space-x-2 text-gray-600 text-sm">
        <li>
          <?= htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ', '/', ['class' => 'text-blue-600 hover:underline'])) ?>
        </li>
        <li>/</li>
        <li class="text-gray-800 font-medium">आजीवन सदस्य सूची</li>
      </ol>
    </div>
  </nav>

<!-- Title -->
  <div class="max-w-7xl mx-auto px-4 py-8 text-center">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">आजीवन सदस्य सूची</h1>
  </div>

  <!-- Members Grid -->
  <div class="max-w-7xl mx-auto px-4 pb-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <?php if (!empty($list)): ?>
        <?php foreach ($list as $member): ?>
          <div
            class="bg-white rounded-2xl shadow-md overflow-hidden flex flex-col items-center p-4 hover:shadow-lg transition">
            <!-- Member Image -->
            <div class="w-full h-60 overflow-hidden rounded-lg">
              <?php
              $img = !empty($member->image_url) ? $member->image_url : '/img/default-member.jpg';
              echo htmlspecialchars_decode($this->Html->image($img, [
                'class' => 'w-full h-full object-cover',
                'alt' => $member->name,
                'title' => $member->name
              ]));
              ?>
            </div>

            <!-- Member Info -->
            <div class="mt-4 text-center">
              <h4 class="text-lg font-semibold text-gray-800"><?= h($member->name) ?></h4>
              <!-- <?php if (!empty($member->designation)): ?>
                <span class="inline-block mt-2 text-sm text-white bg-indigo-500 rounded-full px-3 py-1">
                  <?= h($member->designation) ?>
                </span>
              <?php endif; ?> -->
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center col-span-4 text-gray-500">अभी कोई पदाधिकारी उपलब्ध नहीं है।</p>
      <?php endif; ?>

    </div>
  </div>

</body>

</html>