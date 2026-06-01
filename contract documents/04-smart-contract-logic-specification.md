# Medical Supply Chain Blockchain  
## Smart Contract Logic Specification

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Smart Contract Logic Specification

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Blockchain developers, solution architects, clients, QA |

*This document defines the on-chain assets and transactions (smart contract logic) for the Medical Supply Chain Blockchain. It is essential for chaincode development and testing. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Assets

### 1.1 DrugType

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| drugTypeId | string | Yes | Unique identifier (e.g. UUID or regulatory code). |
| name | string | Yes | Human-readable name. |
| description | string | No | Optional description. |
| createdAt | string (ISO 8601) | Yes | Creation timestamp (UTC). |
| createdBy | string | Yes | Government identity/ID that created it. |

- **Created by:** Government only.  
- **Modified by:** Government only (optional updates to name/description).

---

### 1.2 License

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| licenseId | string | Yes | Unique identifier. |
| drugTypeId | string | Yes | Reference to DrugType. |
| manufacturerId | string | Yes | Reference to Manufacturer participant. |
| status | enum | Yes | `valid` \| `revoked`. |
| issuedAt | string (ISO 8601) | Yes | Issuance time (UTC). |
| expiresAt | string (ISO 8601) | Yes | Expiration date. |
| issuedBy | string | Yes | Government identity that issued. |

- **Created by:** Government.  
- **Modified by:** Government (status change, prolongation of expiresAt).

---

### 1.3 MedicineBatch (Optional for MVP)

- **MVP:** Excluded; single MedicineUnit is sufficient.  
- **If included later:** Represents a production batch; MedicineUnit would reference batchId.  
- **Excluded from MVP** per PRD; may be added in Phase 2.

---

### 1.4 MedicineUnit

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| unitId | string | Yes | UUID (format per Data Model document). |
| drugTypeId | string | Yes | Reference to DrugType. |
| manufacturerId | string | Yes | Creator (Manufacturer participant ID). |
| licenseId | string | Yes | License under which unit was created. |
| currentOwner | string | Yes | Current owner participant ID. |
| status | enum | Yes | e.g. `active` \| `sold` \| `expired` \| `recalled`. |
| expirationDate | string (date) | Yes | Expiration date (YYYY-MM-DD). |
| createdAt | string (ISO 8601) | Yes | Creation time (UTC). |
| transferHistory | array | Yes | List of { from, to, timestamp, txId }. |

- **Created by:** Manufacturer (only with valid License for drugTypeId).  
- **Modified by:** No direct field updates; only ownership and history updated via TransferOwnership.

---

## 2. Transactions

### 2.1 CreateDrugType

- **Purpose:** Register a new drug type (Government only).
- **Parameters:**  
  - `drugTypeId` (string, required)  
  - `name` (string, required)  
  - `description` (string, optional)
- **Validation rules:**  
  - Caller MUST be Government (MSP/role check).  
  - `drugTypeId` MUST not already exist.  
  - `name` MUST be non-empty.
- **Failure conditions:**  
  - Unauthorized caller → return error.  
  - Duplicate drugTypeId → return error.  
  - Empty name → return error.
- **On success:** Put state `DrugType_{drugTypeId}` with createdAt (current time) and createdBy (caller).

---

### 2.2 IssueLicense

- **Purpose:** Issue a production license to a manufacturer (Government only).
- **Parameters:**  
  - `licenseId` (string, required)  
  - `drugTypeId` (string, required)  
  - `manufacturerId` (string, required)  
  - `expiresAt` (string, date, required)
- **Validation rules:**  
  - Caller MUST be Government.  
  - `licenseId` MUST not already exist.  
  - `drugTypeId` MUST exist (DrugType asset present).  
  - `manufacturerId` MUST exist (participant registered).  
  - `expiresAt` MUST be in the future.
- **Failure conditions:**  
  - Unauthorized caller; duplicate licenseId; missing DrugType or Manufacturer; expiresAt in the past.
- **On success:** Put state `License_{licenseId}` with status `valid`, issuedAt (now), issuedBy (caller).

