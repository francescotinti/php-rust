<?php
function t2(&...$refs){ foreach($refs as &$r) $r++; } $x=0;$y=0; t2(x:$x,y:$y); var_dump($x,$y); $x=0;$y=0; t2($x,y:$y); var_dump($x,$y); $a=[1,2]; t2(k: $a[0], z: $a[1]); var_dump($a); function v(...$vals){ foreach($vals as &$r) $r++; } $q=1; v(k: $q); var_dump($q);
