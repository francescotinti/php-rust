<?php
trait T { public $a = "a"; }
class C { use T;
 public $a = 'a'; }
echo "ok";
