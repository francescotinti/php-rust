<?php
interface I { public $prop { get; } }
$o = new class implements I { };
echo "ok";
