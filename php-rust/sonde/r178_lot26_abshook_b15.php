<?php
interface I { public $prop { get; } }
interface J extends I { public $prop { set; } }
class C implements J { }
echo "ok";
