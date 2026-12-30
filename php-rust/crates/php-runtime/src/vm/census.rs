//! Op-census instrumentation (WP-33 T0): dynamic op/bigram/type-pair
//! frequency counters that drive the specializing-interpreter arc.
//! OFF by default; enabled with `PHPR_OP_CENSUS=1`. Counting only — no
//! observable behavior change; the dump goes to STDERR so stdout parity
//! is inert even if accidentally enabled during a gate.
//!
//! The counters live in a thread-local (not on `Vm`) so the record hook
//! can read the operand stack without a split-borrow fight.

use std::cell::RefCell;

use crate::bytecode::Op;
use crate::hir::BinOp;
use php_types::Zval;

pub const N_OPS: usize = 208;

pub const OP_NAMES: [&str; N_OPS] = [
    "PushConst", "Pop", "Dup", "LoadSlot", "LoadVar", "PushUndef", "StoreSlot", "Swap",
    "LoadGlobal", "StoreGlobal", "IncDecGlobal", "LoadSuperglobal", "StoreSuperglobal", "IncDecSuperglobal", "FetchDimList", "LoadGlobals",
    "GlobalsDynAssign", "FillDefault", "CoerceParam", "CheckArity", "IncDecSlot", "BindRef", "StaticGuard", "StaticStore",
    "StaticAlias", "PushRef", "MakeRef", "PushArgPlace", "BindRefTo", "BindRefToChecked", "DerefTop", "MakeClosure",
    "MakeFcc", "CallValue", "CallNsFallback", "CallValueArgs", "CallNsFallbackArgs", "Throw", "Rethrow", "CatchMatch",
    "EndFinally", "ParkReturn", "ParkJump", "Binary", "Unary", "Cast", "Jump", "JumpIfFalse",
    "JumpIfTrue", "CmpJmp", "JumpIfNotNull", "JumpIfNull", "Echo", "Print", "Stringify", "ArrayInit",
    "ArrayPush", "ArrayInsert", "ArrayAppendSpread", "CallArgs", "FetchDim", "CoalesceFetchDim", "AssignPath", "AssignOpPath",
    "IncDecPath", "IssetPath", "EmptyPath", "UnsetPath", "Call", "DeclareFn", "DeclareClass", "DeclareTrait",
    "DeclareDeferred", "NewAnonDeferred", "CallBuiltin", "CallBuiltinSpread", "CallHostBuiltin", "CallHostBuiltinRef", "CallHostBuiltinOut", "CallHostBuiltinScanf",
    "CallArrayMultisort", "ConstFetch", "DefineConst", "CallBuiltinRef", "CallBuiltinRefSpread", "CallBuiltinRefCell", "Ret", "Yield",
    "YieldFrom", "IterInit", "IterNext", "IterInitRef", "IterNextRef", "IterPop", "Alloc", "This",
    "Clone", "Eval", "Include", "PropGet", "PropSet", "PropOpSet", "PropIncDec", "PropIsset",
    "PropIssetFetchGate", "PropIssetDyn", "LoadVarDyn", "StoreVarDyn", "BindGlobalDyn", "ClassConstDynamic", "PropGetSilent", "PropGetDynamic",
    "PropGetDynamicSilent", "MatchError", "PropUnset", "MethodCall", "MethodCallArgs", "MethodCallDynamic", "MethodCallDynamicArgs", "MethodCallNamed",
    "CallNamed", "CallSpread", "InvokeMethod", "InstanceOf", "InstanceOfStatic", "InstanceOfDynamic", "InstanceOfBuiltin", "StaticCall",
    "HookCall", "ClosureStatic", "StaticCallArgs", "StaticCallDynamic", "StaticCallDynamicArgs", "StaticCallDynamicMethod", "StaticCallTargetDynamicMethod", "StaticPropGetDynName",
    "StaticPropSetDynName", "StaticCallDynamicMethodArgs", "StaticCallTargetDynamicMethodArgs", "ClassConst", "ClassConstDyn", "ClassConstFromValue", "EnumCase", "ClassNameStatic",
    "ClassNameScope", "AllocStatic", "AllocDynamic", "InvokeCtor", "InvokeCtorArgs", "InitProps", "StampThrowable", "StaticPropGet",
    "StaticPropSet", "StaticPropRef", "StaticPropOpSet", "StaticPropIncDec", "StaticPropGetDynamic", "StaticPropSetDynamic", "StaticPropOpSetDynamic", "StaticPropIncDecDynamic",
    "FieldAssign", "FieldAssignOp", "FieldIncDec", "FieldIsset", "FieldEmpty", "FieldUnset", "Fatal", "EmitNotice",
    "Exit", "SuppressBegin", "SuppressEnd", "Sweep", "ThisPropGet", "CmpJmpConst", "ConcatN",
    "ThisMethodCall", "Nop", "ConcatAssignSlot",
    "BinarySS", "BinarySSDst", "BinarySC", "BinarySCDst", "BinaryDst", "CmpJmpSS", "CmpJmpSC",
    "BinarySTDst",
    "BinaryTC", "BinarySCSC", "IncDecSlotPop", "IncDecSlotJmp", "PropGetSlot", "PropSetPop", "StringifySlot",
    "PropGetSlotRecv", "BinaryTCPropSetPop", "BinarySCSCDst", "LoadVarPushConst",
    "ConcatNConst",
    "BinaryAdd",
    "PropDimGetConst",
    "Strlen", "Count", "CallNsBuiltin", "PushRefArg", "CallBuiltinSlot", "MethodCallSlot",
    "DupNew", "PopNew",
];

