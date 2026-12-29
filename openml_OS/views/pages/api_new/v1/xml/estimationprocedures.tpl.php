<oml:estimationprocedures xmlns:oml="http://openml.org/openml">
  <?php foreach($eps as $ep): ?>
  <oml:estimationprocedure>
    <oml:id><?php echo xmlEscape($ep->id); ?></oml:id>
    <oml:ttid><?php echo xmlEscape($ep->ttid); ?></oml:ttid>
    <oml:name><?php echo xmlEscape($ep->name); ?></oml:name>
    <oml:type><?php echo xmlEscape($ep->type); ?></oml:type>
    <?php if( property_exists( $ep, 'repeats' ) && $ep->repeats !== null ): ?><oml:repeats><?php echo xmlEscape($ep->repeats); ?></oml:repeats> <?php endif; ?>
    <?php if( property_exists( $ep, 'folds' ) && $ep->folds !== null ): ?><oml:folds><?php echo xmlEscape($ep->folds); ?></oml:folds><?php endif; ?>
    <?php if( property_exists( $ep, 'percentage' ) && $ep->percentage !== null ): ?><oml:percentage><?php echo xmlEscape($ep->percentage); ?></oml:percentage><?php endif; ?>
    <?php if( property_exists( $ep, 'stratified_sampling' ) && $ep->stratified_sampling !== null ): ?><oml:stratified_sampling><?php echo xmlEscape($ep->stratified_sampling); ?></oml:stratified_sampling><?php endif; ?>
  </oml:estimationprocedure>
  <?php endforeach; ?>
</oml:estimationprocedures>
