<?php
trait A {}
trait B { public function bar() {} }
class C { use A, B {
 A::bar insteadof B; } }
