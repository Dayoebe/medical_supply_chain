# Medical Supply Chain Blockchain  
## Data Model Document

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Data Model Specification

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Developers, solution architects, clients, QA |

*This document defines the data structures, field types, and conventions used in the Medical Supply Chain Blockchain. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Conventions

- **Timestamps:** ISO 8601 UTC (e.g. `2026-10-02T14:30:00Z`).  
- **Dates (no time):** `YYYY-MM-DD` (e.g. `2026-12-31`).  
- **UUID:** RFC 4122 version 4 (e.g. `550e8400-e29b-41d4-a716-446655440000`); used for `unitId` and optionally for `drugTypeId`, `licenseId`.  
- **Required vs optional:** “Required” = must be present for valid create/update; “Optional” = may be null or omitted.

---

## 2. DrugType

| Field | Data Type | Required | Description |
|-------|-----------|----------|-------------|
| drugTypeId | string | Yes | Unique ID (UUID or regulatory code). |
| name | string | Yes | Display name. |
| description | string | No | Optional description. |
| createdAt | string (ISO 8601) | Yes | Set by system on create. |
| createdBy | string | Yes | Government identity ID. |

**Storage key:** `DrugType_{drugTypeId}`

---

## 3. License

| Field | Data Type | Required | Description |
|-------|-----------|----------|-------------|
| licenseId | string | Yes | Unique ID. |
| drugTypeId | string | Yes | FK to DrugType. |
| manufacturerId | string | Yes | FK to Manufacturer participant. |
| status | enum | Yes | `valid` \| `revoked`. |
| issuedAt | string (ISO 8601) | Yes | Set by system on issue. |
| expiresAt | string (date) | Yes | Expiration date. |
| issuedBy | string | Yes | Government identity ID. |

**Expiration logic:**  
- If `status == 'revoked'` → license is invalid regardless of expiresAt.  
- If `status == 'valid'` and `expiresAt < today` → treat as expired (no new MedicineUnit creation).  
- ProlongLicense updates `expiresAt` only when status is `valid`.

**Storage key:** `License_{licenseId}`

---

## 4. MedicineUnit

| Field | Data Type | Required | Description |
|-------|-----------|----------|-------------|
| unitId | string (UUID) | Yes | Unique unit identifier (RFC 4122 v4). |
| drugTypeId | string | Yes | FK to DrugType. |
| manufacturerId | string | Yes | Creator (Manufacturer participant ID). |
| licenseId | string | Yes | License under which created. |
| currentOwner | string | Yes | Participant ID of current owner. |
| status | enum | Yes | `active` \| `sold` \| `expired` \| `recalled`. |
| expirationDate | string (date) | Yes | YYYY-MM-DD. |
| createdAt | string (ISO 8601) | Yes | Set by system on create. |
| transferHistory | array of TransferRecord | Yes | Append-only list of transfers. |

**TransferRecord (element of transferHistory):**

| Field | Data Type | Required | Description |
|-------|-----------|----------|-------------|
| from | string | Yes | Previous owner ID or "system" for creation. |
| to | string | Yes | New owner ID. |
| timestamp | string (ISO 8601) | Yes | Time of transfer. |
| txId | string | Yes | Fabric transaction ID. |

**Expiration logic:**  
- On read/verify: if `expirationDate < today` and status is still `active`, it may be displayed as “expired” or status updated by a dedicated transaction (optional).  
- TransferOwnership MUST reject if the unit is already expired (expirationDate < today).

**Status transitions:**  
- `active` → created, or after transfer while still in the supply chain.  
- `sold` → when transferred to Citizen (optional business rule).  
- `expired` → by time rule or explicit update.  
- `recalled` → by Government/Manufacturer (optional, Phase 2).

**Storage key:** `MedicineUnit_{unitId}`

---

## 5. Participant (Identity Registry)

Used for access control and display; may reside in chaincode state or in API/DB.

| Field | Data Type | Required | Description |
|-------|-----------|----------|-------------|
| participantId | string | Yes | Unique ID (e.g. same as Fabric identity attribute). |
| role | enum | Yes | `government` \| `manufacturer` \| `pharmacy` \| `citizen`. |
| name | string | Yes | Display name / organisation name. |
| registeredAt | string (ISO 8601) | No | When registered. |
| registeredBy | string | No | Government identity that registered. |

---

## 6. UUID Format (MedicineUnit.unitId)

- **Format:** RFC 4122 version 4.  
- **Example:** `550e8400-e29b-41d4-a716-446655440000`.  
- **Generation:** Server-side or client-side; validated with regex or library before CreateMedicineUnit.  
- **Uniqueness:** Enforced in CreateMedicineUnit (reject if key already exists).

---

## 7. Indexes / Queries (Chaincode)

- Get DrugType by drugTypeId.  
- Get License by licenseId; list Licenses by manufacturerId; list by drugTypeId.  
- Get MedicineUnit by unitId (UUID); list by currentOwner; list by manufacturerId (optional).  
- VerifyUnit: get MedicineUnit by unitId, return public subset of fields and transferHistory.

---

*This document should be read in conjunction with the Smart Contract Logic Specification and the Product Requirements Document. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
