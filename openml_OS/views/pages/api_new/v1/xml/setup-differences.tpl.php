<oml:setup_differences xmlns:oml="http://openml.org/openml">
  <?php foreach( $data as $d ): ?>
  <oml:task>
    <oml:setupA><?php echo xmlEscape($d->sidA); ?></oml:setupA> <!-- implicit from URL -->
    <oml:setupB><?php echo xmlEscape($d->sidB); ?></oml:setupB> <!-- implicit from URL -->
    <oml:task_id><?php echo xmlEscape($d->task_id); ?></oml:task_id>
    <oml:task_size><?php echo xmlEscape($d->task_size); ?></oml:task_size>
    <oml:differences><?php echo xmlEscape($d->differences); ?></oml:differences>
  </oml:task>
  <?php endforeach; ?>
</oml:setup_differences>