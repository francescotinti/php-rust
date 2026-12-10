<?php
class V2 { const H = <<<EOT
  plain heredoc
  EOT; const N = <<<'EOT'
  now $doc
  EOT; public $p = <<<EOT
  x
  EOT; } var_dump(V2::H, V2::N, (new V2)->p);
echo "Done\n";
