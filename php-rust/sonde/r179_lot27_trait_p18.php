<?php
trait T { public static $a = 1; }
class C { use T;
 public static $a = 1; }
echo "ok";
