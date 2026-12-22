<?php
interface I { public int $prop { get; set; } }
abstract class C implements I {
 public private(set) int $prop = 1; }
