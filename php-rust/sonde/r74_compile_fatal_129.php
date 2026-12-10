<?php
declare(ticks=1) { echo 1; } if (1): echo 2; endif; while (0): break; endwhile; foreach ([] as $q): continue; endforeach;
echo "Done\n";
