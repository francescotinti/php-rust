<?php
class A { public $p { get => 1; } }
class B extends A {
    function f() {
        return 1 +
            parent::$p::get();
    }
}
