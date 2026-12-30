<oml:job xmlns:oml="http://openml.org/openml">
  <?php if( $source != false ): ?>
    <oml:learner><?php echo xmlEscape($source->setup_string, force: true); ?></oml:learner>
    <oml:task_id><?php echo xmlEscape($source->task_id); ?></oml:task_id>
    <oml:setup_id><?php echo xmlEscape($source->sid); ?></oml:setup_id>
  <?php endif; ?>
</oml:job>
