<?php
class K { #[\Deprecated("m")] function __get($n){ return 1; } #[\Deprecated] function __set($n,$v){} #[\Deprecated] function __isset($n){ return true; } #[\Deprecated] function __unset($n){} } $k=new K; $k->w; $k->w=1; isset($k->w); unset($k->w); $k->w ?? 1; echo "end";
