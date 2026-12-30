<oml:<?php echo xmlEscape($xml_tag_name); ?> xmlns:oml="http://openml.org/openml">
  <oml:id><?php echo xmlEscape($id); ?></oml:id>
  <?php if ($descriptions != false): ?><?php foreach($descriptions as $description): ?>
  <oml:<?php echo xmlEscape($description_type); ?>></oml:><?php echo xmlEscape($description); ?></oml:<?php echo xmlEscape($description_type); ?>>
  <?php endforeach; endif; ?>
</oml:<?php echo xmlEscape($xml_tag_name); ?>>
