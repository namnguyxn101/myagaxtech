<?php if (isset($posts_list_recently)): ?>
	<div class="recent-post">
		<h4>Bài viết gần đây</h4>
		<?php foreach ($posts_list_recently as $value):
			$data_id = $value['id'];
			$data_title = word_limiter($value['title'], 8);
			$data_link = site_url($value['categories']['alias'] . '/' . $value['alias'] . '-' . $data_id);
			$data_image = array(
				'src' => get_media('posts', $value['homeimgfile'], 'no-image-thumb.png', '80x80x1'),
				'alt' => $value['homeimgalt']
			);
			$data_cat_name = word_limiter($value['categories']['name'], 4);
			$data_date = format_date($value['addtime']);
		?>
			<div class="recent-blog">
				<a href="<?php echo $data_link; ?>" class="rb-item">
					<div class="rb-pic">
						<img src="<?php echo $data_image['src']; ?>" alt="<?php echo $data_image['alt']; ?>">
					</div>
					<div class="rb-text">
						<h6><?php echo $data_title; ?></h6>
						<p title="<?php echo $value['categories']['name']; ?>"><?php echo $data_cat_name; ?> <span>- <?php echo $data_date; ?></span></p>
					</div>
				</a>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>