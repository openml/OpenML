<?php foreach( $source as $param ): ?>
<oml:parameter>
	<oml:name><?php echo xmlEscape($param->name, force: true); ?></oml:name>
	<oml:data_type><?php echo xmlEscape($param->dataType, force: true); ?></oml:data_type>
	<oml:default_value><?php echo xmlEscape($param->defaultValue, force: true); ?></oml:default_value>
	<oml:description><?php echo xmlEscape($param->description, force: true); ?></oml:description>
</oml:parameter>
<?php endforeach;?>
