<?php
interface I { public int $a { get; } }
interface J { public int|string $a { get; } }
class B implements I, J {
 public int $a = 1; }
echo "ok";
