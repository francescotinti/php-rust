<?php
class Foo { const BAR="bar"; } try { var_dump(Foo::{"class"}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } enum E { case A; } $n = "A"; var_dump(E::{$n}); try { var_dump(E::{7}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
