<?php
echo "x\n";
trait T { public $same = true; }
class C { use T;
 public $same = 2; }
