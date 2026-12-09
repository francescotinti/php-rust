<?php
class P { final public $a = 1; } class C extends P { function m() { return $this->a; } } echo (new C)->m(), "\n";
