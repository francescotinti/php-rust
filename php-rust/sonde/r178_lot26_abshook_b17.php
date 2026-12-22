<?php
interface I { public $prop { get; } }
class C implements I { function __construct(public $prop) {} }
echo "ok";
