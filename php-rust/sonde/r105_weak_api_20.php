<?php
class D { function __destruct() { echo "D\n"; } } $o = new D; $r = WeakReference::create($o); $o = null; echo "after\n"; var_dump($r->get());
