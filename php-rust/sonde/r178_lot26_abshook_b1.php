<?php
interface I { public $prop { get; set; } }
class C implements I { public $prop; }
echo "ok";
