<?php
abstract class A { public abstract $prop { get; set; } }
class B extends A { public $prop { get => 1; } }
echo "ok";
