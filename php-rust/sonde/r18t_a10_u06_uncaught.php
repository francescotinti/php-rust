<?php
class C{function m(...$r){return $r;}}
(new C)->m(...['a'=>1],...['a'=>2]);
