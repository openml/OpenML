<oml:downvotes xmlns:oml="http://openml.org/openml">
  <?php foreach( $downvotes as $downvote ): ?>
  <oml:downvote>
    <oml:user_id><?php echo xmlEscape($downvote->user_id); ?></oml:user_id>
    <oml:knowledge_type><?php echo xmlEscape($downvote->knowledge_type); ?></oml:knowledge_type>
    <oml:knowledge_id><?php echo xmlEscape($downvote->knowledge_id); ?></oml:knowledge_id>
    <oml:reason><?php echo xmlEscape($downvote->description); ?></oml:reason>
    <oml:reason_id><?php echo xmlEscape($downvote->reason_id); ?></oml:reason_id>
    <oml:original><?php echo xmlEscape($downvote->original); ?></oml:original>
    <?php if($downvote->count){ ?>
        <oml:count><?php echo xmlEscape($downvote->count); ?></oml:count>    
    <?php } ?>
  </oml:downvote>
  <?php endforeach; ?>
</oml:downvotes>

