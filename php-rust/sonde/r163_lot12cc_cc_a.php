<?php
class Foo { const BAR="bar"; } foreach ([42, null, 1.5, true, [], new stdClass, "BAR", "NOPE", ""] as $c) { try { var_dump(Foo::{$c}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } $o = new Foo; $c = "BAR"; var_dump($o::{$c}); $r = &$c; var_dump(Foo::{$r});
