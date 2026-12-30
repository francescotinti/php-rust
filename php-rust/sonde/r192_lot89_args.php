<?php
class D { function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } }
class N { function __destruct() { echo "N dies\n"; } }
function h() { throw new Exception("h"); }
try { new D(h()); } catch (Exception $e) { echo "caught\n"; }
try { $o = new D(1, h()); } catch (Exception $e) { echo "caught\n"; }
try { new N(h()); } catch (Exception $e) { echo "caught\n"; }
try { new D(new D(1), new D(h())); } catch (Exception $e) { echo "caught\n"; }
$cls = 'D'; try { new $cls(h()); } catch (Exception $e) { echo "caught\n"; }
try { new D(...[1, h()]); } catch (Exception $e) { echo "caught\n"; }
try { new D(x: h()); } catch (Exception $e) { echo "caught\n"; }
echo "end\n";
