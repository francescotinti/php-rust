<?php
enum Foo: int { case A = 1 << 0; case B = 1 << 1; case C = 1 << 2; } var_dump(Foo::A->value, Foo::B->value, Foo::from(4), Foo::tryFrom(8), Foo::cases());
