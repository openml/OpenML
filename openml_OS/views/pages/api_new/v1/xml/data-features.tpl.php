<oml:data_features xmlns:oml="http://openml.org/openml">
  <?php foreach( $features as $feature ): ?>
  <oml:feature>
    <oml:index><?php echo xmlEscape($feature->index); ?></oml:index>
    <oml:name><?php echo xmlEscape($feature->name, force: true); ?></oml:name>
    <oml:data_type><?php echo xmlEscape($feature->data_type); ?></oml:data_type>
    <?php if (is_array($index_ontologies)):
      if (array_key_exists($feature->index, $index_ontologies)): foreach($index_ontologies[$feature->index] as $value): ?>
        <oml:ontology><?php echo xmlEscape($value, force: true); ?></oml:ontology>
    <?php endforeach; endif; endif; ?>
    <?php if (array_key_exists($feature->index, $index_values)): foreach($index_values[$feature->index] as $value): ?>
      <oml:nominal_value><?php echo xmlEscape($value, force: true); ?></oml:nominal_value>
    <?php endforeach; endif; ?>
    <oml:is_target><?php echo xmlEscape($feature->is_target); ?></oml:is_target>
    <oml:is_ignore><?php echo xmlEscape($feature->is_ignore); ?></oml:is_ignore>
    <oml:is_row_identifier><?php echo xmlEscape($feature->is_row_identifier); ?></oml:is_row_identifier>
    <oml:number_of_missing_values><?php echo xmlEscape($feature->NumberOfMissingValues); ?></oml:number_of_missing_values>
  </oml:feature>
  <?php endforeach; ?>
</oml:data_features>
