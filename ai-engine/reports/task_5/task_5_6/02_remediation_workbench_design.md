# Task 5.6 - 02: Remediation Workbench Design

## 1. Principles of Controlled Remediation
- **Immutability of Raw Artifacts**: Uploaded raw files are strictly immutable; corrections are stored in relational audit tables.
- **Audit Trail Traceability**: Every remediation action logs user ID, timestamp, before/after values, and justification.
- **Derived Versioning**: Remediated records generate a child dataset linked via `parent_dataset_id`.
- **Approved Actions**:
  1. Column mapping redefinition.
  2. Manual cell value corrections.
  3. Row exclusion with explicit justification.
  4. Derived value calculation from documented formulas.
