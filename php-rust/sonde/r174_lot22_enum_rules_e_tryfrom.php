<?php
enum Foo: int { case A = 1; static function tryFrom(int|string $v): ?static {} } echo "x";
