<?php
trait T1 { public $a = 1; }
trait T2 { use T1; public $a = 2; }
echo "ok";
