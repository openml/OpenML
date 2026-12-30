<oml:data_unprocessed xmlns:oml="http://openml.org/openml">
  <?php foreach($res as $data): ?>
  <oml:dataset>
    <oml:did><?php echo xmlEscape($data->did); ?></oml:did>
    <oml:name><?php echo xmlEscape($data->name); ?></oml:name>
    <oml:version><?php echo xmlEscape($data->version); ?></oml:version>
    <oml:status><?php echo xmlEscape($data->status); ?></oml:status>
    <oml:format><?php echo xmlEscape($data->format); ?></oml:format>
	</oml:dataset>
  <?php endforeach; ?>
</oml:data_unprocessed>
