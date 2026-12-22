<?php
interface I { public int $prop { get; } }
class C implements I {
 public function __construct(public readonly int $prop) {} }
echo "ok";
