//! A compile-time Fatal of a unit loaded at run time (eval, include): Zend's
//! E_COMPILE_ERROR bail-out, located in the unit being compiled (S-195, form 88).

use super::*;

impl Vm<'_> {
    /// 'message' with a leading \x01 is an error Zend's parser throws: no trace.
    #[cold]
    #[inline(never)]
    pub(super) fn unit_lower_fatal(&mut self, file: &[u8], message: String, line: Line) -> PhpError {
        // What Zend's parser and compiler THROW (\x02 a ParseError, \x01 a CompileError) the caller may catch.
        let class: Option<&[u8]> = match message.chars().next() {
            Some('\u{2}') => Some(b"parseerror"),
            Some('\u{1}') => Some(b"compileerror"),
            _ => None,
        };
        if let Some(cid) = class.and_then(|c| self.class_index.get(c).copied()) {
            return match self.synthesize_throwable_at(cid, &message[1..], Some((file.to_vec(), line))) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            };
        }
        let trace = String::from_utf8_lossy(&self.capture_trace().1).into_owned();
        self.fatal_line = line;
        PhpError::FatalAt { msg: message.trim_start_matches(['\u{1}', '\u{2}']).to_string(), file: file.into(), line, trace }
    }

    /// The autoload of a supertype of class `me`, which waits in the making meanwhile.
    pub(super) fn autoload_super(&mut self, me: &[u8], missing: &[u8]) -> Result<bool, PhpError> {
        crate::lsp_check::wire::making(Some((me, missing)));
        let loaded = self.resolve_name_autoload(missing);
        crate::lsp_check::wire::making(None);
        loaded
    }

    /// «During inheritance of B, while autoloading Y: Uncaught …»: what the autoloader threw is not catchable.
    fn variance_thrown(&mut self, me: &[u8], n: &str, o: &Rc<RefCell<Object>>, file: &[u8], line: Line) -> PhpError {
        let b = o.borrow();
        let text = |k: &[u8]| match b.props.get(k) {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => String::new(),
        };
        let class = String::from_utf8_lossy(&self.classes[b.class_id as usize].name).into_owned();
        let (message, at) = (text(b"message"), match b.props.get(b"line") { Some(Zval::Long(l)) => *l, _ => 0 });
        let trace = match b.props.get(self.host_prop_key(b.class_id as usize, b"traceString").as_slice()) {
            Some(Zval::Str(s)) => String::from_utf8_lossy(s.as_bytes()).into_owned(),
            _ => "#0 {main}".to_string(),
        };
        let label = if message.is_empty() { class } else { format!("{class}: {message}") };
        let msg = format!("During inheritance of {}, while autoloading {n}: Uncaught {label} in {}:{at}\nStack trace:\n{trace}", String::from_utf8_lossy(me), text(b"file"));
        drop(b);
        self.fatal_line = line;
        PhpError::FatalAt { msg, file: file.into(), line, trace: String::new() }
    }

    /// A variance check the lowering left open (`name\x03…\x03message`) on a class that is now declared: Zend
    /// autoloads the classes the check could not resolve, then judges. Still unknown: the Fatal.
    #[cold]
    #[inline(never)]
    pub(super) fn variance_settle(&mut self, me: &[u8], file: &[u8], snippet: &[u8], line: Line, open: &str) -> Result<(), PhpError> {
        crate::lsp_check::wire::silent(false);
        let known = |vm: &Self, n: &str| vm.class_index.contains_key(n.to_ascii_lowercase().as_bytes());
        let mut attempted: rustc_hash::FxHashSet<String> = Default::default();
        let mut open = open.to_string();
        // (The lowering stops at the first open check: each round loads the classes of one more.)
        let (message, at) = loop {
            let names = open.rsplit_once('\u{3}').map_or("", |p| p.0);
            let names: Vec<&str> = names.split('\u{3}').filter(|n| !n.is_empty()).collect();
            for n in &names {
                if attempted.insert(n.to_ascii_lowercase()) && !known(self, n) {
                    match self.resolve_name_autoload(n.as_bytes()) {
                        Err(PhpError::Thrown(Zval::Object(o))) => return Err(self.variance_thrown(me, n, &o, file, line)),
                        other => drop(other?),
                    }
                }
            }
            let verdict = crate::lower_source_seeded(file, snippet, &self.seed_classes, self.seed_static, &self.seed_traits, &self.seed_globals, &self.seed_aliases, &|k| self.class_index.get(k).copied(), &self.seed_conditional, crate::DeferPolicy::No);
            let Err(crate::LowerError::Fatal { message: now, line: at }) = verdict else { return Ok(()) };
            match now.strip_prefix('\u{3}') {
                Some(again) => {
                    let again_names = again.rsplit_once('\u{3}').map_or("", |p| p.0);
                    // A class the VM has and the lowering does not see: no verdict.
                    if again_names.split('\u{3}').any(|n| !n.is_empty() && known(self, n)) {
                        return Ok(());
                    }
                    if again_names.split('\u{3}').any(|n| !n.is_empty() && !attempted.contains(&n.to_ascii_lowercase())) {
                        open = again.to_string();
                        continue;
                    }
                    break (again.rsplit_once('\u{3}').map_or(again, |p| p.1).to_string(), at);
                }
                None => break (now, at),
            }
        };
        // (Only what the variance check says: the class is declared, any other rule has passed.)
        if !["Could not check compatibility", "Declaration of ", "Type of "].iter().any(|p| message.starts_with(p)) {
            return Ok(());
        }
        let line = if at > 0 { at } else { line };
        self.fatal_line = line;
        Err(PhpError::FatalAt { msg: message, file: file.into(), line, trace: String::from_utf8_lossy(&self.capture_trace().1).into_owned() })
    }

    /// The same for eval(): the unit is named after the calling line.
    #[cold]
    #[inline(never)]
    pub(super) fn eval_lower_fatal(&mut self, message: String, line: Line) -> PhpError {
        let top = self.frames.len() - 1;
        let file = format!("{}({}) : eval()'d code", String::from_utf8_lossy(&self.frames[top].module.file), self.cur_line(top));
        self.unit_lower_fatal(file.as_bytes(), message, line)
    }
}
