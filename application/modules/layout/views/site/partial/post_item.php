<?php if (isset($data) && is_array($data) && !empty($data)): $i = 0; ?>
  <?php foreach ($data as $value):
    $i++;
    $data_id = $value['id'];
    $data_title = word_limiter($value['title'], 4);
    $data_link = site_url($value['categories']['alias'] . '/' . $value['alias'] . '-' . $data_id);
    $data_image = array(
      'src' => get_media('posts', $value['homeimgfile'], 'no-image-thumb.png', '408x280x1'),
      'alt' => $value['homeimgalt']
    );
    $data_cat_name = word_limiter($value['categories']['name'], 4);
    $data_date = format_date($value['addtime']);
  ?>
    <div class="col-md-6 col-lg-4">
      <div class="post-item">
        <a href="<?php echo $data_link; ?>" class="post-thumb">
          <img src="<?php echo $data_image['src']; ?>" alt="<?php echo $data_image['alt']; ?>">
        </a>
        <div class="px-3 py-4">
          <a href="<?php echo $data_link; ?>" class="post-title"
            title="<?php echo $value['title']; ?>">
            <?php echo $data_title; ?>
          </a>
          <div class="d-flex align-items-center mt-2">
            <p class="post-category" title="<?php echo $value['categories']['name']; ?>"><?php echo $data_cat_name; ?></p>
            <p class="px-2 d-flex justify-content-center align-items-center"><span class="ti-minus"></span></p>
            <p class="post-date"><?php echo $data_date; ?></p>
          </div>
        </div>
      </div>
    </div>

  <?php endforeach; ?>
<?php endif; ?>