pub fn op_index(op: &Op) -> usize {
    match op {
        Op::PushConst(..) => 0,
        Op::Pop => 1,
        Op::Dup => 2,
        Op::DupNew => 206,
        Op::PopNew => 207,
        Op::LoadSlot(..) => 3,
        Op::LoadVar { .. } => 4,
        Op::PushUndef => 5,
        Op::StoreSlot(..) => 6,
        Op::Swap => 7,
        Op::LoadGlobal(..) => 8,
        Op::StoreGlobal(..) => 9,
        Op::IncDecGlobal { .. } => 10,
        Op::LoadSuperglobal(..) => 11,
        Op::StoreSuperglobal(..) => 12,
        Op::IncDecSuperglobal { .. } => 13,
        Op::FetchDimList => 14,
        Op::LoadGlobals => 15,
        Op::GlobalsDynAssign => 16,
        Op::FillDefault { .. } => 17,
        Op::CoerceParam { .. } => 18,
        Op::CheckArity { .. } => 19,
        Op::IncDecSlot { .. } => 20,
        Op::BindRef { .. } => 21,
        Op::StaticGuard { .. } => 22,
        Op::StaticStore { .. } => 23,
        Op::StaticAlias { .. } => 24,
        Op::PushRef(..) => 25,
        Op::MakeRef { .. } => 26,
        Op::PushArgPlace { .. } => 27,
        Op::BindRefTo { .. } => 28,
        Op::BindRefToChecked { .. } => 29,
        Op::DerefTop => 30,
        Op::MakeClosure { .. } => 31,
        Op::MakeFcc { .. } => 32,
        Op::CallValue { .. } => 33,
        Op::CallNsFallback { .. } => 34,
        Op::CallValueArgs => 35,
        Op::CallNsFallbackArgs { .. } => 36,
        Op::Throw => 37,
        Op::Rethrow => 38,
        Op::CatchMatch { .. } => 39,
        Op::EndFinally { .. } => 40,
        Op::ParkReturn => 41,
        Op::ParkJump(..) => 42,
        Op::Binary(..) => 43,
        Op::Unary(..) => 44,
        Op::Cast(..) => 45,
        Op::Jump(..) => 46,
        Op::JumpIfFalse(..) => 47,
        Op::JumpIfTrue(..) => 48,
        Op::CmpJmp { .. } => 49,
        Op::JumpIfNotNull(..) => 50,
        Op::JumpIfNull(..) => 51,
        Op::Echo => 52,
        Op::Print => 53,
        Op::Stringify => 54,
        Op::ArrayInit => 55,
        Op::ArrayPush => 56,
        Op::ArrayInsert => 57,
        Op::ArrayAppendSpread | Op::ArgsSpread => 58,
        Op::CallArgs { .. } => 59,
        Op::FetchDim => 60,
        Op::CoalesceFetchDim => 61,
        Op::AssignPath { .. } => 62,
        Op::AssignOpPath { .. } => 63,
        Op::IncDecPath { .. } => 64,
        Op::IssetPath { .. } => 65,
        Op::EmptyPath { .. } => 66,
        Op::UnsetPath { .. } => 67,
        Op::Call { .. } => 68,
        Op::DeclareFn { .. } => 69,
        Op::DeclareClass { .. } => 70,
        Op::DeclareTrait { .. } => 71,
        Op::DeclareDeferred { .. } => 72,
        Op::NewAnonDeferred { .. } => 73,
        Op::CallBuiltin { .. } => 74,
        Op::CallBuiltinSpread { .. } => 75,
        Op::CallHostBuiltin { .. } => 76,
        Op::CallHostBuiltinRef { .. } => 77,
        Op::CallHostBuiltinOut { .. } => 78,
        Op::CallHostBuiltinScanf { .. } => 79,
        Op::CallArrayMultisort { .. } => 80,
        Op::ConstFetch { .. } => 81,
        Op::DefineConst { .. } => 82,
        Op::CallBuiltinRef { .. } => 83,
        Op::CallBuiltinRefSpread { .. } => 84,
        Op::CallBuiltinRefCell { .. } => 85,
        Op::Ret => 86,
        Op::Yield { .. } => 87,
        Op::YieldFrom => 88,
        Op::IterInit => 89,
        Op::IterNext { .. } => 90,
        Op::IterInitRef(..) => 91,
        Op::IterNextRef { .. } => 92,
        Op::IterPop => 93,
        Op::Alloc { .. } => 94,
        Op::This => 95,
        Op::Clone => 96,
        Op::Eval => 97,
        Op::Include { .. } => 98,
        Op::PropGet { .. } => 99,
        Op::PropSet { .. } => 100,
        Op::PropOpSet { .. } => 101,
        Op::PropIncDec { .. } => 102,
        Op::PropIsset { .. } => 103,
        Op::PropIssetFetchGate { .. } => 104,
        Op::PropIssetDyn => 105,
        Op::LoadVarDyn => 106,
        Op::StoreVarDyn => 107,
        Op::BindGlobalDyn => 108,
        Op::ClassConstDynamic => 109,
        Op::PropGetSilent { .. } => 110,
        Op::PropGetDynamic => 111,
        Op::PropGetDynamicSilent => 112,
        Op::MatchError(..) => 113,
        Op::PropUnset { .. } => 114,
        Op::MethodCall { .. } => 115,
        Op::MethodCallArgs { .. } => 116,
        Op::MethodCallDynamic { .. } => 117,
        Op::MethodCallDynamicArgs => 118,
        Op::MethodCallNamed { .. } => 119,
        Op::CallNamed { .. } => 120,
        Op::CallSpread { .. } => 121,
        Op::InvokeMethod { .. } => 122,
        Op::InstanceOf { .. } => 123,
        Op::InstanceOfStatic => 124,
        Op::InstanceOfDynamic => 125,
        Op::InstanceOfBuiltin(..) => 126,
        Op::StaticCall { .. } => 127,
        Op::HookCall { .. } => 128,
        Op::ClosureStatic { .. } => 129,
        Op::StaticCallArgs { .. } => 130,
        Op::StaticCallDynamic { .. } => 131,
        Op::StaticCallDynamicArgs { .. } => 132,
        Op::StaticCallDynamicMethod { .. } => 133,
        Op::StaticCallTargetDynamicMethod { .. } => 134,
        Op::StaticPropGetDynName => 135,
        Op::StaticPropSetDynName => 136,
        Op::StaticCallDynamicMethodArgs => 137,
        Op::StaticCallTargetDynamicMethodArgs { .. } => 138,
        Op::ClassConst { .. } => 139,
        Op::ClassConstDyn { .. } => 140,
        Op::ClassConstFromValue { .. } => 141,
        Op::EnumCase { .. } => 142,
        Op::ClassNameStatic => 143,
        Op::ClassNameScope { .. } => 144,
        Op::AllocStatic => 145,
        Op::AllocDynamic => 146,
        Op::InvokeCtor { .. } => 147,
        Op::InvokeCtorArgs => 148,
        Op::InitProps => 149,
        Op::StampThrowable => 150,
        Op::StaticPropGet { .. } => 151,
        Op::StaticPropSet { .. } => 152,
        Op::StaticPropRef { .. } => 153,
        Op::StaticPropOpSet { .. } => 154,
        Op::StaticPropIncDec { .. } => 155,
        Op::StaticPropGetDynamic { .. } => 156,
        Op::StaticPropSetDynamic { .. } => 157,
        Op::StaticPropOpSetDynamic { .. } => 158,
        Op::StaticPropIncDecDynamic { .. } => 159,
        Op::FieldAssign { .. } => 160,
        Op::FieldAssignOp { .. } => 161,
        Op::FieldIncDec { .. } => 162,
        Op::FieldIsset { .. } => 163,
        Op::FieldEmpty { .. } => 164,
        Op::FieldUnset { .. } => 165,
        Op::Fatal(..) => 166,
        Op::EmitNotice(..) => 167,
        Op::Exit { .. } => 168,
        Op::SuppressBegin => 169,
        Op::SuppressEnd => 170,
        Op::Sweep { .. } => 171,
        Op::ThisPropGet { .. } => 172,
        // CmpJmpConst keeps its inline operand off the stack, so it is
        // counted (ops/bigram) but NOT folded into the Binary type-pair
        // matrix — the stack peek would misattribute the pair.
        Op::CmpJmpConst { .. } => 173,
        Op::ConcatN(..) => 174,
        Op::ThisMethodCall { .. } => 175,
        Op::Nop => 176,
        Op::ConcatAssignSlot(..) => 177,
        // Register-form fusions (WP-44 v3, re-armed S-97.1): counted in
        // ops/bigram; like CmpJmpConst they keep operands OFF the stack, so
        // none of them feeds the Binary type-pair matrix (the stack peek
        // would misattribute the pair).
        Op::BinarySS { .. } => 178,
        Op::BinarySSDst { .. } => 179,
        Op::BinarySC { .. } => 180,
        Op::BinarySCDst { .. } => 181,
        Op::BinaryDst { .. } => 182,
        Op::CmpJmpSS { .. } => 183,
        Op::CmpJmpSC { .. } => 184,
        // S-106 H-A1: dentro il blocco forme-registro, PRIMA di BinaryAdd —
        // l'invariante «BinaryAdd chiude la tabella» resta vero.
        Op::BinarySTDst { .. } => 185,
        // S-107 lotto superistruzioni (census-driven): come sopra, il blocco
        // nuovo entra PRIMA di BinaryAdd; nessuna di queste forme porta
        // operandi in pila per la matrice type-pair (stessa nota di
        // CmpJmpConst / forme-registro).
        Op::BinaryTC { .. } => 186,
        Op::BinarySCSC { .. } => 187,
        Op::IncDecSlotPop { .. } => 188,
        Op::IncDecSlotJmp { .. } => 189,
        Op::PropGetSlot { .. } => 190,
        Op::PropSetPop { .. } => 191,
        Op::StringifySlot { .. } => 192,
        // S-108 lotto-2 (census secondo giro): il blocco nuovo entra PRIMA
        // di BinaryAdd — l'invariante «BinaryAdd chiude la tabella» resta
        // vero; nessuna di queste forme porta operandi in pila per la
        // matrice type-pair (stessa nota delle forme-registro).
        Op::PropGetSlotRecv { .. } => 193,
        Op::BinaryTCPropSetPop { .. } => 194,
        Op::BinarySCSCDst { .. } => 195,
        Op::LoadVarPushConst { .. } => 196,
        // S-109 lotto-3 (census terzo giro): ConcatNConst entra PRIMA di
        // BinaryAdd — l'invariante «BinaryAdd chiude la tabella» resta vero.
        // EMENDAMENTO DICHIARATO S-109: offset +1 (N_OPS 198→199).
        Op::ConcatNConst { .. } => 197,
        Op::BinaryAdd => 198,
        // S-145 FR1: dim-read fuso a chiave costante.
        Op::PropDimGetConst { .. } => 199,
        // S-194: dedicated strlen / count (user waiver).
        Op::Strlen { .. } => 200,
        Op::Count { .. } => 201,
        Op::CallNsBuiltin { .. } => 202, // S-194 N
        Op::PushRefArg(..) => 203, // S-194 p.17
        Op::CallBuiltinSlot { .. } => 204, Op::MethodCallSlot { .. } => 205, // S-195 register slice, form C
    }
}

