<?php
class A{public static int $s=self::K;const K='zz';} try{echo A::$s;}catch(Error $e){echo get_class($e),$e->getMessage();} try{new A;}catch(Error $e){echo get_class($e),$e->getMessage();}
