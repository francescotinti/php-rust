<?php
interface I { public $prop { get; } }
trait T { public $prop; }
class C implements I { use T; }
echo "ok";
