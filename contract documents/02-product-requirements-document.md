# Medical Supply Chain Blockchain  
## Product Requirements Document (PRD)

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Product Requirements Document

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Development teams, clients, QA, project managers |

*This document defines the Minimum Viable Product (MVP) scope, user roles, permissions, and functional requirements. It is the primary reference for development and acceptance. Distribution beyond authorized recipients requires prior written consent.*

---

## A. MVP Scope Definition

### A.1 Included in MVP

| # | Capability | Owner | Description |
|---|------------|--------|-------------|
| 1 | Drug type registration | Government | Create and maintain “DrugType” assets (specification of a medicinal product). |
| 2 | License issuance | Government | Issue “License” assets to manufacturers for a given DrugType; support valid and revoked states. |
| 3 | Medicine unit tracking (UUID) | Manufacturer | Create “MedicineUnit” with a unique UUID, linked to DrugType and expiration; only when in possession of a valid license. |
| 4 | Ownership transfer | Manufacturer, Pharmacy | Transfer ownership: Manufacturer → Pharmacy; Pharmacy → Citizen. All transfers are recorded on-chain. |
| 5 | Basic verification portal | Public | Anyone may query by UUID and view: drug type, current owner, status, and transfer history (read-only). |
| 6 | Role-based dashboards | Government, Manufacturer, Pharmacy | Web UI enabling role-specific actions (register, issue, create units, transfer). |
| 7 | REST API | System | API layer for chaincode invocation and querying (for frontend and future integrations). |

**Implementation note:** Luminary now exposes a versioned REST API under `/api/v1`, a public verification endpoint at `/api/v1/verify/{uuid}`, bearer-token protected integration endpoints, an artisan token issuance command, and OpenAPI discovery at `/openapi.yaml`.

### A.2 Excluded from MVP (Phase 2 or Later)

| # | Capability | Reason |
|---|------------|--------|
| 1 | Full prescription automation | Requires doctor integration, prescription asset, and balance checks; deferred to Phase 2. |
| 2 | IoT integration | Temperature and location sensors; out of scope for MVP. |
| 3 | ERP integration | Integration with SAP, warehouse systems, etc.; Phase 2. |
| 4 | Mobile applications | MVP is web-only. |
| 5 | Multi-regulator / multi-country | Single government/regulator in MVP. |
| 6 | Order management (Pharmacy ↔ Manufacturer) | Order asset and workflow deferred to Phase 2. |
| 7 | Doctor role and Prescription asset | Deferred to Phase 2. |

---

## B. User Roles & Permissions

### B.1 Government Admin

| Action | Create | Modify | Read |
|--------|--------|--------|------|
| DrugType | ✅ | ✅ (own) | ✅ All |
| License | ✅ | ✅ (revoke, prolong) | ✅ All |
| MedicineUnit | ❌ | ❌ | ✅ All |
| Participants (Manufacturer, Pharmacy, etc.) | ✅ Register | ✅ Update | ✅ All |
| Verification (by UUID) | — | — | ✅ |

- **Create:** DrugType, License, and network participants (as defined in the data model).
- **Modify:** DrugType (own), License (revoke, prolong), and participant data (within own organisation).
- **Read:** All DrugTypes, Licenses, MedicineUnits, and audit/history required for oversight.

### B.2 Manufacturer

| Action | Create | Modify | Read |
|--------|--------|--------|------|
| DrugType | ❌ | ❌ | ✅ All (required to create units) |
| License | ❌ | ❌ | ✅ Own licenses only |
| MedicineUnit | ✅ (if licensed) | ❌ | ✅ Own units and units received/transferred |
| Ownership transfer | ✅ (to Pharmacy) | — | ✅ Relevant units |

- **Create:** MedicineUnit (only when holding a valid License for that DrugType); TransferOwnership (Manufacturer → Pharmacy).
- **Modify:** No direct modification of assets; ownership changes only via the transfer transaction.
- **Read:** All DrugTypes; own Licenses; MedicineUnits created or otherwise involved in.

### B.3 Pharmacy

| Action | Create | Modify | Read |
|--------|--------|--------|------|
| DrugType | ❌ | ❌ | ✅ All |
| License | ❌ | ❌ | ✅ As needed |
| MedicineUnit | ❌ | ❌ | ✅ Units owned or received |
| Ownership transfer | ✅ (to Citizen) | — | ✅ Relevant units |

