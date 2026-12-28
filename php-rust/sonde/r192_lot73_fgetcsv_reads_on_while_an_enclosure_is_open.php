<?php
$h = fopen('php://memory', 'w+'); fwrite($h, "a,b\n1,\"x\ny\",3\n\"p\"\"q\nr\",s\nz\n\"open\nnever closed\n"); rewind($h); while (($r = fgetcsv($h, null, ',', '"', '\\')) !== false) { echo json_encode($r), "\n"; } var_dump(feof($h));
