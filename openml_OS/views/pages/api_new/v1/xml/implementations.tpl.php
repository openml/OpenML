<oml:flows xmlns:oml="http://openml.org/openml">
	<?php foreach($implementations as $i): ?>
  <oml:flow>
    <oml:id><?php echo xmlEscape($i->id); ?></oml:id>
    <oml:full_name><?php echo xmlEscape($i->fullName); ?></oml:full_name>
    <oml:name><?php echo xmlEscape($i->name); ?></oml:name>
    <oml:version><?php echo xmlEscape($i->version); ?></oml:version>
    <oml:external_version><?php echo xmlEscape($i->external_version); ?></oml:external_version>
    <oml:uploader><?php echo xmlEscape($i->uploader); ?></oml:uploader>
  </oml:flow>
  <?php endforeach; ?>
</oml:flows>
