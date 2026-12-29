<?php foreach( $source as $param ): ?>
<oml:parameter>
	<oml:name><?php echo xmlEscape($param->name); ?></oml:name>
	<oml:data_type><?php echo xmlEscape($param->dataType); ?></oml:data_type>
	<oml:default_value><?php echo xmlEscape($param->defaultValue); ?></oml:default_value>
	<oml:description><?php echo xmlEscape($param->description); ?></oml:description>
</oml:parameter>
<?php endforeach;?>
