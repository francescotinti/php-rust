<?php
class A{const BAD=NOPE;public static $s=1;public static $t=[PHP_INT_SIZE];} try{echo A::$s;}catch(Error $e){echo $e->getMessage();}try{echo A::$t[0];}catch(Error $e){echo $e->getMessage();}try{A::$s=2;}catch(Error $e){echo $e->getMessage();}
