<?php foreach( $source as $creator ): ?>
<oml:creator><?php echo xmlEscape($creator, force: true); ?></oml:creator>
<?php endforeach; ?>
