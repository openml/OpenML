<oml:evaluations xmlns:oml="http://openml.org/openml">
  <?php foreach( $evaluations as $e ): ?>
  <oml:evaluation>
    <oml:run_id><?php echo xmlEscape($e->rid); ?></oml:run_id>
    <oml:uploader><?php echo xmlEscape($e->uploader); ?></oml:uploader>
    <oml:task_id><?php echo xmlEscape($e->task_id); ?></oml:task_id>
    <oml:setup_id><?php echo xmlEscape($e->sid); ?></oml:setup_id>
    <oml:flow_id><?php echo xmlEscape($e->implementation_id); ?></oml:flow_id>
    <oml:flow_name><?php echo xmlEscape($e->fullName); ?></oml:flow_name>
    <?php if (property_exists($e, 'parameters')): ?>
      <oml:parameters>
      <?php foreach($e->parameters as $p): ?>
      <oml:parameter>
		    <oml:id><?php echo xmlEscape($p->id, force: true); ?></oml:id>
		    <oml:flow_id><?php echo xmlEscape($p->implementation_id, force: true); /*important! this is different from $p->flow_id; */?></oml:flow_id>
		    <oml:flow_name><?php echo xmlEscape($p->flow_name, force: true); ?></oml:flow_name>
		    <oml:full_name><?php echo xmlEscape($p->flow_fullName, force: true) . '_' . xmlEscape($p->name, force: true); ?></oml:full_name>
		    <oml:parameter_name><?php echo xmlEscape($p->name, force: true); ?></oml:parameter_name>
		    <oml:data_type><?php echo xmlEscape($p->dataType, force: true); ?></oml:data_type>
		    <oml:default_value><?php echo xmlEscape($p->defaultValue, force: true); ?></oml:default_value>
		    <oml:value><?php echo xmlEscape($p->value, force: true); ?></oml:value>
	    </oml:parameter>
      <?php endforeach; ?>
      </oml:parameters>
    <?php endif; ?>
    <?php if ($e->did != null): ?><oml:data_id><?php echo xmlEscape($e->did); ?></oml:data_id><?php endif; ?>
    <?php if ($e->name != null): ?><oml:data_name><?php echo xmlEscape($e->name); ?></oml:data_name><?php endif; ?>
    <oml:evaluation_engine_id><?php echo xmlEscape($e->evaluation_engine_id); ?></oml:evaluation_engine_id>
    <oml:function><?php echo xmlEscape($e->{'function'}); ?></oml:function>
    <oml:upload_time><?php echo xmlEscape($e->start_time); ?></oml:upload_time>
    <?php if ($e->value != null): ?><oml:value><?php echo xmlEscape($e->value); ?></oml:value><?php endif; ?>
    <?php if ($e->array_data != null): ?><oml:array_data><?php echo xmlEscape($e->array_data); ?></oml:array_data><?php endif; ?>
    <?php if ($e->values != null): ?><oml:values><?php echo xmlEscape($e->values); ?></oml:values><?php endif; ?>
  </oml:evaluation>
  <?php endforeach; ?>
</oml:evaluations>
