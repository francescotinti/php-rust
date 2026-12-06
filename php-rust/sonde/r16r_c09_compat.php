<?php
trait T{abstract function m($a=1,$b);} class B{use T; function m($a,$b=2){}}
echo "#1 declared\n";
