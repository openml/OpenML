<oml:study xmlns:oml="http://openml.org/openml">
  <oml:id><?php echo xmlEscape($study->id); ?></oml:id>
  <?php if ($study->alias != null): ?><oml:alias><?php echo xmlEscape($study->alias); ?></oml:alias><?php endif; ?>
  <oml:main_entity_type><?php echo xmlEscape($study->main_entity_type); ?></oml:main_entity_type>
  <?php if ($study->benchmark_suite != null): ?><oml:benchmark_suite><?php echo xmlEscape($study->benchmark_suite); ?></oml:benchmark_suite><?php endif; ?>
  <oml:name><?php echo xmlEscape($study->name); ?></oml:name>
  <oml:description><?php echo xmlEscape($study->description); ?></oml:description>
  <oml:visibility><?php echo xmlEscape($study->visibility); ?></oml:visibility>
  <oml:status><?php echo xmlEscape($study->status); ?></oml:status>
  <oml:creation_date><?php echo dateXml($study->creation_date); ?></oml:creation_date>
  <oml:creator><?php echo xmlEscape($study->creator); ?></oml:creator>
  <?php if ($tags): /* legacy functionality. */ ?>
    <?php foreach($tags as $tag): ?>
    <oml:tag>
      <oml:name><?php echo xmlEscape($tag->tag); ?></oml:name>
      <?php if ($tag->window_start != null): ?>
      <oml:window_start><?php echo xmlEscape($tag->window_start); ?></oml:window_start> <!-- only entities tagged after this moment will be included in the study -->
      <?php endif; ?>
      <?php if ($tag->window_end != null): ?>
      <oml:window_end><?php echo xmlEscape($tag->window_end); ?></oml:window_end> <!-- only entities tagged before this moment will be included in the study -->
      <?php endif; ?>
      <oml:write_access><?php echo xmlEscape($tag->write_access); ?></oml:write_access>
    </oml:tag>
    <?php endforeach; ?>
  <?php endif; ?>
  
  <?php if (is_array($data)):?>
  <oml:data>
    <?php foreach($data as $data_id): ?>
    <oml:data_id><?php echo xmlEscape($data_id); ?></oml:data_id>
    <?php endforeach;?>
  </oml:data>
  <?php endif; ?>
  
  <?php if (is_array($tasks)):?>
  <oml:tasks>
    <?php foreach($tasks as $task_id): ?>
    <oml:task_id><?php echo xmlEscape($task_id); ?></oml:task_id>
    <?php endforeach;?>
  </oml:tasks>
  <?php endif; ?>
  
  <?php if (is_array($flows)): ?>
  <oml:flows>
    <?php foreach($flows as $flow_id): ?>
    <oml:flow_id><?php echo xmlEscape($flow_id); ?></oml:flow_id>
    <?php endforeach;?>
  </oml:flows>
  <?php endif; ?>
  
  <?php if (is_array($setups)): ?>
  <oml:setups>
    <?php foreach($setups as $setup_id): ?>
    <oml:setup_id><?php echo xmlEscape($setup_id); ?></oml:setup_id>
    <?php endforeach;?>
  </oml:setups>
  <?php endif; ?>
  
  <?php if (is_array($runs)): ?>
  <oml:runs>
    <?php foreach($runs as $run_id): ?>
    <oml:run_id><?php echo xmlEscape($run_id); ?></oml:run_id>
    <?php endforeach;?>
  </oml:runs>
  <?php endif; ?>
  
</oml:study>
