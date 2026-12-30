<oml:downvote xmlns:oml="http://openml.org/openml">
    <oml:user_id><?php echo xmlEscape($user_id); ?></oml:user_id>
    <oml:knowledge_type><?php echo xmlEscape($knowledge_type); ?></oml:knowledge_type>
    <oml:knowledge_id><?php echo xmlEscape($knowledge_id); ?></oml:knowledge_id>
    <oml:reason><?php echo xmlEscape($description); ?></oml:reason>
    <oml:reason_id><?php echo xmlEscape($reason_id); ?></oml:reason_id>
    <oml:original><?php echo xmlEscape($original); ?></oml:original>
    <?php if($count){ ?>
        <oml:count><?php echo xmlEscape($count); ?></oml:count>    
    <?php } ?>
</oml:downvote>