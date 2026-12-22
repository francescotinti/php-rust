<?php
abstract class A { public abstract $prop { get; set; } }
abstract class M extends A { public $prop { get => 1; } }
class B extends M { public $prop { set {} } }
echo "ok";
