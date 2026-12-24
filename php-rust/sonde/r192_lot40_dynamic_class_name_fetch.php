<?php
class Foo { const BAR="bar"; } $f="Foo"; $n="class"; var_dump($f::{$n}, Foo::{$n}); $b="BAR"; var_dump(Foo::{$b}); try { var_dump(Foo::{"class"}); } catch (Error $e) { echo $e->getMessage(); }
