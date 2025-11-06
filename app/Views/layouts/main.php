<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="flex-grow-1">
  <?= $this->include('layouts/navbar') ?>

  <main class="container-fluid p-4">
    <?= $this->renderSection('content') ?>
  </main>

</div>

<?= $this->include('layouts/footer') ?>
