<?php
trait T { public $a = [1, 2]; }
class C { use T;
 public $a = [1, 2]; }
echo "ok";
