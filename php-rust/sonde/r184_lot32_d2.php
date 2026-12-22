<?php
namespace N; function t(){ $a=1; return compact("a"); } \var_dump(t()); function u(){ extract(["z"=>5]); return $z; } \var_dump(u());
