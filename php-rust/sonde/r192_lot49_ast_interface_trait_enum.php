<?php
try { assert(false && function () { enum Foo { case Bar; } #[EnumAttr] enum IntFoo: int implements I { #[CaseAttr] case Bar = 1 << 0; case Baz = 1 << 1; const X = self::Bar; use T; public function self() { return $this; } public static function s(): static { return self::Bar; } } enum S: string { case A = 'a'; } return false; }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { #[A1] class Test1 { #[A1] #[A2] public const FOO = 'foo'; #[A2] public $x; #[A3] function a() { } } #[A2] interface Test2 { } #[A3] trait Test3 { } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { interface I { public $x { get; } public string $y { set; } } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { final readonly class R { } abstract class Q { abstract public $x { get; } abstract function f(); final protected static function g() {} } enum E: string implements I, J { } interface K { } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }

