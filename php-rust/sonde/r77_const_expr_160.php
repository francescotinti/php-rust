<?php
#[Attr(1, "a", [1, 2], Foo::BAR, new Baz(1, x: 2), self::class, name: PHP_EOL, cb: static function () { return 1; }, f: strlen(...))] class V8 { #[A1(self::X)] const X = 1; #[A2(V8::X + 1)] public $p = 2; #[A3] function m(#[A4(new stdClass)] $a = 1) {} } #[A5(E_ALL)] function v8() {} #[A6] enum V8e { #[A7(1)] case A; } echo "ok";
echo "Done\n";
