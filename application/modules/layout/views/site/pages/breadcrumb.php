<?php if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)): ?>
  <div class="breadcrumb-body">
    <?php
    $end_breadcrumbs = count($breadcrumbs);
    $start_breadcrumbs = 0;
    foreach ($breadcrumbs as $breadcrumb) {
      $class_active = '';
      $start_breadcrumbs++;
      $name = mb_strtolower($breadcrumb['name'], 'UTF-8');
      if ($start_breadcrumbs === $end_breadcrumbs) {
        echo  '<span>' . ucfirst($name) . '</span>';
      } else {
        echo '<a href="' . $breadcrumb['url'] . '">' . ucfirst($name) . '</a>';
      }
    }
    ?>
  </div>
<?php endif; ?>