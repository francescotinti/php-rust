<?php
interface I { public int $a { get; } }
class P { public int $a = 1; }
class B extends P implements I {}
echo "ok";
