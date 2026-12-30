<oml:task_evaluations xmlns:oml="http://openml.org/openml">
  <oml:task_id><?php echo xmlEscape($task->task_id); ?></oml:task_id>
  <oml:task_name><?php echo 'Task '.$task->task_id; ?></oml:task_name>
  <oml:task_type_id><?php echo xmlEscape($task->ttid); ?></oml:task_type_id>
  <oml:input_data><?php echo xmlEscape($task->source_data); ?></oml:input_data>
  <oml:estimation_procedure><?php echo xmlEscape($estimation_procedure->name); ?></oml:estimation_procedure>
  <?php if( is_array($results) && count($results) ): ?>
    <?php foreach( $results as $rid => $values ): ?>
    <?php
      $interval_str = array_key_exists( 'interval_start', $values ) ?
        'interval_start="' . xmlEscape($values['interval_start']) . '" interval_end="' . xmlEscape($values['interval_end']) . '"' : '';
    ?>
    <oml:evaluation <?php echo xmlEscape($interval_str); ?>>
      <oml:run_id><?php echo xmlEscape($values['rid']); ?></oml:run_id>
      <oml:setup_id><?php echo xmlEscape($values['setup_id']); ?></oml:setup_id>
      <oml:flow_id><?php echo xmlEscape($values['implementation_id']); ?></oml:flow_id>
      <oml:flow><?php echo xmlEscape($values['implementation']); ?></oml:flow>
      <?php foreach( $values['measures'] as $name => $value ): ?>
      <oml:measure name="<?php echo xmlEscape($name);?>"><?php echo xmlEscape($value);?></oml:measure>
      <?php endforeach; ?>
    </oml:evaluation>
    <?php endforeach; ?>
  <?php endif; ?>
</oml:task_evaluations>
