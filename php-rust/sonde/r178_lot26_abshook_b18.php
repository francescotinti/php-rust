<?php
interface I { public $prop { get; } }
enum E implements I { case A; }
echo "ok";
