<oml:flow_owned xmlns:oml="http://openml.org/openml">
	<?php foreach( $implementations as $i ): ?>
    <oml:id><?php echo xmlEscape($i); ?></oml:id>
  <?php endforeach; ?>
</oml:flow_owned>
