<oml:scores xmlns:oml="http://openml.org/openml">
  <oml:type><?php echo xmlEscape($type); ?></oml:type>
  <?php foreach( $scores as $score ): ?>
  <oml:score>
    <oml:value><?php echo xmlEscape($score->value); ?></oml:value>
    <oml:from><?php echo xmlEscape($score->from); ?></oml:from>
    <oml:to><?php echo xmlEscape($score->to); ?></oml:to>
  </oml:score>
  <?php endforeach; ?>
</oml:scores>

