<oml:data_set_description xmlns:oml="http://openml.org/openml">
  <oml:id><?php echo xmlEscape($did, force: true); ?></oml:id>
  <oml:name><?php echo xmlEscape($name, force: true); ?></oml:name>
  <oml:version><?php echo xmlEscape($version, force: true); ?></oml:version>
  <oml:description><?php echo xmlEscape($description, force: true); ?></oml:description>
  <oml:description_version><?php echo xmlEscape($description_version, force: true); ?></oml:description_version>
  <oml:format><?php echo xmlEscape($format, force: true); ?></oml:format>
  <?php if( is_array( $creator ) ) foreach( $creator as $c ): ?><oml:creator><?php echo xmlEscape($c, force: true); ?></oml:creator><?php endforeach; ?>
  <?php if( is_array( $contributor ) ) foreach( $contributor as $c ): ?><oml:contributor><?php echo xmlEscape($c, force: true); ?></oml:contributor><?php endforeach; ?>
  <?php if ($collection_date != null): ?> <oml:collection_date><?php echo xmlEscape($collection_date, force: true); ?></oml:collection_date><?php endif; ?>
  <oml:upload_date><?php echo xmlEscape(dateXml($upload_date), force: true); ?></oml:upload_date>
  <?php if ($language != null): ?><oml:language><?php echo xmlEscape($language, force: true); ?></oml:language><?php endif; ?>
  <?php if ($licence != null): ?><oml:licence><?php echo xmlEscape($licence, force: true); ?></oml:licence><?php endif; ?>
  <oml:url><?php echo xmlEscape($url, force: true); ?></oml:url>
  <?php if ($parquet_url != null): ?><oml:parquet_url><?php echo xmlEscape($parquet_url, force: true); ?></oml:parquet_url><?php endif; ?>
  <?php if ($file_id != null): ?><oml:file_id><?php echo xmlEscape($file_id); ?></oml:file_id><?php endif; ?>
  <?php if ($default_target_attribute != null): ?><oml:default_target_attribute><?php echo xmlEscape($default_target_attribute, force: true); ?></oml:default_target_attribute><?php endif; ?>
  <?php if ($row_id_attribute != null): ?><oml:row_id_attribute><?php echo xmlEscape($row_id_attribute, force: true); ?></oml:row_id_attribute><?php endif; ?>
  <?php if( is_array( $ignore_attribute ) ) foreach( $ignore_attribute as $i ): ?><oml:ignore_attribute><?php echo xmlEscape($i, force: true); ?></oml:ignore_attribute><?php endforeach; ?>
  <?php if ($version_label != null): ?><oml:version_label><?php echo xmlEscape($version_label, force: true); ?></oml:version_label><?php endif; ?>
  <?php if ($citation != null): ?><oml:citation><?php echo xmlEscape($citation, force: true); ?></oml:citation><?php endif; ?>
  <?php if( is_array( $tag ) ) foreach( $tag as $t ): ?><oml:tag><?php echo xmlEscape($t, force: true); ?></oml:tag><?php endforeach; ?>
  <?php if ($visibility != null): ?><oml:visibility><?php echo xmlEscape($visibility, force: true); ?></oml:visibility><?php endif; ?>
  <?php if ($original_data_url != null): ?><oml:original_data_url><?php echo xmlEscape($original_data_url, force: true); ?></oml:original_data_url><?php endif; ?>
  <?php if ($paper_url != null): ?><oml:paper_url><?php echo xmlEscape($paper_url, force: true); ?></oml:paper_url><?php endif; ?>
  <?php if (False and $minio_url != null): ?><oml:minio_url><?php echo xmlEscape($minio_url, force: true); ?></oml:minio_url><?php endif; ?>
  <oml:status><?php echo xmlEscape($status, force: true); ?></oml:status>
  <?php if ($processing_date != null): ?><oml:processing_date><?php echo xmlEscape($processing_date, force: true); ?></oml:processing_date><?php endif; ?>
  <?php if ($error != null): ?><oml:error><?php echo xmlEscape($error, force: true); ?></oml:error><?php endif; ?>
  <?php if ($warning != null): ?><oml:warning><?php echo xmlEscape($warning, force: true); ?></oml:warning><?php endif; ?>
  <oml:md5_checksum><?php echo xmlEscape($md5_checksum, force: true); ?></oml:md5_checksum>
</oml:data_set_description>
