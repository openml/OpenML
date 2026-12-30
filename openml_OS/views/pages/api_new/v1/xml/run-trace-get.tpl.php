<oml:trace xmlns:oml="http://openml.org/openml">
  <oml:run_id><?php echo xmlEscape($run_id); ?></oml:run_id>
	<?php foreach( $trace as $t ): ?>
	<oml:trace_iteration>
		<oml:repeat><?php echo xmlEscape($t->repeat); ?></oml:repeat>
		<oml:fold><?php echo xmlEscape($t->fold); ?></oml:fold>
		<oml:iteration><?php echo xmlEscape($t->iteration); ?></oml:iteration>
		<oml:setup_string><?php echo xmlEscape($t->setup_string); ?></oml:setup_string>
		<oml:evaluation><?php echo xmlEscape($t->evaluation); ?></oml:evaluation>
		<oml:selected><?php echo xmlEscape($t->selected); ?></oml:selected>
	</oml:trace_iteration>
	<?php endforeach;?> 
</oml:trace>
