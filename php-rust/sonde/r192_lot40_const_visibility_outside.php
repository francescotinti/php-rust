<?php
class Par { const PC="pc"; private const PPC="ppc"; protected const PRC="prc"; } foreach (["Par::PPC","Par::PRC","Par::PC","\\Par::PC","Nope::X"] as $s) { try { var_dump(constant($s)); } catch (Error $e) { echo $e->getMessage(),"\n"; } var_dump(defined($s)); }
