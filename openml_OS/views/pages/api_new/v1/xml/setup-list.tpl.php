<oml:setups xmlns:oml="http://openml.org/openml">
<?php foreach($setups as $setup_id => $parameters): ?>
  <oml:setup>
    <oml:setup_id><?php echo xmlEscape($setup_id); ?></oml:setup_id> <?php // TODO: fix if ?>
    <oml:flow_id><?php echo xmlEscape($setup_flows[$setup_id]); /*important! this is different from $p->implementation_id; */?></oml:flow_id>
    <?php foreach($parameters as $p): ?>
	    <oml:parameter>
		    <oml:id><?php echo xmlEscape($p->id); ?></oml:id>
		    <oml:flow_id><?php echo xmlEscape($p->implementation_id); /*important! this is different from $p->flow_id; */?></oml:flow_id>
		    <oml:flow_name><?php echo xmlEscape($p->flow_name); ?></oml:flow_name>
		    <oml:full_name><?php echo xmlEscape($p->flow_fullName) . '_' . xmlEscape($p->name); ?></oml:full_name>
		    <oml:parameter_name><?php echo xmlEscape($p->name); ?></oml:parameter_name>
		    <oml:data_type><?php echo xmlEscape($p->dataType); ?></oml:data_type>
		    <oml:default_value><?php echo xmlEscape($p->defaultValue); ?></oml:default_value>
		    <oml:value><?php echo xmlEscape($p->value); ?></oml:value>
	    </oml:parameter>
    <?php endforeach; ?>
  </oml:setup>
<?php endforeach; ?>
</oml:setups>
