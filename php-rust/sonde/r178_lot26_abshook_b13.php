<?php
interface I { public $prop { get; set; } }
class P { public $prop; }
class C extends P implements I { }
echo "ok";
