<oml:task xmlns:oml="http://openml.org/openml">
	<oml:task_id><?php echo xmlEscape($task->task_id);?></oml:task_id>
  <oml:task_name><?php echo xmlEscape($name, force: true); ?></oml:task_name>
	<oml:task_type_id><?php echo xmlEscape($task_type->ttid);?></oml:task_type_id>
	<oml:task_type><?php echo xmlEscape($task_type->name);?></oml:task_type>
	<?php foreach( $parsed_io as $key => $item ): ?>
    <?php // TODO: hack. fix this!!
      $inout = $this->Task_type_inout->getWhere( 'ttid = ' . $task_type->ttid . ' AND name = "' . $key . '"' ); 
    ?>
  <oml:<?php echo xmlEscape($inout[0]->io); ?> name="<?php echo xmlEscape($key); ?>">
    <?php echo xmlEscape($item); ?>
  </oml:<?php echo xmlEscape($inout[0]->io); ?>>
	<?php endforeach; ?>
  <?php if(is_array($tags)) foreach( $tags as $tag ): ?>
  <oml:tag><?php echo xmlEscape($tag);?></oml:tag>
  <?php endforeach; ?>
</oml:task>
