<oml:downloads xmlns:oml="http://openml.org/openml">
  <?php foreach( $downloads as $download ): ?>
  <oml:download>
    <oml:user_id><?php echo xmlEscape($download->user_id); ?></oml:user_id>
    <oml:knowledge_type><?php echo xmlEscape($download->knowledge_type); ?></oml:knowledge_type>
    <oml:knowledge_id><?php echo xmlEscape($download->knowledge_id); ?></oml:knowledge_id>
    <oml:count><?php echo xmlEscape($download->count); ?></oml:count>
  </oml:download>
  <?php endforeach; ?>
</oml:downloads>

