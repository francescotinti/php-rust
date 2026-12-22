<?php
trait T { public $a = 1; public static $s = "x"; protected ?int $n = null; }
class C { use T;
 public $a = 1; public static $s = "x"; protected ?int $n = null; }
echo "ok";
