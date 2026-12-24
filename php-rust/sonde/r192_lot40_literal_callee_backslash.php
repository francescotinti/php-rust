<?php
namespace Foo; try { ("\\bar")(); } catch (\Error $e) { echo $e->getMessage(),"\n"; } $f="\\bar"; try { $f(); } catch (\Error $e) { echo $e->getMessage(),"\n"; } function baz(){ return "baz"; } echo ("\\Foo\\baz")(), ("\\strtoupper")("x");