---

### 2.3 RevokeLicense

- **Purpose:** Revoke a license (Government only).
- **Parameters:** `licenseId` (string, required).
- **Validation rules:** Caller MUST be Government; license MUST exist; status set to `revoked`.
- **Failure conditions:** Unauthorized; license not found.
- **On success:** Update License asset status to `revoked`.

---

### 2.4 ProlongLicense

- **Purpose:** Extend license expiration (Government only).
- **Parameters:**  
  - `licenseId` (string, required)  
  - `newExpiresAt` (string, date, required)
- **Validation rules:** Caller MUST be Government; license MUST exist and be `valid`; `newExpiresAt` MUST be after current expiresAt.
- **Failure conditions:** Unauthorized; license not found or revoked; newExpiresAt not later.
- **On success:** Update License expiresAt to newExpiresAt.

---

### 2.5 CreateMedicineUnit

- **Purpose:** Register a new medicine unit with UUID (Manufacturer only, with valid license).
- **Parameters:**  
  - `unitId` (string, UUID, required)  
  - `drugTypeId` (string, required)  
  - `expirationDate` (string, date, required)
- **Validation rules:**  
  - Caller MUST be Manufacturer.  
  - `unitId` MUST be a valid UUID and MUST not already exist.  
  - Manufacturer MUST have a valid (non-revoked, non-expired) License for `drugTypeId`.  
  - `expirationDate` MUST be in the future (or per business rule).
- **Failure conditions:**  
  - Unauthorized; duplicate unitId; no valid license for drugTypeId; invalid or past expirationDate.
- **On success:** Create MedicineUnit with currentOwner = caller (Manufacturer), transferHistory = [{ from: "system", to: manufacturerId, timestamp, txId }], status = `active`.

---

### 2.6 TransferOwnership

- **Purpose:** Change owner of a MedicineUnit (Manufacturer → Pharmacy or Pharmacy → Citizen).
- **Parameters:**  
  - `unitId` (string, required)  
  - `newOwnerId` (string, required)
- **Validation rules:**  
  - Caller MUST be currentOwner of the unit.  
  - Unit MUST exist and status MUST allow transfer (e.g. `active`).  
  - `newOwnerId` MUST be a registered participant (Pharmacy or Citizen as per business rule).  
  - Unit MUST not be expired (expirationDate > today).
- **Failure conditions:**  
  - Caller is not currentOwner; unit not found; unit not active or expired; newOwnerId invalid.
- **On success:** Update MedicineUnit: currentOwner = newOwnerId; append to transferHistory { from: currentOwner, to: newOwnerId, timestamp, txId }. If newOwner is Citizen, optionally set status = `sold`.

---

### 2.7 VerifyUnit (Query)

- **Purpose:** Public read-only query by UUID; no state change.
- **Parameters:** `unitId` (string, required).
- **Validation rules:** `unitId` format valid (UUID).
- **Failure conditions:** unitId not found → return “not found” or empty.
- **Returns:** Drug type info, currentOwner, status, expirationDate, transferHistory (no internal IDs that must remain private). No authentication required; invoke as query (evaluate only, no commit).

---

## 3. Summary Table

| Transaction | Who May Call | Writes State | Key Validations |
|-------------|--------------|--------------|-----------------|
| CreateDrugType | Government | Yes | Unique drugTypeId, non-empty name |
| IssueLicense | Government | Yes | Unique licenseId, DrugType and Manufacturer exist, expiresAt in future |
| RevokeLicense | Government | Yes | License exists |
| ProlongLicense | Government | Yes | License valid, newExpiresAt later |
| CreateMedicineUnit | Manufacturer | Yes | Valid UUID, unique unitId, valid license for drugTypeId |
| TransferOwnership | Manufacturer / Pharmacy | Yes | Caller = currentOwner, unit active, newOwnerId valid |
| VerifyUnit | Anyone | No (query) | unitId format; return data or “not found” |

---

*This document should be read in conjunction with the Data Model and the Product Requirements Document. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
