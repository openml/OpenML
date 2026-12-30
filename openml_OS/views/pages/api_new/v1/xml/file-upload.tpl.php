<oml:file_upload xmlns:oml="http://openml.org/openml">
  <oml:id><?php echo xmlEscape($file_id); ?></oml:id>
  <oml:url><?php echo BASE_URL . 'data/download/' . $file_id . '/' . xmlEscape($filename); ?></oml:url>
</oml:file_upload>