/// Zval tag buckets for the type-pair matrices.
pub const TAG_NAMES: [&str; 10] =
    ["Null", "Undef", "Bool", "Long", "Double", "Str", "Array", "ObjLike", "Ref", "ArgPlace"];

pub fn tag_index(v: &Zval) -> usize {
    match v {
        Zval::Null => 0,
        Zval::Undef => 1,
        Zval::Bool(_) => 2,
        Zval::Long(_) => 3,
        Zval::Double(_) => 4,
        Zval::Str(_) => 5,
        Zval::Array(_) => 6,
        Zval::Object(_) | Zval::Closure(_) | Zval::Generator(_) | Zval::Resource(_)
        | Zval::WeakHandle(_) => 7,
        Zval::Ref(_) => 8,
        Zval::ArgPlace(_) => 9,
    }
}

pub const N_BINOPS: usize = 21;

pub const BINOP_NAMES: [&str; N_BINOPS] = [
    "Add", "Sub", "Mul", "Div", "Mod", "Pow", "Concat", "BitAnd", "BitOr", "BitXor", "Shl",
    "Shr", "Eq", "NotEq", "Identical", "NotIdentical", "Lt", "Le", "Gt", "Ge", "Spaceship",
];

pub fn binop_index(b: BinOp) -> usize {
    match b {
        BinOp::Add => 0,
        BinOp::Sub => 1,
        BinOp::Mul => 2,
        BinOp::Div => 3,
        BinOp::Mod => 4,
        BinOp::Pow => 5,
        BinOp::Concat => 6,
        BinOp::BitAnd => 7,
        BinOp::BitOr => 8,
        BinOp::BitXor => 9,
        BinOp::Shl => 10,
        BinOp::Shr => 11,
        BinOp::Eq => 12,
        BinOp::NotEq => 13,
        BinOp::Identical => 14,
        BinOp::NotIdentical => 15,
        BinOp::Lt => 16,
        BinOp::Le => 17,
        BinOp::Gt => 18,
        BinOp::Ge => 19,
        BinOp::Spaceship => 20,
    }
}

/// WP-57: `.=`-family compound-assign SITE census. The WP-55 fuse
/// (`ConcatAssignSlot`) covers only the bare local; every other site still
/// rebuilds the string (O(n²)): the copy volume per event is the CURRENT
/// lhs length, so Σ lhs bytes is the honest seconds-metric for the channel
/// and the log2(lhs) histogram says where the volume lives (WP-56 lesson:
/// a band is per-element × DISTRIBUTION).
pub const N_CONCAT_SITES: usize = 6;

pub const CONCAT_SITE_NAMES: [&str; N_CONCAT_SITES] = [
    "ArrElem(AssignOpPath)",
    "Prop(Swap;Concat;PropSet + PropOpSet)",
    "StaticProp(StaticPropOpSet)",
    "StaticPropDyn(StaticPropOpSetDynamic)",
    "Field(FieldAssignOp)",
    "ArrayAccess(offsetGet/offsetSet)",
];

/// log2 buckets for lhs length: bucket 0 = empty, bucket b = 2^(b-1)..2^b-1,
/// last bucket = everything ≥ 4MB.
pub const N_CONCAT_BUCKETS: usize = 24;

/// Str payload length through at most one Ref level; non-string lhs/rhs
/// (first append onto null, numeric operands) count as 0 bytes.
fn zstr_len(v: &Zval) -> usize {
    match v {
        Zval::Str(s) => s.as_bytes().len(),
        Zval::Ref(c) => match &*c.borrow() {
            Zval::Str(s) => s.as_bytes().len(),
            _ => 0,
        },
        _ => 0,
    }
}

pub struct OpCensus {
    ops: Box<[u64; N_OPS]>,
    /// bigram[prev * N_OPS + cur] — the fusion oracle.
    bigram: Box<[u64]>,
    /// binary[binop * 100 + lhs_tag * 10 + rhs_tag] for Binary AND CmpJmp.
    binary: Box<[u64; N_BINOPS * 100]>,
    /// fetchdim[base_tag * 10 + key_tag] for FetchDim + CoalesceFetchDim.
    fetchdim: [u64; 100],
    /// incdec[slot_tag] for IncDecSlot.
    incdec: [u64; 10],
    /// WP-57 concat-assign site rows: events, Σ lhs bytes, Σ rhs bytes.
    concat_ev: [u64; N_CONCAT_SITES],
    concat_lhs_b: [u64; N_CONCAT_SITES],
    concat_rhs_b: [u64; N_CONCAT_SITES],
    /// Per-site log2(lhs len) histogram (see N_CONCAT_BUCKETS).
    concat_hist: [[u64; N_CONCAT_BUCKETS]; N_CONCAT_SITES],
    /// WP-57: `$o->p op= rhs` lowers to `…;Swap;Binary(op);PropSet` — no
    /// dedicated op (`Op::PropOpSet` is not emitted on this path). A
    /// Swap→Binary(Concat) records the operand lengths here; the very next
    /// op being PropSet commits them to the Prop row, anything else drops
    /// them.
    pending_prop_concat: Option<(u64, u64)>,
    last: usize,
    /// S-194 instruction ledger (`PHPR_OP_INSTR`), see [`InstrLedger`].
    ledger: Option<Box<InstrLedger>>,
}

