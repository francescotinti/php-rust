<?php
$FOO="v"; define("FOO","FOO");
$b = <<<X
T
T
${
FOO
}
U ${FOO} ${ FOO }
X;
echo $b,"\n";
echo "${
 FOO
}|${FOO}|${ FOO }\n";
assert(1 || "${var}");
echo "end\n";
