<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$n:$s@$l]"; return true; });
enum Su: int { case A = 1; #[\Deprecated] case B = 2; #[\Deprecated('use A', since: '2.0')] case C = 3; static function pick() { return self::B; } }
echo Su::A->name, "\n";
echo Su::B->name, "\n";
echo Su::C->value, "\n";
echo Su::pick()->name, "\n";
$n = 'B'; echo constant("Su::$n")->name, Su::{$n}->name, "\n";
$c = 'Su'; echo $c::B->value, "\n";
echo Su::from(2)->name, count(Su::cases()), "\n";
echo match (Su::A) { Su::A => 'a', Su::B => 'b' }, "\n";
