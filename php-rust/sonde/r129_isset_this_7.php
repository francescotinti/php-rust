<?php
class A { function m() { echo isset($this) ? get_class($this) : "no"; } } (new A)->m(); A::m(...); $c = Closure::bind(function() { return isset($this) ? "y" : "n"; }, null, A::class); echo $c();
