<oml:feature_qualities xmlns:oml="http://openml.org/openml">
  <?php foreach( $feature_qualities as $quality ): ?>
  
  <oml:quality>
    <oml:name><?php echo xmlEscape($quality->quality); ?></oml:name>
    <oml:value><?php echo xmlEscape($quality->value); ?></oml:value>
    <oml:feature_index><?php echo xmlEscape($quality->feature_index); ?></oml:feature_index>
  </oml:quality>
  <?php endforeach; ?>
</oml:feature_qualities>
