<oml:runs xmlns:oml="http://openml.org/openml">
	<?php foreach( $runs as $r ): ?>
  <oml:run>
    <oml:run_id><?php echo xmlEscape($r->rid); ?></oml:run_id>
    <oml:task_id><?php echo xmlEscape($r->task_id); ?></oml:task_id>
    <oml:task_type_id><?php echo xmlEscape($r->ttid); ?></oml:task_type_id>
    <oml:setup_id><?php echo xmlEscape($r->setup); ?></oml:setup_id>
    <oml:flow_id><?php echo xmlEscape($r->flow_id); ?></oml:flow_id>
    <oml:uploader><?php echo xmlEscape($r->uploader); ?></oml:uploader>
		<oml:upload_time><?php echo xmlEscape($r->start_time); ?></oml:upload_time>
    <oml:error_message><?php echo xmlEscape($r->error_message); ?></oml:error_message>
    <oml:run_details><?php echo xmlEscape($r->run_details); ?></oml:run_details>
  </oml:run>
  <?php endforeach; ?>
</oml:runs>
