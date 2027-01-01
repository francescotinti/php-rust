<?php
namespace FOO { const BAR="ns"; const E_ALL="nsE"; } namespace { const BAR="global"; } namespace foo { var_dump(BAR,E_ALL,\BAR,\E_ALL); } namespace Foo\Baz { const Q=1; const Q=2; var_dump(BAR); } namespace { define("FOO\\Baz\\Q",3); }
