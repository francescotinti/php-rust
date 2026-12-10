<?php
try { assert(0 && function() { #[Attr(1)] function f() {} #[A, B(x: 2)] class C { #[D] const X = 1; #[E] public function m(#[F] $p) {} } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
