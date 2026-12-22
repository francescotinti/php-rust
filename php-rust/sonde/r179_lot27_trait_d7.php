<?php
class P { function method() {} }
trait TT { function method() {} }
class C extends P { use TT {
 TT::method as methodAlias;
 P::method insteadof TT; } }