/// S-194 (wp194-harness/s194-criterio-registro-op.md): thread instruction
/// counter read at hook entry and exit; the gap between one op's exit read and
/// the next op's entry read is charged to the first op's type (and, for the
/// call-a-builtin-by-name ops, to the builtin name). The census's own work
/// sits between the entry and the exit read, so it is never charged.
struct InstrLedger {
    sum: Box<[u64; N_OPS]>,
    min: Box<[u64; N_OPS]>,
    by_name: std::collections::HashMap<Vec<u8>, (u64, u64)>,
    /// Calibrated cost of one counter read (subtracted from every gap).
    bias: u64,
    /// Counter at the last exit read.
    t0: u64,
    /// Op charged by the next entry read (`None` before the first op).
    cur: Option<usize>,
    cur_name: Option<std::rc::Rc<[u8]>>,
    /// Instructions between arming and the first op.
    pre: u64,
    /// Ops suspended by a nested `run_loop` (callback, destructor, autoload,
    /// generator): restored when it returns, so the caller's tail is charged
    /// to the caller and not to the nested loop's last op.
    stack: Vec<(Option<usize>, Option<std::rc::Rc<[u8]>>)>,
    /// The current op was restored from `stack` (not a new execution).
    resumed: bool,
    /// Instructions charged through a restore, and nested loops seen.
    resumed_sum: u64,
    nested: u64,
    /// S-194 C0b: the current op declared a branch (`census_branch`), e.g. the
    /// general path of a return; its gap is also charged to that tag.
    cur_tag: Option<&'static str>,
    by_tag: std::collections::BTreeMap<&'static str, (u64, u64)>,
}

/// S-194 C0b: tag the op being executed with the branch it took (ledger runs only).
#[cfg(feature = "op-census")]
pub fn census_branch(tag: &'static str) {
    CENSUS.with(|c| {
        if let Some(l) = c.borrow_mut().as_deref_mut().and_then(|c| c.ledger.as_deref_mut()) {
            l.cur_tag = Some(tag);
        }
    });
}

/// One per `run_loop` activation in a ledger run (see `InstrLedger::stack`).
#[cfg(feature = "op-census")]
pub struct NestGuard(bool);

#[cfg(feature = "op-census")]
impl NestGuard {
    pub fn enter() -> Self {
        NestGuard(CENSUS.with(|c| {
            match c.borrow_mut().as_deref_mut().and_then(|c| c.ledger.as_deref_mut()) {
                Some(l) => {
                    l.nested += 1;
                    l.stack.push((l.cur, l.cur_name.clone()));
                    true
                }
                None => false,
            }
        }))
    }
}

#[cfg(feature = "op-census")]
impl Drop for NestGuard {
    fn drop(&mut self) {
        if !self.0 {
            return;
        }
        let _ = CENSUS.try_with(|c| {
            if let Some(l) = c.borrow_mut().as_deref_mut().and_then(|c| c.ledger.as_deref_mut()) {
                l.close(instr_now());
                if let Some((cur, name)) = l.stack.pop() {
                    l.cur = cur;
                    l.cur_name = name;
                    l.resumed = true;
                }
                l.t0 = instr_now();
            }
        });
    }
}

#[cfg(all(feature = "op-census", target_os = "macos"))]
extern "C" {
    fn thread_selfcounts(kind: i32, buf: *mut u64, nbytes: usize) -> i32;
}

/// Instructions retired by the calling thread so far (0 off macOS).
fn instr_now() -> u64 {
    #[cfg(all(feature = "op-census", target_os = "macos"))]
    {
        let mut b = [0u64; 2];
        // SAFETY: kind 1 fills exactly two u64 (instructions, cycles) and the
        // buffer is 16 bytes; the call only writes into it.
        unsafe { thread_selfcounts(1, b.as_mut_ptr(), 16) };
        b[0]
    }
    #[cfg(not(all(feature = "op-census", target_os = "macos")))]
    0
}

impl InstrLedger {
    fn new() -> Box<Self> {
        let mut gaps = [0u64; 9];
        let mut p = instr_now();
        for g in gaps.iter_mut() {
            let t = instr_now();
            *g = t - p;
            p = t;
        }
        Box::new(InstrLedger {
            sum: vec![0u64; N_OPS].into_boxed_slice().try_into().unwrap(),
            min: vec![u64::MAX; N_OPS].into_boxed_slice().try_into().unwrap(),
            by_name: std::collections::HashMap::new(),
            bias: *gaps.iter().min().unwrap(),
            t0: instr_now(),
            cur: None,
            cur_name: None,
            pre: 0,
            stack: Vec::new(),
            resumed: false,
            resumed_sum: 0,
            nested: 0,
            cur_tag: None,
            by_tag: std::collections::BTreeMap::new(),
        })
    }

    fn close(&mut self, t: u64) {
        let d = (t - self.t0).saturating_sub(self.bias);
        match self.cur {
            None => self.pre += d,
            Some(i) => {
                self.sum[i] += d;
                if let Some(t) = self.cur_tag.take() {
                    let e = self.by_tag.entry(t).or_insert((0, 0));
                    e.0 += 1;
                    e.1 += d;
                }
                if self.resumed {
                    self.resumed_sum += d;
                } else {
                    self.min[i] = self.min[i].min(d);
                }
                if let Some(n) = self.cur_name.take() {
                    match self.by_name.get_mut(&*n) {
                        Some(e) => {
                            e.0 += u64::from(!self.resumed);
                            e.1 += d;
                        }
                        None => {
                            self.by_name.insert(n.to_vec(), (1, d));
                        }
                    }
                }
            }
        }
    }

    fn open(&mut self, op: &Op) {
        self.cur = Some(op_index(op));
        self.resumed = false;
        self.cur_tag = None;
        self.cur_name = match op {
            Op::CallBuiltin { name, .. } | Op::CallBuiltinSlot { name, .. }
            | Op::Strlen { name, .. }
            | Op::Count { name, .. }
            | Op::CallNsBuiltin { name, .. }
            | Op::CallBuiltinSpread { name, .. }
            | Op::CallHostBuiltin { name, .. }
            | Op::CallHostBuiltinRef { name, .. }
            | Op::CallHostBuiltinOut { name, .. }
            | Op::CallBuiltinRef { name, .. }
            | Op::CallBuiltinRefSpread { name, .. } => Some(name.clone()),
            _ => None,
        };
        self.t0 = instr_now();
    }

