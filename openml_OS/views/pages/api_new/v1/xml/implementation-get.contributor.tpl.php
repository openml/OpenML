<?php foreach( $source as $contributor ): ?>
<oml:contributor><?php echo xmlEscape($contributor, force: true); ?></oml:contributor>
<?php endforeach; ?>
