<?php
interface I { public int $prop { set; } }
interface J extends I {}
class C implements J {
 public protected(set) int $prop = 1; }
