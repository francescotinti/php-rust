<?php
trait T { public $a = -1; }
class C { use T;
 public $a = -1; }
echo "ok";
