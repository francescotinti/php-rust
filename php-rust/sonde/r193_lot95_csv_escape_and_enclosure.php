<?php
foreach([['a"b','c d',"e\\\"f"],['x','',"q,r"],["n\nl",'\\','"']] as $r){ foreach([['"','\\'],['"',''],["'",'\\'],['"','"']] as [$q,$e]){ $h=fopen('php://memory','w+'); var_dump(fputcsv($h,$r,',',$q,$e)); rewind($h); echo stream_get_contents($h); rewind($h); echo json_encode(fgetcsv($h,null,',',$q,$e)),"\n"; } }
