<?php
namespace N; trait T { function f(){ return __METHOD__; } } class M { use T; function m(){ return __METHOD__; } } function fn1(){ return __METHOD__; } var_dump((new M)->f(), (new M)->m(), fn1(), __METHOD__); trait U { function t(){ return __TRAIT__; } } class V { use U; } var_dump((new V)->t());
