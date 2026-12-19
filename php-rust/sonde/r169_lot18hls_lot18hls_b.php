<?php
var_dump(highlight_string("<?php \$x = <<<'E'\n  t\t<&>\nE;\nif (\$x) { foo\\bar(1.5, 'q'); } /* c */ #[A] class K {}", true));
