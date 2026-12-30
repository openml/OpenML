<oml:users xmlns:oml="http://openml.org/openml">
  <?php foreach( $users as $u ): ?>
  <oml:user>
    <oml:id><?php echo xmlEscape($u->id); ?></oml:id>
    <oml:username><?php echo xmlEscape(implode(' ', array_filter([$u->first_name, $u->last_name]))); ?></oml:username>
  </oml:user>
  <?php endforeach; ?>
</oml:users>
