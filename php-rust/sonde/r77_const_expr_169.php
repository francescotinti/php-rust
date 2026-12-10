<?php
enum Vm: int { case A = 1; case B = self::A->value + 1; case C = 1 << 3; case D = Vm::C->value | 1; const X = [self::A, self::B]; const Y = self::A->value ?? 0; } echo Vm::B->value, Vm::D->value;
echo "Done\n";
