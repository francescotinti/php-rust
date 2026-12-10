<?php
abstract class Gx { abstract function f(): static; static function g() { return static function () { return new static; }; } } echo "ok";
echo "Done\n";
