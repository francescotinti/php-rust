<?php
enum Foo { case Bar; case Quux; } $b = unserialize('E:7:"Foo:Bar";'); var_dump($b, $b === Foo::Bar, unserialize('E:8:"Foo:Quux";'));