    fn render(&self, ops: &[u64; N_OPS], o: &mut String) {
        use std::fmt::Write as _;
        let end = instr_now();
        let tail = (end - self.t0).saturating_sub(self.bias);
        let total: u64 = self.sum.iter().sum();
        let _ = writeln!(
            o,
            "== PHPR_OP_INSTR: attributed {total} | before first op {} | after last op {tail} | thread total {end} | read bias {} | nested loops {} | charged to a resumed caller {} ==",
            self.pre, self.bias, self.nested, self.resumed_sum
        );
        let _ = writeln!(o, "-- instructions by branch tag (sum, count, mean; gross) --");
        for (t, e) in &self.by_tag {
            let _ = writeln!(o, "{:>15}  {:>12}  {:>9.1}  {}", e.1, e.0, e.1 as f64 / e.0.max(1) as f64, t);
        }
        let _ = writeln!(o, "-- instructions by op (sum, share, count, mean, min) --");
        let mut idx: Vec<usize> = (0..N_OPS).filter(|&i| ops[i] > 0).collect();
        idx.sort_by_key(|&i| std::cmp::Reverse(self.sum[i]));
        for &i in &idx {
            let _ = writeln!(
                o,
                "{:>15}  {:5.2}%  {:>12}  {:>9.1}  {:>6}  {}",
                self.sum[i],
                self.sum[i] as f64 * 100.0 / total.max(1) as f64,
                ops[i],
                self.sum[i] as f64 / ops[i] as f64,
                if self.min[i] == u64::MAX { 0 } else { self.min[i] },
                OP_NAMES[i]
            );
        }
        let _ = writeln!(o, "-- instructions by builtin name (sum, count, mean; top 80) --");
        let mut nm: Vec<(&Vec<u8>, &(u64, u64))> = self.by_name.iter().collect();
        nm.sort_by_key(|(_, e)| std::cmp::Reverse(e.1));
        for (n, e) in nm.iter().take(80) {
            let _ = writeln!(
                o,
                "{:>15}  {:>12}  {:>9.1}  {}",
                e.1,
                e.0,
                e.1 as f64 / e.0.max(1) as f64,
                String::from_utf8_lossy(n)
            );
        }
    }
}

impl OpCensus {
    fn new() -> Self {
        OpCensus {
            ops: vec![0u64; N_OPS].into_boxed_slice().try_into().unwrap(),
            bigram: vec![0u64; N_OPS * N_OPS].into_boxed_slice(),
            binary: vec![0u64; N_BINOPS * 100].into_boxed_slice().try_into().unwrap(),
            fetchdim: [0; 100],
            incdec: [0; 10],
            concat_ev: [0; N_CONCAT_SITES],
            concat_lhs_b: [0; N_CONCAT_SITES],
            concat_rhs_b: [0; N_CONCAT_SITES],
            concat_hist: [[0; N_CONCAT_BUCKETS]; N_CONCAT_SITES],
            pending_prop_concat: None,
            last: N_OPS - 1, // Nop: harmless first-bigram seed
            ledger: std::env::var_os("PHPR_OP_INSTR").map(|_| InstrLedger::new()),
        }
    }

    /// Record one non-local `.=`-family compound concat at `site` (a row of
    /// [`CONCAT_SITE_NAMES`]), with the pre-concat lhs and the rhs operand.
    pub fn concat_site(&mut self, site: usize, lhs: &Zval, rhs: &Zval) {
        self.concat_tally(site, zstr_len(lhs) as u64, zstr_len(rhs) as u64);
    }

    fn concat_tally(&mut self, site: usize, llen: u64, rlen: u64) {
        self.concat_ev[site] += 1;
        self.concat_lhs_b[site] += llen;
        self.concat_rhs_b[site] += rlen;
        let b = if llen == 0 {
            0
        } else {
            (u64::BITS - llen.leading_zeros()) as usize
        }
        .min(N_CONCAT_BUCKETS - 1);
        self.concat_hist[site][b] += 1;
    }

    /// Record one dispatched op. `stack` is the current frame's operand
    /// stack (peeked defensively), `slots` its locals.
    pub fn record(&mut self, op: &Op, stack: &[Zval], slots: &[Zval]) {
        let i = op_index(op);
        // S-147 census unico ORM: nota il sito al census dei MOVIMENTI
        // (mem-census) PRIMA dell'esecuzione dell'handler — i cloni fatti
        // dall'handler si attribuiscono a quest'op.
        #[cfg(feature = "mem-census")]
        php_types::memcensus::s147_note_dispatch(i as u16);
        self.ops[i] += 1;
        let prev = self.last;
        self.bigram[prev * N_OPS + i] += 1;
        self.last = i;
        // WP-57 Prop-site commit: the op AFTER a Swap→Binary(Concat) decides —
        // PropSet lands the pending lengths in the Prop row, anything else
        // drops them (the concat was not a `$o->p .= rhs` shape).
        if let Some((ll, rl)) = self.pending_prop_concat.take() {
            if matches!(op, Op::PropSet { .. }) {
                self.concat_tally(1, ll, rl);
            }
        }
        match op {
            Op::Binary(b) | Op::CmpJmp { op: b, .. } => {
                if stack.len() >= 2 {
                    let lv = &stack[stack.len() - 2];
                    let rv = &stack[stack.len() - 1];
                    self.binary[binop_index(*b) * 100 + tag_index(lv) * 10 + tag_index(rv)] += 1;
                    if matches!(b, BinOp::Concat)
                        && matches!(op, Op::Binary(_))
                        && prev == op_index(&Op::Swap)
                    {
                        self.pending_prop_concat =
                            Some((zstr_len(lv) as u64, zstr_len(rv) as u64));
                    }
                }
            }
            Op::FetchDim | Op::CoalesceFetchDim => {
                if stack.len() >= 2 {
                    let base = tag_index(&stack[stack.len() - 2]);
                    let key = tag_index(&stack[stack.len() - 1]);
                    self.fetchdim[base * 10 + key] += 1;
                }
            }
            Op::IncDecSlot { slot, .. } => {
                if let Some(v) = slots.get(*slot as usize) {
                    self.incdec[tag_index(v)] += 1;
                }
            }
            _ => {}
        }
    }

