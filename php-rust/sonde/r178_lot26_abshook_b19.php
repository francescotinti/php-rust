<?php
interface I { public $prop { &get; } }
class C implements I { }
echo "ok";
