<?php
class K { #[\Deprecated] function __call($n,$a){ return $n; } #[\Deprecated(since: "1.2")] static function __callStatic($n,$a){ return $n; } } $k=new K; $k->zz(); K::q(); call_user_func([$k,'viaCuf']); call_user_func('K::st'); $k->__call('x',[]); echo "end";
