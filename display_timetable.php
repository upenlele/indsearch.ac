<!DOCTYPE html>
<html>
<body>

<?php
  $file = 'data/Time tables post MT II 2018.pdf';
  $filename = 'Time tables post MT II 2018.pdf';
  header('Content-type: application/pdf');
  header('Content-Disposition: inline; filename="' . $filename . '"');
  header('Content-Transfer-Encoding: binary');
  header('Accept-Ranges: bytes');
  @readfile($file);
?>

</body>
</html>