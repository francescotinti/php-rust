<?php
enum Foo { case Bar; } try { echo match(Foo::Bar) { 9 => 1 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; }
