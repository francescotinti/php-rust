<?php $g=(function(){ try { yield 1; } catch(Exception $e){ echo "c"; yield 2; } })(); echo $g->current(); echo $g->throw(new Exception('x')),"
";