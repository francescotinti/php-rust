<?php
trait T { public $a = 1 + 1; }
class C { use T;
 public $a = 2; }
echo "ok";
