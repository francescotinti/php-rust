<?php
interface I { public int $prop { get; } }
class C implements I {
 public private(set) int $prop = 1; }
echo "ok";
