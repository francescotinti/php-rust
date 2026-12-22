<?php
trait T { public $a; }
class C { use T;
 public $a = null; }
echo "ok";
