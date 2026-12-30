<oml:authenticate xmlns:oml="http://openml.org/openml">
  <oml:session_hash><?php echo xmlEscape($hash); ?></oml:session_hash>
  <oml:valid_until><?php echo xmlEscape($until); ?></oml:valid_until>
  <oml:timezone><?php echo xmlEscape($timezonename); ?></oml:timezone>
</oml:authenticate>
