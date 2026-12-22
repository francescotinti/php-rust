<?php
interface I { public $prop { get; set; } }
class P { public $prop { get => 1; } }
class C extends P implements I { }
echo "ok";
