<?php
$b = array(1=>'one', 2=>'two'); $a =& $b; $current = "current"; $next = "next"; echo $current($a)."\n"; $next($a); echo $current($a)."\n"; var_dump(array_map('current', [[1], [2]])); $x = [1,2,3]; var_dump(array_map('next', [$x]));
