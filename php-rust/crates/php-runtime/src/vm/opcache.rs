//! S-195 lot 51 — Zend OPcache as the CLI of the oracle shows it: the extension is loaded and switched off
//! (`opcache.enable_cli=0`). Nothing is cached here either, so the directives exist with Zend's defaults and the
//! functions answer what they answer when the cache never started. (User decision of 25/12: inert shells.)

use super::*;

/// (directive without the `opcache.` prefix, default, changeable by ini_set, how opcache_get_configuration shows it:
/// b = bool, i = int, s = string, m = megabytes as bytes, z = size as bytes, p = percent as a fraction, f = float)
pub(in crate::vm) const DIRECTIVES: &[(&str, &str, bool, u8)] = &[
    ("enable", "1", true, b'b'),
    ("enable_cli", "0", false, b'b'),
    ("use_cwd", "1", false, b'b'),
    ("validate_timestamps", "1", true, b'b'),
    ("validate_permission", "0", false, b'b'),
    ("validate_root", "0", false, b'b'),
    ("dups_fix", "0", true, b'b'),
    ("revalidate_path", "0", true, b'b'),
    ("log_verbosity_level", "1", false, b'i'),
    ("memory_consumption", "128", false, b'm'),
    ("interned_strings_buffer", "8", false, b'i'),
    ("max_accelerated_files", "10000", false, b'i'),
    ("max_wasted_percentage", "5", false, b'p'),
    ("force_restart_timeout", "180", false, b'i'),
    ("revalidate_freq", "2", true, b'i'),
    ("preferred_memory_model", "", false, b's'),
    ("blacklist_filename", "", false, b's'),
    ("max_file_size", "0", false, b'i'),
    ("error_log", "", false, b's'),
    ("protect_memory", "0", false, b'b'),
    ("save_comments", "1", false, b'b'),
    ("record_warnings", "0", false, b'b'),
    ("enable_file_override", "0", false, b'b'),
    ("optimization_level", "0x7FFEBFFF", false, b'i'),
    ("lockfile_path", "/tmp", false, b's'),
    ("file_cache", "", false, b's'),
    ("file_cache_read_only", "0", false, b'b'),
    ("file_cache_only", "0", false, b'b'),
    ("file_cache_consistency_checks", "1", false, b'b'),
    ("file_update_protection", "2", true, b'i'),
    ("opt_debug_level", "0", false, b'i'),
    ("restrict_api", "", false, b's'),
    ("huge_code_pages", "0", false, b'b'),
    ("preload", "", false, b's'),
    ("preload_user", "", false, b's'),
    ("jit", "disable", true, b's'),
    ("jit_buffer_size", "64M", false, b'z'),
    ("jit_debug", "0", true, b'i'),
    ("jit_bisect_limit", "0", true, b'i'),
    ("jit_blacklist_root_trace", "16", true, b'i'),
    ("jit_blacklist_side_trace", "8", true, b'i'),
    ("jit_hot_func", "127", false, b'i'),
    ("jit_hot_loop", "61", false, b'i'),
    ("jit_hot_return", "8", false, b'i'),
    ("jit_hot_side_exit", "8", true, b'i'),
    ("jit_max_exit_counters", "8192", false, b'i'),
    ("jit_max_loop_unrolls", "8", true, b'i'),
    ("jit_max_polymorphic_calls", "2", true, b'i'),
    ("jit_max_recursive_calls", "2", true, b'i'),
    ("jit_max_recursive_returns", "2", true, b'i'),
    ("jit_max_root_traces", "1024", false, b'i'),
    ("jit_max_side_traces", "128", false, b'i'),
    ("jit_prof_threshold", "0.005", true, b'f'),
    ("jit_max_trace_length", "1024", true, b'i'),
];

impl Vm<'_> {
    pub(in crate::vm) fn ho_opcache_compile_file(&mut self) -> Result<Zval, PhpError> {
        self.diags.push(Diag::Notice("Zend OPcache has not been properly started, can't compile file".to_string()));
        Ok(Zval::Bool(false))
    }

    pub(in crate::vm) fn ho_opcache_get_configuration(&mut self) -> Result<Zval, PhpError> {
        let st = |s: &[u8]| Zval::Str(PhpStr::new(s.to_vec()));
        let key = |s: &str| Key::Str(PhpStr::new(s.as_bytes().to_vec()));
        let mut dirs = PhpArray::new();
        for (name, _, _, kind) in DIRECTIVES {
            let full = format!("opcache.{name}");
            let raw = self.ini.get(full.as_bytes()).unwrap_or(b"").to_vec();
            let long = if raw.starts_with(b"0x") { i64::from_str_radix(&String::from_utf8_lossy(&raw[2..]), 16).unwrap_or(0) } else { self.ini.get_long(full.as_bytes()) };
            let float = String::from_utf8_lossy(&raw).trim().parse::<f64>().unwrap_or(0.0);
            let v = match kind {
                b'b' => Zval::Bool(self.ini.get_bool(full.as_bytes())),
                b'i' => Zval::Long(long),
                b'z' => Zval::Long(long << match raw.last().map(u8::to_ascii_lowercase) { Some(b'k') => 10, Some(b'm') => 20, Some(b'g') => 30, _ => 0 }),
                b'm' => Zval::Long(long << 20),
                b'p' => Zval::Double(float / 100.0),
                b'f' => Zval::Double(float),
                _ => st(&raw),
            };
            dirs.insert(key(&full), v);
        }
        let mut version = PhpArray::new();
        version.insert(key("version"), st(b"8.5.7"));
        version.insert(key("opcache_product_name"), st(b"Zend OPcache"));
        let mut out = PhpArray::new();
        out.insert(key("directives"), Zval::Array(Rc::new(dirs)));
        out.insert(key("version"), Zval::Array(Rc::new(version)));
        out.insert(key("blacklist"), Zval::Array(Rc::new(PhpArray::new())));
        Ok(Zval::Array(Rc::new(out)))
    }
}
