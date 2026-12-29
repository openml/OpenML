<oml:error xmlns:oml="http://openml.org/openml">
	<oml:code><?php echo xmlEscape($code); ?></oml:code>
	<oml:message><?php echo xmlEscape($message); ?></oml:message>
	<?php if( $additional != null ): ?>
	<oml:additional_information><?php echo xmlEscape($additional); ?></oml:additional_information>
	<?php endif; ?>
</oml:error>
