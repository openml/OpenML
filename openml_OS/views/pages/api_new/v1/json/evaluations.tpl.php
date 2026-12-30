{"evaluations":{"evaluation":[
  <?php $first = TRUE;
        foreach( $evaluations as $e ):
          echo ($first ? "" : ",");
          $first = FALSE; ?>
  {"run_id":<?php echo $e->rid; ?>,
   "task_id":<?php echo $e->task_id; ?>,
   "setup_id":<?php echo $e->sid; ?>,
   "flow_id":<?php echo $e->implementation_id; ?>,
   "flow_name":"<?php echo jsonEscape($e->fullName); ?>",
   <?php if (property_exists($e, 'parameters')): ?>
   "parameters": [
     <?php for($i = 0; $i < count($e->parameters); ++$i): ?>
       <?php $p = $e->parameters[$i];
             if ($i>0) echo ","; ?>
       {"id": <?php echo $p->id; ?>,
		   "flow_id": <?php echo $p->implementation_id; ?>,
		   "flow_name": "<?php echo jsonEscape($p->flow_name, force: true); ?>",
		   "full_name": "<?php echo jsonEscape($p->flow_fullName, force: true) . '_' . jsonEscape($p->name, force: true); ?>",
		   "parameter_name": "<?php echo jsonEscape($p->name, force: true); ?>",
		   "data_type": "<?php echo jsonEscape($p->dataType, force: true); ?>",
		   "default_value": "<?php echo jsonEscape($p->defaultValue, force: true); ?>",
		   "value": "<?php echo jsonEscape($p->value, force: true); ?>"}
     <?php endfor; ?>
   ],
   <?php endif; ?>
   "data_name":"<?php echo jsonEscape($e->name); ?>",
   "function":"<?php echo jsonEscape($e->{'function'}); ?>",
   "upload_time":"<?php echo jsonEscape($e->start_time); ?>"
   <?php if($e->value != null): ?>,"value":<?php echo $e->value; ?><?php endif; ?>
   <?php if($e->array_data != null): ?>,"array_data":<?php echo quote_array_strings($e->array_data); ?><?php endif; ?>
  }
  <?php endforeach; ?>
  ]}
}
