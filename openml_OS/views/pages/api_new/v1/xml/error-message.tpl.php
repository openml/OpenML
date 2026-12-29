<oml:error xmlns:oml="http://openml.org/openml">
	<oml:code><?php echo xmlEscape($code, force: true); ?></oml:code>
	<oml:message><?php echo xmlEscape($message, force: true); ?></oml:message>
	<?php if( $additional != null ): ?>
	<oml:additional_information><?php echo xmlEscape($additional, force: true); ?></oml:additional_information>
	<?php endif; ?>
</oml:error>
