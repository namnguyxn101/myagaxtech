<main>
  <div class="breadcrumb mb-0">
    <div class="container">
      <div class="row">
        <div class="col-12">

          <?php $this->load->view('breadcrumb'); ?>

        </div>
      </div>
    </div>
  </div>
  <!-- End breadcrumb -->

  <div class="posts-list py-5">
    <div class="container">
      <div class="row">

        <?php echo isset($post_item) ? $post_item : ''; ?>

        <?php if (!empty($pagination) && isset($pagination)): ?>
          <div class="col-12">

            <?php echo $pagination; ?>

          </div>
          <!-- End pagination -->
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>