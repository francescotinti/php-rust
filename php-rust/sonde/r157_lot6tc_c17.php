<?php
namespace N; trait T { const C = "a"; } echo "pre\n"; class A { use T; const C = "b"; } echo "post\n";
