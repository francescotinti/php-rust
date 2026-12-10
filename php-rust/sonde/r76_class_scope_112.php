<?php
class Fx { public static function make(): static { return new static(); } public function with(): static { $c = clone $this; return $c; } } echo get_class(Fx::make()->with());
echo "Done\n";
