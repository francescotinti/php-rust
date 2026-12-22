<?php
trait T { public $same = true; }
class C { use T;
 public $same = true; }
echo "ok";
