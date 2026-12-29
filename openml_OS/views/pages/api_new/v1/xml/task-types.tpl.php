<oml:task_types xmlns:oml="http://openml.org/openml">
	<?php foreach( $task_types as $tt ): ?>
	<oml:task_type>
		<oml:id><?php echo xmlEscape($tt->ttid); ?></oml:id>
		<oml:name><?php echo xmlEscape($tt->name); ?></oml:name>
		<oml:description><?php echo xmlEscape( $tt->description , force: true); ?></oml:description>
		<oml:creator><?php echo xmlEscape($tt->creator); ?></oml:creator>
	</oml:task_type>
	<?php endforeach;?> 
</oml:task_types>
