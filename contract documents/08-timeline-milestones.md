# Medical Supply Chain Blockchain  
## Timeline & Milestones Document

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Timeline & Milestones

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Project managers, clients, development teams, stakeholders |

*This document defines the phased timeline and acceptance criteria for the Medical Supply Chain Blockchain MVP. It is used for planning, contracting, and progress tracking. Distribution beyond authorized recipients requires prior written consent.*

---

## Overview

| Phase | Duration | Focus |
|-------|----------|--------|
| Phase 1 | 3 weeks | Network setup |
| Phase 2 | 3 weeks | Smart contracts |
| Phase 3 | 3 weeks | Frontend & API |
| Phase 4 | 2 weeks | Testing & deployment |

**Total MVP:** approximately 11 weeks.

---

## Phase 1: Network Setup (Weeks 1–3)

**Goal:** Hyperledger Fabric network operational with Org1 (Government), Org2 (Manufacturer), Org3 (Pharmacy), one channel, and basic crypto material.

### Tasks

- Provision infrastructure (VMs or Kubernetes) on the chosen cloud (AWS/Azure).
- Configure Fabric CA or use cryptogen for MVP; create organisations and identities.
- Deploy ordering service (single node or Raft for MVP).
- Deploy at least one peer per org; join channel.
- Configure TLS and basic network policies.
- Document runbook: start/stop, add peer (if needed).

### Deliverables

- Running Fabric network with three organisations and one application channel.
- Crypto material and connection profiles stored securely.
- One-page architecture diagram and network topology document.

### Acceptance Criteria

- [ ] All three organisations can join the same channel and see the same genesis block.
- [ ] Peers can receive and commit blocks from the orderer.
- [ ] No chaincode deployed yet; network is ready for Phase 2.

---

## Phase 2: Smart Contracts (Weeks 4–6)

**Goal:** Chaincode implementing DrugType, License, MedicineUnit, and all MVP transactions; tested in a development environment.

### Tasks

- Implement chaincode (Go or Node.js): assets (DrugType, License, MedicineUnit) and transactions (CreateDrugType, IssueLicense, RevokeLicense, ProlongLicense, CreateMedicineUnit, TransferOwnership, VerifyUnit).
- Enforce role checks (Government / Manufacturer / Pharmacy) in chaincode.
- Deploy and upgrade chaincode on the channel; endorse with all three organisations.
- Write unit tests for each transaction (success and failure cases).
- Execute end-to-end scenario: create drug type → issue license → create unit → transfer Mfr → Pharmacy → Pharmacy → Citizen → verify by UUID.

### Deliverables

- Chaincode source in repository; version tagged (e.g. v0.1.0).
- Test report (unit and scenario) and list of known limitations.

### Acceptance Criteria

- [ ] Government can create DrugType and Issue/Revoke/Prolong License.
- [ ] Manufacturer can create MedicineUnit only with a valid license; can transfer to Pharmacy.
- [ ] Pharmacy can transfer unit to Citizen.
- [ ] VerifyUnit returns correct data for an existing UUID and “not found” for an invalid UUID.
- [ ] Unauthorised calls (e.g. Manufacturer creating DrugType) are rejected by chaincode.

---

## Phase 3: Frontend & API (Weeks 7–9)

**Goal:** REST API and web frontend for Government, Manufacturer, and Pharmacy dashboards and the public verification page.

### Tasks

- Implement REST API (Node.js or Go): authentication, validation, Fabric SDK invocations for all chaincode operations and queries.
- Implement Government dashboard: Drug Types, Licenses, Participants (per wireframes).
- Implement Manufacturer dashboard: My Licenses, Create Unit, Transfer to Pharmacy.
- Implement Pharmacy dashboard: Units I own, Transfer to Citizen.
- Implement public verification page: UUID input, display result or “not found”.
- Map API users to Fabric identities (e.g. by certificate or JWT claim); enforce role in API.
- Basic error handling and loading states in the UI.

### Deliverables

- API code and OpenAPI (or equivalent) description.
- Frontend build (e.g. React/Vue) deployable to static host or container.
- Short user guide: how to log in and perform one action per role.

### Acceptance Criteria

- [ ] Government can register a drug type and issue/revoke a license via the UI.
- [ ] Manufacturer can create a unit and transfer to pharmacy via the UI.
- [ ] Pharmacy can transfer a unit to citizen via the UI.
- [ ] Verification page accepts UUID and shows unit info or “not found” without login.
- [ ] Unauthorised API calls return 403; invalid input returns 400 with a clear message.

---

## Phase 4: Testing & Deployment (Weeks 10–11)

**Goal:** Integrated testing, security review, deployment to the target environment, and handover.

### Tasks

- End-to-end tests: full flow from UI through API to chaincode and back.
- Performance test: verify approximately 5,000 tx/day and response time targets (< 3 s read, < 5 s write P95).
- Security review: no hardcoded secrets, TLS everywhere, role enforcement, input validation.
- Deploy API and frontend to a production-like environment; connect to Fabric network.
- Configure monitoring, logging, and backup per Non-Functional Requirements.
- Document deployment steps, runbooks, and contact/escalation for operations.

### Deliverables

- Test report (E2E, performance, security checklist).
- Deployed system (staging or production) with URL and access instructions.
- Operations runbook and release notes for MVP.

### Acceptance Criteria

- [ ] Full user journey (Gov → Mfr → Pharmacy → Citizen → Verify) passes in the deployed environment.
- [ ] Response time and transaction volume meet NFR targets (or deviations documented).
- [ ] No critical or high security issues open; backup and logging in place.
- [ ] Stakeholder sign-off on MVP scope and readiness for pilot or Phase 2 planning.

---

## Gantt-Style Summary

| Week   | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 | 11 |
|--------|---|---|---|---|---|---|---|---|---|----|----|
| Phase 1 | █ | █ | █ |   |   |   |   |   |   |    |    |
| Phase 2 |   |   |   | █ | █ | █ |   |   |   |    |    |
| Phase 3 |   |   |   |   |   |   | █ | █ | █ |    |    |
| Phase 4 |   |   |   |   |   |   |   |   |   | █ | █  |    |

---

*This document is used for project planning and contract milestones. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
