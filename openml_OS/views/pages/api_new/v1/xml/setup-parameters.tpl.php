<oml:setup_parameters xmlns:oml="http://openml.org/openml">
  <oml:setup_id><?php echo xmlEscape($setup->sid); ?></oml:setup_id>
  <oml:flow_id><?php echo xmlEscape($setup->implementation_id); ?></oml:flow_id>
<?php if($parameters): /* in case of parameterless flows? */ ?>
<?php foreach($parameters as $p): ?>
	<oml:parameter>
		<oml:id><?php echo xmlEscape($p->id, force: true); ?></oml:id>
		<oml:flow_id><?php echo xmlEscape($p->implementation_id, force: true); ?></oml:flow_id>
		<oml:flow_name><?php echo xmlEscape($p->flow_name, force: true); ?></oml:flow_name>
		<oml:full_name><?php echo xmlEscape($p->flow_fullName, force: true) . '_' . xmlEscape($p->name, force: true); ?></oml:full_name>
		<oml:name><?php echo xmlEscape($p->name, force: true); ?></oml:name>
		<oml:parameter_name><?php echo xmlEscape($p->name, force: true); ?></oml:parameter_name> <!-- legacy -->
		<oml:data_type><?php echo xmlEscape($p->dataType, force: true); ?></oml:data_type>
		<oml:default_value><?php echo xmlEscape($p->defaultValue, force: true); ?></oml:default_value>
		<oml:value><?php echo xmlEscape($p->value, force: true); ?></oml:value>
	</oml:parameter>
<?php endforeach; ?>
<?php endif; ?>
</oml:setup_parameters>

