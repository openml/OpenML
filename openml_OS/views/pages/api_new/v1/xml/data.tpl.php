<oml:data xmlns:oml="http://openml.org/openml">
  <?php foreach ($datasets as $data): ?>
  <oml:dataset>
    <oml:did><?php echo xmlEscape($data->did); ?></oml:did>
    <oml:name><?php echo xmlEscape($data->name); ?></oml:name>
    <oml:version><?php echo xmlEscape($data->version); ?></oml:version>
    <?php if ($data->description != null):?>
    <?php echo "<oml:description_160>" . xmlEscape(substr($data->description, 0, 160), force: true) . "</oml:description_160>"; ?>
    <?php endif; ?>
    <oml:uploader><?php echo xmlEscape($data->uploader); ?></oml:uploader>
    <oml:status><?php echo xmlEscape($data->status); ?></oml:status>
    <oml:format><?php echo xmlEscape($data->format); ?></oml:format>
    <?php if ($data->file_id != null): /* note that this is an optional field! */?>
    <oml:file_id><?php echo xmlEscape($data->file_id); ?></oml:file_id> 
    <?php endif; ?>
    <?php foreach ($data->qualities as $quality => $value): ?>
    <oml:quality name="<?php echo xmlEscape($quality); ?>"><?php echo xmlEscape($value); ?></oml:quality>
    <?php endforeach; ?>
  </oml:dataset>
  <?php endforeach; ?>
</oml:data>
