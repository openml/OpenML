<?php foreach( $source as $tag ): ?>
<oml:tag><?php echo xmlEscape($tag, force: true); ?></oml:tag>
<?php endforeach; ?>
