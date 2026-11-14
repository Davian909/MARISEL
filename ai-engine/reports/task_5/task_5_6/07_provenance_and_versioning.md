# Task 5.6 - 07: Provenance and Versioning

## 1. Lineage Tracking
- Dataset provenance recorded via SHA-256 hash digests, original filename, and upload timestamp.
- Derived datasets reference original parent via `parent_dataset_id`.
- Forecast runs retain immutable link to exact dataset record and output directory.
- Audit reports and remediation transactions remain permanently associated with dataset ID.
