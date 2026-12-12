<?php
#[AllowDynamicProperties] class D1 {} $d = new D1; $d->x = 1; class B1 { #[ReturnTypeWillChange] function count() { return 1; } } class P1 { function m() {} } class Q1 extends P1 { #[Override] function m() { return 5; } } var_dump($d, (new Q1)->m(), (new ReflectionMethod("Q1", "m"))->getAttributes()[0]->newInstance());