    fn render(&self) -> String {
        use std::fmt::Write as _;
        let mut o = String::with_capacity(8192);
        let total: u64 = self.ops.iter().sum();
        let _ = writeln!(o, "== PHPR_OP_CENSUS: {total} ops dispatched ==");
        if let Some(l) = self.ledger.as_deref() {
            l.render(&self.ops, &mut o);
        }
        let mut idx: Vec<usize> = (0..N_OPS).collect();
        idx.sort_by_key(|&i| std::cmp::Reverse(self.ops[i]));
        let _ = writeln!(o, "-- op counts (top 40) --");
        for &i in idx.iter().take(40) {
            if self.ops[i] == 0 {
                break;
            }
            let _ = writeln!(
                o,
                "{:>12}  {:5.2}%  {}",
                self.ops[i],
                self.ops[i] as f64 * 100.0 / total as f64,
                OP_NAMES[i]
            );
        }
        let _ = writeln!(o, "-- bigrams (top 40) --");
        let mut bi: Vec<(u64, usize)> = self
            .bigram
            .iter()
            .enumerate()
            .filter(|(_, &c)| c > 0)
            .map(|(i, &c)| (c, i))
            .collect();
        bi.sort_unstable_by(|a, b| b.cmp(a));
        for &(c, i) in bi.iter().take(40) {
            let _ = writeln!(o, "{:>12}  {} -> {}", c, OP_NAMES[i / N_OPS], OP_NAMES[i % N_OPS]);
        }
        // S-176 census «op in place + Sweep» (NEXT §S-176 p.3): EVERY bigram
        // into `Sweep` and out of `IncDecSlotJmp`, whatever the rank — the
        // top-40 cut hides the real reach of the fused in-place sites
        // (Sweep-in-op S-174/175, flag gc-idle S-176) on WP/ORM. Counting
        // only: no timing figure ever comes from here.
        let by_name = |n: &str| OP_NAMES.iter().position(|&x| x == n);
        if let Some(sw) = by_name("Sweep") {
            let _ = writeln!(o, "-- bigrams X -> Sweep (all) --");
            let mut v: Vec<(u64, usize)> = (0..N_OPS)
                .map(|p| (self.bigram[p * N_OPS + sw], p))
                .filter(|&(c, _)| c > 0)
                .collect();
            v.sort_unstable_by(|a, b| b.cmp(a));
            for &(c, p) in &v {
                let _ = writeln!(o, "{:>12}  {} -> Sweep", c, OP_NAMES[p]);
            }
        }
        if let Some(idj) = by_name("IncDecSlotJmp") {
            let _ = writeln!(o, "-- bigrams IncDecSlotJmp -> X (all) --");
            let mut v: Vec<(u64, usize)> = (0..N_OPS)
                .map(|n| (self.bigram[idj * N_OPS + n], n))
                .filter(|&(c, _)| c > 0)
                .collect();
            v.sort_unstable_by(|a, b| b.cmp(a));
            for &(c, n) in &v {
                let _ = writeln!(o, "{:>12}  IncDecSlotJmp -> {}", c, OP_NAMES[n]);
            }
        }
        // S-176 census «typed»: prop_set_entry outcomes of this process
        // (see `census_prop_set`); read-and-reset so a long-lived process
        // dumping twice never double counts.
        let _ = writeln!(o, "-- prop_set entry (S-176 typed) --");
        for (n, c) in [
            ("ic_hit_plain", &PROP_SET_IC_PLAIN),
            ("ic_hit_typed", &PROP_SET_IC_TYPED),
            ("miss", &PROP_SET_MISS),
        ] {
            let _ = writeln!(o, "{:>12}  prop_set {}", c.swap(0, std::sync::atomic::Ordering::Relaxed), n);
        }
        for (n, c) in PROP_SET_WHY_NAMES.iter().zip(&PROP_SET_WHY) { // S-194 P3: why a write missed the site cache
            let _ = writeln!(o, "{:>12}  prop_set miss: {}", c.swap(0, std::sync::atomic::Ordering::Relaxed), n);
        }
        let _ = writeln!(o, "-- Binary/CmpJmp type pairs (top 40) --");
        let mut pairs: Vec<(u64, usize)> = self
            .binary
            .iter()
            .enumerate()
            .filter(|(_, &c)| c > 0)
            .map(|(i, &c)| (c, i))
            .collect();
        pairs.sort_unstable_by(|a, b| b.cmp(a));
        for &(c, i) in pairs.iter().take(40) {
            let _ = writeln!(
                o,
                "{:>12}  {} ({}, {})",
                c,
                BINOP_NAMES[i / 100],
                TAG_NAMES[(i / 10) % 10],
                TAG_NAMES[i % 10]
            );
        }
        let _ = writeln!(o, "-- FetchDim base x key --");
        for (i, &c) in self.fetchdim.iter().enumerate() {
            if c > 0 {
                let _ = writeln!(o, "{:>12}  base={} key={}", c, TAG_NAMES[i / 10], TAG_NAMES[i % 10]);
            }
        }
        let _ = writeln!(o, "-- IncDecSlot slot tags --");
        for (i, &c) in self.incdec.iter().enumerate() {
            if c > 0 {
                let _ = writeln!(o, "{:>12}  {}", c, TAG_NAMES[i]);
            }
        }
        let _ = writeln!(o, "-- ConcatAssign non-local sites (lhs bytes = O(n^2) copy volume) --");
        for s in 0..N_CONCAT_SITES {
            if self.concat_ev[s] == 0 {
                continue;
            }
            let _ = writeln!(
                o,
                "{:>12} ev  lhs_b={} rhs_b={} avg_lhs={}  {}",
                self.concat_ev[s],
                self.concat_lhs_b[s],
                self.concat_rhs_b[s],
                self.concat_lhs_b[s] / self.concat_ev[s],
                CONCAT_SITE_NAMES[s]
            );
            let mut h = String::new();
            for (b, &c) in self.concat_hist[s].iter().enumerate() {
                if c > 0 {
                    let _ = write!(h, " b{b}={c}");
                }
            }
            let _ = writeln!(o, "        hist log2(lhs):{h}");
        }
        o
    }
}

thread_local! {
    static CENSUS: RefCell<Option<Box<OpCensus>>> = const { RefCell::new(None) };
}

/// Arm the census for this run if `PHPR_OP_CENSUS` is set; returns whether
/// the per-tick hook should record (hoisted into a `Vm` bool). Without the
/// `op-census` feature this is a constant `false` and the run_loop hook is
/// compiled out entirely (a dead per-tick branch costs ~3% on op-dense
/// workloads — measured 5-pair interleaved A/B, WP-33 C1).
#[cfg(not(feature = "op-census"))]
#[inline(always)]
pub fn census_arm() -> bool {
    false
}

#[cfg(feature = "op-census")]
pub fn census_arm() -> bool {
    if std::env::var_os("PHPR_OP_CENSUS").is_none() {
        return false;
    }
    CENSUS.with(|c| {
        let mut c = c.borrow_mut();
        if c.is_none() {
            *c = Some(Box::new(OpCensus::new()));
            // S-147: dà i NOMI ai siti del census movimenti (OnceLock:
            // registrazioni successive sono no-op).
            #[cfg(feature = "mem-census")]
            php_types::memcensus::s147_register_names(&OP_NAMES);
        }
    });
    true
}

/// Record one op (census-on path only).
#[cfg(feature = "op-census")]
#[cold]
pub fn census_record(op: &Op, stack: &[Zval], slots: &[Zval]) {
    CENSUS.with(|c| {
        if let Some(census) = c.borrow_mut().as_deref_mut() {
            if let Some(l) = census.ledger.as_deref_mut() {
                l.close(instr_now());
            }
            census.record(op, stack, slots);
            if let Some(l) = census.ledger.as_deref_mut() {
                l.open(op);
            }
        }
    });
}

/// WP-57: record one non-local compound concat. Call sites are themselves
/// `#[cfg(feature = "op-census")]`-gated inside the handlers, so parity
/// builds compile them out entirely; unarmed census builds hit the
/// `None` thread-local and return.
#[cfg(feature = "op-census")]
#[cold]
pub fn census_concat_site(site: usize, lhs: &Zval, rhs: &Zval) {
    CENSUS.with(|c| {
        if let Some(census) = c.borrow_mut().as_deref_mut() {
            census.concat_site(site, lhs, rhs);
        }
    });
}

