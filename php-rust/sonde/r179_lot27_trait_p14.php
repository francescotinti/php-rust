<?php
trait T { public $a = "x"; }
class P { public $a = "y"; }
class C extends P { use T; }
echo "ok";
