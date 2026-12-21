<?php
enum E: int { case A = -1; } $x = E::A; echo match($x) { E::A => "a" }, "\n"; var_dump($x instanceof BackedEnum, E::A->name);