- **Create:** TransferOwnership (Pharmacy → Citizen) only.
- **Modify:** None (no direct asset field updates; only transfer transactions).
- **Read:** DrugTypes; MedicineUnits owned or received; transfer history for those units.

### B.4 Citizen (Viewer Only)

| Action | Create | Modify | Read |
|--------|--------|--------|------|
| DrugType | ❌ | ❌ | ✅ Via verification only |
| License | ❌ | ❌ | ❌ (not required for verification) |
| MedicineUnit | ❌ | ❌ | ✅ By UUID only (verification) |

- **Create:** None.
- **Modify:** None.
- **Read:** Verification page only: query by UUID and view status, drug type, current owner, and transfer history (no login required for verification).

---

## C. Functional Requirements

Requirements are stated in a testable form. The system MUST satisfy each requirement under the conditions specified.

### C.1 Government

- **GOV-1** The system MUST allow Government to create a DrugType asset with required fields (e.g. name, code, description).
- **GOV-2** The system MUST allow Government to update DrugType assets it created (e.g. description); all updates MUST be logged.
- **GOV-3** The system MUST allow Government to create a License asset linked to a DrugType and a Manufacturer participant.
- **GOV-4** The system MUST allow Government to set License status to valid or revoked; revocation MUST be logged and MUST prevent new MedicineUnit creation under that license.
- **GOV-5** The system MUST allow Government to prolong (extend) a License (e.g. expiration date); prolongation MUST be logged.
- **GOV-6** The system MUST allow Government to register Manufacturer and Pharmacy participants (identity and metadata).
- **GOV-7** The system MUST allow Government to read all DrugTypes, Licenses, MedicineUnits, and transfer history for oversight purposes.

### C.2 Manufacturer

- **MFR-1** The system MUST allow Manufacturer to create a MedicineUnit only when the Manufacturer holds a valid, non-revoked License for the specified DrugType.
- **MFR-2** The system MUST assign each MedicineUnit a unique UUID (generated or supplied per data model) and MUST reject creation if the UUID already exists.
- **MFR-3** The system MUST require MedicineUnit creation to include: drugTypeId, manufacturerId, expirationDate, and status.
- **MFR-4** The system MUST allow Manufacturer to execute TransferOwnership for a MedicineUnit it currently owns, transferring to a Pharmacy; the transaction MUST update currentOwner and append to transfer history.
- **MFR-5** The system MUST prevent Manufacturer from creating a MedicineUnit for a DrugType for which it has no valid License.
- **MFR-6** The system MUST allow Manufacturer to read all DrugTypes, its own Licenses, and MedicineUnits it created or has owned.

### C.3 Pharmacy

- **PH-1** The system MUST allow Pharmacy to execute TransferOwnership for a MedicineUnit it currently owns, transferring to a Citizen; the transaction MUST update currentOwner and append to transfer history.
- **PH-2** The system MUST prevent Pharmacy from transferring a unit it does not own.
- **PH-3** The system MUST allow Pharmacy to read DrugTypes and MedicineUnits it owns or has received, plus transfer history for those units.

### C.4 Verification (Public)

- **VER-1** The system MUST provide a verification function (e.g. VerifyUnit or query by UUID) that returns, for a given UUID: drug type, current owner, status, expiration date, and list of past ownership transfers (no authentication required).
- **VER-2** The system MUST return a clear “not found” or “invalid” response when the UUID does not exist or is malformed.
- **VER-3** Verification MUST be read-only and MUST NOT expose private or internal identifiers beyond what is required for the public authenticity check.

### C.5 General / System

- **SYS-1** The system MUST log every ownership transfer (from, to, timestamp, transaction id) in an auditable manner on the blockchain.
- **SYS-2** The system MUST enforce that only the current owner may initiate a transfer of a MedicineUnit.
- **SYS-3** The system MUST reject any transaction that violates role permissions (enforced in smart contract and/or API ACL).
- **SYS-4** The system MUST use timestamps (e.g. creation time, transfer time) in a consistent format (UTC) for all relevant assets and events.

---

*This document is the primary source for MVP scope and acceptance criteria. It should be read together with the Technical Architecture and Smart Contract Logic Specification. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
