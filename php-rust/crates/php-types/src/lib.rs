//! Core PHP value types and operator semantics.
//!
//! Semantics reference: PHP 8.5.7 C source (see diary/01-semantic-model.md).

mod array;
#[cfg(feature = "mem-census")]
pub mod memcensus;
pub mod convert;
mod diag;
pub mod dtoa;
mod generator;
pub mod numstr;
mod object;
pub mod ops;
pub mod sapi;
pub mod docroot;
pub mod mime;
pub mod stream;
pub mod idmap;
pub mod realpath_cache;
pub mod tz;
pub mod gdio;
pub mod big5;
pub mod fsown;
pub mod html4;
pub mod netio;
pub mod tidyio;
pub mod xsltio;
pub mod zlibio;
mod zstr;
mod zval;

pub use array::{lone_value, plain_list, ArrayAppendError, Key, LeafWrite, PhpArray};
pub use diag::{anon_scrub, Diag, Diags, PhpError};
pub use generator::{GenKey, GenState, GenStatus};
pub use object::{hides_props, is_opaque_handle_class, mangle_prop_key, prop_display_name, unmangle_prop_key, GcMark, LazyKind, ObjRare, Object, ObjectInfo, PropVis, Props, PropsLayout, WalkMark};
pub use object::{free_object_id, free_object_id_after, hold_object_id, release_held_object_id, reset_freed_object_ids, take_freed_object_id, take_freed_object_id_with};
pub use stream::{
    data_uri_payload, open_data_stream, open_file_stream, open_php_stream, DirHandle, ResKind, Resource, Stream, StreamBackend,
};
pub use zstr::{PhpStr, ZStr};
pub use zval::{zcell, zcell_prop, ArgPlace, ArgPlaceBase, ArgPlaceStep, Closure, ClosureInfo, ClosureParam, ClosureRender, Zval};
