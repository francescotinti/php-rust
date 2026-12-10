<?php
namespace M; eval('namespace M; function g($p = 1, $q = 2) { return "$p:$q"; }'); echo g(q: 7), "\n"; echo \M\g(q: 8, p: 0), "\n"; try { echo undefined_here(q: 1); } catch (\Error $e) { echo $e->getMessage(), "\n"; } echo strlen(string: 'abc'), "\n";
