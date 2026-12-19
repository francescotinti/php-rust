//! S-195, lot 17: a property write through a string offset says "as an object"
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn soo_a() {
    check(r##"$str = "x"; try { $str[0]->bar = "xyz"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $str[0]->bar[1] = "bang"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $str[0]->bar += 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { ++$str[0]->bar; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $str[0][1] = "q"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot use string offset as an object
Error: Cannot use string offset as an object
Error: Cannot use string offset as an object
Error: Cannot use string offset as an object
Error: Cannot use string offset as an array"##, 0);
}

#[test]
fn soo_b() {
    check(r##"$a = ["s" => "x"]; try { $a["s"][0]->p = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $a["s"][0][0] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot use string offset as an object
Error: Cannot use string offset as an array"##, 0);
}
