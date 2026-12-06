<?php
trait T{abstract function m($a,$b=2);} class B{use T; function m($a=1,$b){}}
echo "#1 declared\n";
