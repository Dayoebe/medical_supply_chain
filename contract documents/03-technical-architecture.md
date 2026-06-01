# Medical Supply Chain Blockchain  
## Technical Architecture Document

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Technical Architecture

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Solution architects, development teams, clients, technical evaluators |

*This document describes the high-level technical architecture of the Medical Supply Chain Blockchain system. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Network Type

**Private blockchain** — All nodes and identities are known and managed by the project or designated operators. Only authorized participants (Government, Manufacturer, Pharmacy) operate nodes and submit transactions. Citizens interact solely via a verification portal and do not operate nodes.

---

## 2. Platform

- **Hyperledger Fabric** (current LTS / stable release).
- **Note:** The original project overview referenced Hyperledger Composer; Composer is deprecated. This project uses Fabric with native chaincode (Go or Node.js).

---

## 3. Node Structure

| Organization | Role | Description |
|--------------|------|-------------|
| **Org1 (Government)** | Regulator / Admin | Owns ordering and endorsing nodes; registers members, drug types, and licenses. |
| **Org2 (Manufacturer)** | Producer | Endorsing peers; creates medicine units and transfers to pharmacy. |
| **Org3 (Pharmacy)** | Retailer | Endorsing peers; receives units and transfers to citizen. |

- **Ordering service:** Single orderer (or Raft cluster) for MVP; may be operated by Government or a neutral organisation.
- **Channels:** One application channel (e.g. `medical-supply-channel`) for MVP; all three organisations are members. Private data collections may be added in a later phase if required.

---

## 4. Smart Contract (Chaincode)

| Aspect | Choice |
|--------|--------|
| **Language** | Go (preferred) or Node.js |
| **Deployment** | One chaincode per channel (e.g. `medical-supply-cc`) containing all assets and transactions |
| **Versioning** | Semantic versioning; upgrade path defined in the release process |

---

## 5. REST API Layer

- **Purpose:** Bridge between the frontend/verification portal and Fabric (invoke chaincode, query ledger).
- **Technology:** Node.js (Express/Fastify) or Go (e.g. Gin); SDK: Fabric Node SDK or Go SDK.
- **Responsibilities:** Authentication and authorisation (mapping users to Fabric identities), input validation, chaincode invocation, response formatting, and rate limiting.
- **Endpoints (high-level):**  
  - DrugType: create, list, get by ID.  
  - License: issue, revoke, prolong, list by manufacturer.  
  - MedicineUnit: create, get by UUID, transfer.  
  - Verification: get by UUID (public, read-only).

---

## 6. Frontend

- **Framework:** React or Vue with TypeScript.
- **Features:** Government dashboard (drug types, licenses, participants), Manufacturer dashboard (create units, transfer to pharmacy), Pharmacy dashboard (receive, transfer to citizen), and a public verification page (UUID lookup).
- **Authentication:** Integration with an identity provider or API-backed login; JWT or session-based; roles mapped to Government, Manufacturer, or Pharmacy.

---

## 7. Cloud Environment

- **Target:** AWS or Azure (to be confirmed).
- **Components:**  
  - Fabric nodes (VMs or Kubernetes).  
  - REST API (container or serverless).  
  - Frontend (static hosting with API gateway, or container).  
  - Database (optional) for API-layer caching or session data only; source of truth remains the blockchain.

---

## 8. Security Model

| Control | Implementation |
|---------|----------------|
| **TLS** | All peer-to-peer and client-to-node communication over TLS (Fabric default). |
| **Identities** | Fabric CA or external CA; one identity per user/role; no shared credentials. |
| **ACL** | Fabric chaincode-level checks (e.g. `GetCreator()` / MSP ID) to enforce Government / Manufacturer / Pharmacy permissions. |
| **API** | HTTPS only; authentication for dashboards; verification endpoint read-only and rate-limited. |
| **Secrets** | Certificates and keys in a secure vault (e.g. AWS Secrets Manager, Azure Key Vault); not in code or config files. |

---

## 9. Architecture Diagram (High-Level)

```
                    +------------------+
                    |   Citizen        |
                    |   (Browser)      |
                    +--------+---------+
                             |
                             | HTTPS (read-only)
                             v
+------------------+  +-----+-------------+  +------------------+
|  Government      |  |   REST API      |  |  Pharmacy        |
|  (Dashboard)     |--|   (Node/Go)     |--|  (Dashboard)     |
+------------------+  +--------+--------+  +------------------+
                    |         |                    |
                    |         |  Fabric SDK        |
+------------------+  |         |                    |
|  Manufacturer    |--+         v                    |
|  (Dashboard)     |     +-------------+             |
+------------------+     |  Hyperledger |             |
                         |  Fabric      |             |
                         |  - Orderer   |             |
                         |  - Org1 Peers| <-- Gov     |
                         |  - Org2 Peers| <-- Mfr     |
                         |  - Org3 Peers| <-- Pharmacy|
                         |  - Chaincode |             |
                         +-------------+             |
                               ^                     |
                               +---------------------+
                                    (Endorsement &
                                     Commit)
```

**Data flow (simplified):**

1. User action in dashboard or verification page → REST API.
2. API authenticates (if required), validates input, and invokes chaincode via Fabric SDK.
3. Endorsing peers execute chaincode; orderer orders transactions; committing peers update the ledger.
4. API returns the result to the frontend; the verification page displays unit information for UUID lookup.

---

## 10. Summary Table

| Item | Choice |
|------|--------|
| Network type | Private blockchain |
| Platform | Hyperledger Fabric |
| Organisations | Org1 (Government), Org2 (Manufacturer), Org3 (Pharmacy) |
| Chaincode | Go or Node.js; single chaincode for MVP |
| API | REST (Node.js or Go); HTTPS only |
| Frontend | React or Vue with TypeScript; role-based dashboards and verification page |
| Cloud | AWS or Azure (TBD) |
| Security | TLS; Fabric identities; chaincode ACL; API authentication; secrets in vault |

---

*This document should be read in conjunction with the Smart Contract Logic Specification and the Data Model document. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
