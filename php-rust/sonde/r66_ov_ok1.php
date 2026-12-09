<?php
class P1 { function m() {} static function s() {} protected function pr() {} }
class C1 extends P1 { #[\Override] function m() {} #[\Override] static function s() {} #[\Override] protected function pr() {} }
interface I1 { function i(); }
class C2 implements I1 { #[\Override] function i() {} }
abstract class A1 { abstract function a(); }
class C3 extends A1 { #[\Override] function a() {} }
interface I0 { function z(); } interface I3 extends I0 { #[\Override] function z(); }
abstract class A2 implements I1 {} class C4 extends A2 { #[\Override] function i() {} }
trait T1 { #[\Override] function m() {} } class C5 extends P1 { use T1; }
class G1 { function __construct() {} } abstract class G2 { abstract function __construct(); } class G3 extends G2 { #[\Override] function __construct() {} }
interface IC { function __construct(); } class G4 implements IC { #[\Override] function __construct() {} }
enum E0 implements I1 { case A; #[\Override] function i() {} }
class C6 extends C1 { #[\OVERRIDE] function M() {} }
$o = new class extends P1 { #[\Override] function m() {} };
class Q1 { public $p; protected static $s; } class Q2 extends Q1 { #[\Override] public $p; #[\Override] protected static $s; }
class S1 { #[\Override] function __toString(): string { return 's'; } } interface S2 { #[\Override] function __toString(): string; }
echo "all ok\n";
