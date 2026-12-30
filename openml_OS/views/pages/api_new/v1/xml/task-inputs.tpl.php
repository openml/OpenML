<oml:task_inputs xmlns:oml="http://openml.org/openml">
	<oml:task_id><?php echo xmlEscape($task->task_id);?></oml:task_id>
	<oml:task_type_id><?php echo xmlEscape($task->ttid);?></oml:task_type_id>
	<?php foreach($inputs as $input => $value): ?>
  <oml:input name="<?php echo xmlEscape($input); ?>"><?php echo xmlEscape($value);?></oml:input>
  <?php endforeach; ?>
</oml:task_inputs>
