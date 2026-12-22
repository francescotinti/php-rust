<?php
trait T { public $a = self::X; }
class C { const X = 1; use T;
 public $a = 1; }
echo "ok";
