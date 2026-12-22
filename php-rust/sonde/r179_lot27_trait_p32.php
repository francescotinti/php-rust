<?php
trait T { public $a = 1; }
class C { use T; }
class D extends C { public $a = 2; }
echo "ok";
