<?php
enum Foo { case Bar; } echo serialize(Foo::Bar), "\n"; var_dump(Foo::Bar === unserialize(serialize(Foo::Bar)));
