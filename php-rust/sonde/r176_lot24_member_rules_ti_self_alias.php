<?php
trait SomeTrait {
public function foobar() {}
}
class Test {
use SomeTrait {
self::foobar as x;
}
}