/// S-176 census «typed» (wp176-harness/s176-criterio-census-typed.md p.2):
/// `prop_set_entry` outcome counters — IC hit on a plain class, IC hit on a
/// typed class (TY bit: coercion inside the IC arm, S-134), full-path miss.
/// Call sites are `#[cfg(feature = "op-census")]`-gated in run.rs; the
/// counters are read (and reset) by the census dump of this process.
pub static PROP_SET_IC_PLAIN: std::sync::atomic::AtomicU64 = std::sync::atomic::AtomicU64::new(0);
pub static PROP_SET_IC_TYPED: std::sync::atomic::AtomicU64 = std::sync::atomic::AtomicU64::new(0);
pub static PROP_SET_MISS: std::sync::atomic::AtomicU64 = std::sync::atomic::AtomicU64::new(0);
pub static PROP_SET_WHY: [std::sync::atomic::AtomicU64; 13] = [const { std::sync::atomic::AtomicU64::new(0) }; 13];
pub const PROP_SET_WHY_NAMES: [&str; 13] = ["not an object", "lazy or enum", "set hook / virtual", "class has __set", "access denied", "dynamic, created", "dynamic, present", "declared without slot index, private of an ancestor", "declared without slot index, other", "readonly", "asymmetric visibility", "cacheable: site holds another class", "cacheable: site cold or other scope"];
#[inline(always)]
pub fn census_prop_set(counter: &std::sync::atomic::AtomicU64) {
    counter.fetch_add(1, std::sync::atomic::Ordering::Relaxed);
}

/// Dump and clear at end of run. `PHPR_OP_CENSUS=1` prints on STDERR;
/// an absolute-path value appends to that file instead — needed when the
/// workload spawns phpr subprocesses that inherit the env (a stderr dump
/// from a child would pollute output a test harness captures and asserts
/// on, e.g. PHPUnit separate-process tests).
pub fn census_dump() {
    let report = match CENSUS.with(|c| c.borrow_mut().take()) {
        Some(census) => census.render(),
        None => return,
    };
    match std::env::var("PHPR_OP_CENSUS") {
        Ok(path) if path.starts_with('/') => {
            use std::io::Write as _;
            if let Ok(mut f) =
                std::fs::OpenOptions::new().create(true).append(true).open(&path)
            {
                let _ = f.write_all(report.as_bytes());
            }
        }
        _ => eprint!("{report}"),
    }
}

/// S-139 ic-stats (criterio s139-criterio-rmw-collaudo.md p.3): contatori
/// fill/hit della cella IC RMW (FieldAssignOp / FieldIncDec). Stessa
/// convenzione delle census: SOLO build diagnostiche — mai nel pin; la
/// fedeltà si giudica sempre sul pin, mai su questa build. Dump su stderr
/// a fine run se `PHPR_IC_STATS` è settata.
#[cfg(feature = "ic-stats")]
pub mod ic_stats {
    use std::sync::atomic::{AtomicU64, Ordering};
    pub static HIT_ASSIGNOP: AtomicU64 = AtomicU64::new(0);
    pub static HIT_INCDEC: AtomicU64 = AtomicU64::new(0);
    pub static FILL_ASSIGNOP: AtomicU64 = AtomicU64::new(0);
    pub static FILL_INCDEC: AtomicU64 = AtomicU64::new(0);
    pub fn dump() {
        if std::env::var_os("PHPR_IC_STATS").is_none() {
            return;
        }
        eprintln!(
            "== PHPR_IC_STATS: rmw_hit_assignop={} rmw_hit_incdec={} rmw_fill_assignop={} rmw_fill_incdec={} ==",
            HIT_ASSIGNOP.load(Ordering::Relaxed),
            HIT_INCDEC.load(Ordering::Relaxed),
            FILL_ASSIGNOP.load(Ordering::Relaxed),
            FILL_INCDEC.load(Ordering::Relaxed),
        );
    }
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn op_index_maps_sampled_variants_in_range() {
        // A sample across the whole numbering: first, payload-carrying,
        // struct-like, and last variants. Every index must be < N_OPS and
        // agree with its OP_NAMES row.
        let samples: Vec<(Op, &str)> = vec![
            (Op::Pop, "Pop"),
            (Op::Dup, "Dup"),
            (Op::PushUndef, "PushUndef"),
            (Op::Swap, "Swap"),
            (Op::FetchDim, "FetchDim"),
            (Op::CoalesceFetchDim, "CoalesceFetchDim"),
            (Op::Echo, "Echo"),
            (Op::Ret, "Ret"),
            (Op::This, "This"),
            (Op::ArrayInit, "ArrayInit"),
            (Op::DerefTop, "DerefTop"),
            (Op::Nop, "Nop"),
        ];
        for (op, name) in &samples {
            let i = op_index(op);
            assert!(i < N_OPS, "{name} index {i} out of range");
            assert_eq!(OP_NAMES[i], *name, "OP_NAMES row mismatch for {name}");
        }
        // BinaryAdd (H-B2, S-98.0) closes the table; the register-form block
        // (S-97.1, esteso da BinarySTDst in S-106 H-A1, dal lotto S-107,
        // dal LOTTO-2 S-108: PropGetSlotRecv/BinaryTCPropSetPop/
        // BinarySCSCDst/LoadVarPushConst, e dal LOTTO-3 S-109:
        // ConcatNConst) sits just before it, with ConcatAssignSlot (WP-55)
        // ahead of that block. EMENDAMENTO DICHIARATO S-107: offset +7
        // (N_OPS 187→194). EMENDAMENTO DICHIARATO S-108: offset +4
        // (N_OPS 194→198). EMENDAMENTO DICHIARATO S-109: offset +1
        // (N_OPS 198→199).
        // S-145 FR1: PropDimGetConst chiude ora la tabella (append in coda,
        // nessun indice esistente rinumerato) — ogni distanza dal fondo
        // cresce di 1, emendata QUI in blocco.
        // EMENDAMENTO DICHIARATO S-194: Strlen/Count (deroga utente alla regola
        // «niente istruzioni nuove») chiudono ora la tabella, in coda: ogni
        // distanza dal fondo cresce di 2; pacchetto N: `CallNsBuiltin` in coda, +1
        // (il `- 3` esplicito qui sotto). S-194 p.17: `PushRefArg` in coda, +1 (ora `- 4`). S-195: `CallBuiltinSlot`/`MethodCallSlot` in coda, +2 (ora `- 6`).
        assert_eq!((OP_NAMES[N_OPS - 8], OP_NAMES[N_OPS - 7], OP_NAMES[N_OPS - 6], OP_NAMES[N_OPS - 5], OP_NAMES[N_OPS - 4], OP_NAMES[N_OPS - 3]), ("Strlen", "Count", "CallNsBuiltin", "PushRefArg", "CallBuiltinSlot", "MethodCallSlot"));
        assert_eq!((OP_NAMES[N_OPS - 2], OP_NAMES[N_OPS - 1]), ("DupNew", "PopNew")); // S-195 lot 89: in coda, +2 (ora `- 8`)
        assert_eq!(op_index(&Op::ConcatAssignSlot(0)), N_OPS - 8 - 23);
        assert_eq!(
            op_index(&Op::CmpJmpSC {
                op: crate::hir::BinOp::Lt,
                slot: 0,
                cidx: 0,
                addr: 0,
                when: true
            }),
            N_OPS - 8 - 16
        );
        assert_eq!(OP_NAMES[N_OPS - 8 - 16], "CmpJmpSC");
        assert_eq!(
            op_index(&Op::BinarySTDst { op: crate::hir::BinOp::Add, l: 0, dst: 0 }),
            N_OPS - 8 - 15
        );
        assert_eq!(OP_NAMES[N_OPS - 8 - 15], "BinarySTDst");
        assert_eq!(
            op_index(&Op::BinaryTC { op: crate::hir::BinOp::Add, cidx: 0 }),
            N_OPS - 8 - 14
        );
        assert_eq!(OP_NAMES[N_OPS - 8 - 14], "BinaryTC");
        assert_eq!(
            op_index(&Op::IncDecSlotJmp { slot: 0, inc: true, addr: 0 }),
            N_OPS - 8 - 11
        );
        assert_eq!(OP_NAMES[N_OPS - 8 - 11], "IncDecSlotJmp");
        assert_eq!(op_index(&Op::StringifySlot { slot: 0 }), N_OPS - 8 - 8);
        assert_eq!(OP_NAMES[N_OPS - 8 - 8], "StringifySlot");
        assert_eq!(op_index(&Op::LoadVarPushConst { slot: 0, cidx: 0 }), N_OPS - 8 - 4);
        assert_eq!(OP_NAMES[N_OPS - 8 - 4], "LoadVarPushConst");
        assert_eq!(op_index(&Op::ConcatNConst { n: 0, cidx: 0 }), N_OPS - 8 - 3);
        assert_eq!(OP_NAMES[N_OPS - 8 - 3], "ConcatNConst");
        assert_eq!(op_index(&Op::BinaryAdd), N_OPS - 8 - 2);
        assert_eq!(OP_NAMES[N_OPS - 8 - 2], "BinaryAdd");
        assert_eq!(OP_NAMES[N_OPS - 8 - 1], "PropDimGetConst");
    }

