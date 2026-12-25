<?php
try { assert(false && new class(1, x: 2) extends A implements I, J { use T; const X = 1; public $p = 1; function f() {} }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new #[A1, A2(1)] #[A3] readonly class { }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new class() {}); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { $x = new class { }; return new class(...$a) {}; }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new #[Attr(static function ($foo) { echo $foo; })] class {}); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }

