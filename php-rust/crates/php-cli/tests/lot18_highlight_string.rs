//! S-195, lot 18: highlight_string() colours the tokens of a source
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18hls_a() {
    check(r##"highlight_string('<?php echo "a", 1 + $b; // c' . "\n" . 'function f() { return __LINE__; } ?>' . "\n<b>html</b>"); echo "\n"; var_dump(highlight_string("no php here", true));"##, r##"<pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo </span><span style="color: #DD0000">"a"</span><span style="color: #007700">, </span><span style="color: #0000BB">1 </span><span style="color: #007700">+ </span><span style="color: #0000BB">$b</span><span style="color: #007700">; </span><span style="color: #FF8000">// c
</span><span style="color: #007700">function </span><span style="color: #0000BB">f</span><span style="color: #007700">() { return </span><span style="color: #0000BB">__LINE__</span><span style="color: #007700">; } </span><span style="color: #0000BB">?&gt;
</span>&lt;b&gt;html&lt;/b&gt;</code></pre>
string(58) "<pre><code style="color: #000000">no php here</code></pre>""##, 0);
}

#[test]
fn lot18hls_b() {
    check(r##"var_dump(highlight_string("<?php \$x = <<<'E'\n  t\t<&>\nE;\nif (\$x) { foo\\bar(1.5, 'q'); } /* c */ #[A] class K {}", true));"##, r##"string(803) "<pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php $x </span><span style="color: #007700">= &lt;&lt;&lt;'E'
</span><span style="color: #DD0000">  t    &lt;&amp;&gt;
</span><span style="color: #007700">E;
if (</span><span style="color: #0000BB">$x</span><span style="color: #007700">) { </span><span style="color: #0000BB">foo\bar</span><span style="color: #007700">(</span><span style="color: #0000BB">1.5</span><span style="color: #007700">, </span><span style="color: #DD0000">'q'</span><span style="color: #007700">); } </span><span style="color: #FF8000">/* c */ </span><span style="color: #007700">#[</span><span style="color: #0000BB">A</span><span style="color: #007700">] class </span><span style="color: #0000BB">K </span><span style="color: #007700">{}</span></code></pre>""##, 0);
}
