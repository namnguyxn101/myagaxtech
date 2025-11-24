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

  <div class="static-page py-5">
    <div class="container">
      <div class="static-page-container p-3 px-lg-5 py-lg-4">
        <div class="static-page-head">
          <h2 class="text-center"><?php echo $row['title']; ?></h2>
        </div>
        <!-- End static page head -->
        <div class="static-page-body mt-3">
          <div class="row">
            <div class="col-12">
              <?php echo isset($row['bodyhtml']) ? filter_content($row['bodyhtml']) : ''; ?>
            </div>

          </div>
        </div>
        <!-- End static page body -->
      </div>
      <!-- End static page container -->
    </div>
  </div>
</main>