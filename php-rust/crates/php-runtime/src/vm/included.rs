//! The set of loaded include files, remembering load order, and
//! `get_included_files()` / `get_required_files()` (main script first, then
//! every distinct included path as first loaded). Split out of vm/mod.rs.
use super::*;

#[derive(Default)]
pub(super) struct IncludedFiles {
    set: HashSet<Vec<u8>>,
    order: Vec<Vec<u8>>,
}

impl IncludedFiles {
    pub(super) fn contains(&self, key: &Vec<u8>) -> bool {
        self.set.contains(key)
    }

    pub(super) fn insert(&mut self, key: Vec<u8>) {
        if self.set.insert(key.clone()) {
            self.order.push(key);
        }
    }
}

impl<'m> Vm<'m> {
    pub(super) fn ho_included_files(&mut self) -> Result<Zval, PhpError> {
        use std::os::unix::ffi::OsStrExt;
        let main = self.frames.first().map(|f| f.module.file.to_vec()).and_then(|f| {
            let p = std::path::PathBuf::from(std::ffi::OsStr::from_bytes(&f));
            std::fs::canonicalize(p).ok().filter(|p| p.is_file()).map(|p| p.as_os_str().as_bytes().to_vec())
        });
        let mut out = PhpArray::new();
        for f in main.iter().chain(self.included_files.order.iter().filter(|f| Some(*f) != main.as_ref())) {
            let _ = out.append(Zval::Str(PhpStr::new(f.clone())));
        }
        Ok(Zval::Array(Rc::new(out)))
    }
}
