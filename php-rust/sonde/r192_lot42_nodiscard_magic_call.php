<?php
class Clazz { #[\NoDiscard] public function __call(string $name, array $args): int { echo "__call({$name})\n"; return 1; } #[\NoDiscard("why")] public static function __callStatic(string $name, array $args): int { echo "__callStatic({$name})\n"; return 2; } } $cls = new Clazz(); $cls->test(); Clazz::test(); $v = $cls->used(); (void)$cls->cast(); $w = Clazz::used2();