    #[test]
    fn op_names_are_unique() {
        let mut seen = std::collections::HashSet::new();
        for n in OP_NAMES {
            assert!(seen.insert(n), "duplicate OP_NAMES entry: {n}");
        }
    }

    #[test]
    fn tag_index_buckets() {
        assert_eq!(tag_index(&Zval::Null), 0);
        assert_eq!(TAG_NAMES[tag_index(&Zval::Null)], "Null");
        assert_eq!(tag_index(&Zval::Undef), 1);
        assert_eq!(tag_index(&Zval::Bool(true)), 2);
        assert_eq!(tag_index(&Zval::Long(42)), 3);
        assert_eq!(TAG_NAMES[tag_index(&Zval::Long(42))], "Long");
        assert_eq!(tag_index(&Zval::Double(1.5)), 4);
        let s = Zval::Str(php_types::PhpStr::new(b"x".to_vec()));
        assert_eq!(tag_index(&s), 5);
        assert_eq!(TAG_NAMES[tag_index(&s)], "Str");
        let a = Zval::Array(std::rc::Rc::new(php_types::PhpArray::new()));
        assert_eq!(tag_index(&a), 6);
        assert_eq!(TAG_NAMES.len(), 10);
    }

    #[test]
    fn binop_index_covers_names() {
        assert_eq!(BINOP_NAMES.len(), N_BINOPS);
        assert_eq!(BINOP_NAMES[binop_index(BinOp::Add)], "Add");
        assert_eq!(BINOP_NAMES[binop_index(BinOp::Concat)], "Concat");
        assert!(binop_index(BinOp::Spaceship) < N_BINOPS);
    }

    #[test]
    fn concat_site_accumulates_events_bytes_and_hist() {
        let mut c = OpCensus::new();
        let lhs = Zval::Str(php_types::PhpStr::new(vec![b'x'; 1024]));
        let rhs = Zval::Str(php_types::PhpStr::new(b"ab".to_vec()));
        c.concat_site(1, &lhs, &rhs);
        // First append onto a non-string lhs counts 0 bytes into bucket 0.
        c.concat_site(1, &Zval::Null, &rhs);
        assert_eq!(c.concat_ev[1], 2);
        assert_eq!(c.concat_lhs_b[1], 1024);
        assert_eq!(c.concat_rhs_b[1], 4);
        assert_eq!(c.concat_hist[1][11], 1); // 1024 = 2^10 → bucket 11
        assert_eq!(c.concat_hist[1][0], 1);
        assert!(c.render().contains("Prop(Swap;Concat;PropSet"));
    }

    #[test]
    fn prop_concat_shape_commits_only_on_propset() {
        // `$o->p .= rhs` lowering: …;Swap;Binary(Concat);PropSet.
        let mut c = OpCensus::new();
        let stack = vec![
            Zval::Str(php_types::PhpStr::new(vec![b'x'; 8])),
            Zval::Str(php_types::PhpStr::new(b"yz".to_vec())),
        ];
        c.record(&Op::Swap, &stack, &[]);
        c.record(&Op::Binary(BinOp::Concat), &stack, &[]);
        c.record(&Op::PropSet { name: b"p".to_vec().into(), ic: crate::bytecode::PropIc::default() }, &stack, &[]);
        assert_eq!(c.concat_ev[1], 1);
        assert_eq!(c.concat_lhs_b[1], 8);
        assert_eq!(c.concat_rhs_b[1], 2);
        // Same shape but followed by Pop: pending must be dropped.
        c.record(&Op::Swap, &stack, &[]);
        c.record(&Op::Binary(BinOp::Concat), &stack, &[]);
        c.record(&Op::Pop, &stack, &[]);
        assert_eq!(c.concat_ev[1], 1);
        // Concat NOT preceded by Swap then PropSet: no commit either.
        c.record(&Op::Binary(BinOp::Concat), &stack, &[]);
        c.record(&Op::PropSet { name: b"p".to_vec().into(), ic: crate::bytecode::PropIc::default() }, &stack, &[]);
        assert_eq!(c.concat_ev[1], 1);
    }

    #[test]
    fn record_counts_ops_and_binary_matrix() {
        let mut c = OpCensus::new();
        let stack = vec![Zval::Long(1), Zval::Long(2)];
        c.record(&Op::Binary(BinOp::Add), &stack, &[]);
        c.record(&Op::Pop, &stack, &[]);
        assert_eq!(c.ops[op_index(&Op::Binary(BinOp::Add))], 1);
        assert_eq!(c.ops[op_index(&Op::Pop)], 1);
        // bigram Binary→Pop registered
        let bi = op_index(&Op::Binary(BinOp::Add)) * N_OPS + op_index(&Op::Pop);
        assert_eq!(c.bigram[bi], 1);
        // binary matrix: Add with Long(l)×Long(r) — lhs is stack[len-2]
        let cell = binop_index(BinOp::Add) * 100 + 3 * 10 + 3;
        assert_eq!(c.binary[cell], 1);
    }
}
