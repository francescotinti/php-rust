<?php
interface HasV { public static function from(int|string $v): static; public static function cases(): array; } enum Z: int implements HasV { case A = 1; } echo Z::from(1)->name, count(Z::cases());
