<main>
  <div class="container slideshow">
    <div class="row no-gutters">

      <div class="<?php echo !empty($home_slideshow_info) ? ' col-lg-8' : ' col-lg-12'; ?>">
        <div class="banner-slider">

          <?php if (empty($slideshow_none)): ?>
            <div class="slide">
              <a href="<?php echo base_url(); ?>">
                <img src="<?php echo get_media('images', 'no-image.png') ?>" alt="">
              </a>
            </div>
          <?php else: ?>
            <?php foreach ($slideshow_none as $value): ?>
              <div class="slide">
                <a href="<?php echo $value['link']; ?>">
                  <img src="<?php echo get_media('images', $value['image'], 'no-image.png') ?>" alt="<?php echo $value['alt']; ?>">
                </a>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

        </div>
      </div>

      <?php if (!empty($home_slideshow_info)): ?>
        <div class="col-lg-4">
          <div class="introduction-wrap">
            <div class="short-introduction">
              <h3 class="text-center mb-3">100% Trầm tự nhiên</h3>
              <h3 class="text-justify mb-4"><?php echo $home_slideshow_info['title']; ?></h3>
              <?php echo $home_slideshow_info['content']; ?>
              <div class="text-center">
                <a href="<?php echo $home_slideshow_info['link']; ?>" class="link-btn">
                  Shop now
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
  <!-- End slideshow -->

  <?php if (isset($featured_product_images) && is_array($featured_product_images) && !empty($featured_product_images)): ?>
    <div class="mt-3 container featured-product">
      <div class="featured-product-head">
        <h1 class="text-center py-4 py-lg-5">Sản Phẩm Nổi Bật</h1>
      </div>
      <div class="featured-product-body">
        <?php foreach ($featured_product_images as $key => $value): ?>

          <article>
            <div class="article-wrap<?php echo ($key % 2 != 0) ? ' order-md-2' : ''; ?>">
              <div class="article-content">
                <div class="d-flex justify-content-center">
                  <a href="<?php echo $value['link']; ?>"><?php echo $value['title']; ?></a>
                </div>
                <?php echo $value['content']; ?>
              </div>
            </div>
            <div class="article-picture">
              <a href="<?php echo $value['link']; ?>">
                <img src="<?php echo get_media('images', $value['image'], 'no-image.png'); ?>" alt="" class="img-fluid">
              </a>
            </div>
          </article>

        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
  <!-- End featured product -->

  <?php if (isset($introduce_none) && !empty($introduce_none)): ?>
    <div class="container slideshow about-us" id="introduction">
      <div class="row no-gutters">
        <div class="col-12">
          <h1 class="text-center px-5 py-4 py-lg-5"><?php echo $introduce_none['title']; ?></h1>
        </div>
      </div>
      <div class="row no-gutters">

        <div class="col-lg-4">
          <div class="introduction-wrap">
            <div class="long-introduction custom-scrollbar">
              <!-- <h3 class="text-center mb-2"><?php echo $introduce_none['title']; ?></h3> -->
              <?php echo $introduce_none['content']; ?>
            </div>
          </div>
        </div>

        <div class="<?php echo !empty($introduce_none) ? ' col-lg-8' : ' col-lg-12'; ?>">
          <div class="banner-slider">

            <?php if (empty($introduce_images)): ?>
              <div class="slide">
                <a href="<?php echo base_url(); ?>">
                  <img src="<?php echo get_media('images', 'no-image.png') ?>" alt="">
                </a>
              </div>
            <?php else: ?>
              <?php foreach ($introduce_images as $value): ?>
                <div class="slide">
                  <a href="<?php echo $value['link']; ?>">
                    <img src="<?php echo get_media('images', $value['image'], 'no-image.png'); ?>" alt="">
                  </a>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>

          </div>
        </div>

      </div>
    </div>
  <?php endif; ?>
  <!-- End slideshow -->
</main>