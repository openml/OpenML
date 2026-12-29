<oml:tasks xmlns:oml="http://openml.org/openml">
  <?php foreach ($tasks as $task): ?>
  <oml:task>
    <oml:task_id><?php echo xmlEscape($task->task_id); ?></oml:task_id>
    <oml:task_type_id><?php echo xmlEscape($task->ttid); ?></oml:task_type_id>
    <oml:task_type><?php echo xmlEscape($task->name); ?></oml:task_type>
    <oml:did><?php echo xmlEscape($task->did); ?></oml:did>
    <oml:name><?php echo xmlEscape($task->dataset_name); ?></oml:name>
    <oml:status><?php echo xmlEscape($task->status); ?></oml:status>
    <oml:format><?php echo xmlEscape($task->format); ?></oml:format>
  <?php if ($task->task_inputs):
    $inputs = json_decode($task->task_inputs);
    foreach ($inputs as $key => $value): ?>
      <oml:input name="<?php echo xmlEscape($key); ?>"><?php echo xmlEscape($value, force: true); ?></oml:input>
  <?php endforeach; endif; ?>
  <?php if ($task->task_qualities):
    $qualities = json_decode($task->task_qualities);
    foreach ($qualities as $key => $value): ?>
      <oml:quality name="<?php echo xmlEscape($key); ?>"><?php echo xmlEscape($value); ?></oml:quality>
  <?php endforeach; endif; ?>
  </oml:task>
  <?php endforeach; ?>
</oml:tasks>
