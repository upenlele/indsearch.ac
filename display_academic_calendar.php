<!DOCTYPE html>
<html>
<body>

<?php
  $file = 'data/IndSearch Academic Calendar MBA 2018-19 Sem II & IV.pdf';
  $filename = 'IndSearch Academic Calendar MBA 2018-19 Sem II & IV.pdf';
  header('Content-type: application/pdf');
  header('Content-Disposition: inline; filename="' . $filename . '"');
  header('Content-Transfer-Encoding: binary');
  header('Accept-Ranges: bytes');
  @readfile($file);
?>

</body>
</html>