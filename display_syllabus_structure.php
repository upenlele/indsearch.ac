<!DOCTYPE html>
<html>
<body>

<?php
  $file = 'data/MBA Syllabus Structure-2018.pdf';
  $filename = 'MBA Syllabus Structure-2018.pdf';
  header('Content-type: application/pdf');
  header('Content-Disposition: inline; filename="' . $filename . '"');
  header('Content-Transfer-Encoding: binary');
  header('Accept-Ranges: bytes');
  @readfile($file);
?>

</body>
</html>