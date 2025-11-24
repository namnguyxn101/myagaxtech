<?php if(isset($not_display_first) && $not_display_first == 1): ?>
<?php else: ?>
<li data-value="0" class="option selected">-- Chọn <?php echo isset($option_name) ? $option_name : ''; ?> --</li>
<?php endif; ?>
<?php echo display_option_nice_select($data, isset($data_key) ? $data_key : 'id', isset($data_value) ? $data_value : 'name', isset($option_selected) ? $option_selected : 0); ?>