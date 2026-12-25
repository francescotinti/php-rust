<?php
try { assert(false && new class { public $prop1 { get; set; } public $prop2 { get { return parent::$prop1::get(); } final set { echo 'Foo'; $this->prop1 = 42; } } public $prop3 = 1 { get => 42; } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new class { public function __construct(#[Foo] public private(set) bool $boolVal = false { final set => $this->boolVal = 1; }, public $y { get => 1; set { } }) {} }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { enum E { const A = 1; case X; #[A] #[B(1)] case Y; } abstract class Q { public function __construct(private readonly int $a { get => 1; }, #[X] $b = [1]) {} public $h = [1, 2] { get => $this->h; set { $this->h = $value; } } } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }

