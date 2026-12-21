<?php
namespace foo {
function baz() {}
}
namespace bar {
function baz() {}
}
namespace {
use function foo\baz, bar\baz;
}
