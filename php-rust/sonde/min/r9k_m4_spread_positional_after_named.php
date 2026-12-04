<?php
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
$g='f';
try { var_dump($g(...['a'=>1],...[2])); } catch (Error $e) { echo get_class($e),': ',$e->getMessage(),"\n"; }
try { var_dump($g(...['b'=>1],...[7])); } catch (Error $e) { echo get_class($e),': ',$e->getMessage(),"\n"; }
try { var_dump(f(...['a'=>1],...[2])); } catch (Error $e) { echo get_class($e),': ',$e->getMessage(),"\n"; }
