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

  <?php
  $data_title = $row['title'];
  $data_src = get_media('posts', $row['homeimgfile'], 'no-image.png', '600x460x1');
  $data_date = format_date($row['addtime']);
  $data_cat_name = $row['categories']['name'];
  ?>

  <div class="single-post py-5">
    <div class="container">
      <div class="single-post-container p-3 px-lg-5 py-lg-4">
        <div class="row single-post-head">
          <h2 class="mt-3 px-4 text-center"><?php echo $data_title; ?></h2>
          <p class="post-category py-1"><?php echo $data_cat_name; ?></p>
          <p class="post-date mb-3"><?php echo $data_date; ?></p>
          <div class="post-thumb">
            <img src="<?php echo $data_src; ?>" alt="">
          </div>
        </div>
        <!-- End single post body -->
        <div class="row single-post-body mt-5">
          <div class="col-12">
            <?php echo isset($row['bodyhtml']) ? filter_content($row['bodyhtml']) : ''; ?>
          </div>

          <?php if (isset($data_tags_relationship) && is_array($data_tags_relationship) && !empty($data_tags_relationship)): ?>
          <div class="col-12 mt-5">
            <ul class="post-tags-list d-flex flex-wrap">
              
              <?php foreach ($data_tags_relationship as $key => $value): ?>

                <?php if (trim($value['name']) != ''): ?>
                  <?php if ($key == 0): ?>
                    <li class="pl-0"><i class="fas fa-tags"></i></li>
                  <?php endif; ?>
                  <li><?php echo $value['name']; ?></li>

                <?php endif; ?>

              <?php endforeach; ?>
              
            </ul>
          </div>
          <?php endif; ?>
          
        </div>
        <!-- End single post body -->
      </div>
      <!-- End single post container -->
    </div>
  </div>

  <?php echo isset($related_posts) ? $related_posts : ''; ?>
  <!-- End related posts -->
</main>