<?php
const V="x"; enum F:int{ case A=V; case C=3; } function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } } t(fn()=>F::A); t(fn()=>F::A); t(fn()=>F::C); t(fn()=>F::from(3)); t(fn()=>F::tryFrom(9)); t(fn()=>F::cases());
