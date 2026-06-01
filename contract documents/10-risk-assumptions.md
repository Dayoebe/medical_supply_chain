# Medical Supply Chain Blockchain  
## Risk & Assumptions Document

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Risk & Assumptions

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Project managers, clients, stakeholders, development partners |

*This document makes assumptions explicit and documents risks so that the project can be planned and negotiated with full visibility. It protects both the client and the development team. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Regulatory Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| R1 | A single national (or state) regulator (Government) is the authority for drug registration and licensing in scope. | Multi-regulator or cross-border scope would require design changes (e.g. multiple Government orgs, compliance rules). |
| R2 | The current regulatory framework allows or does not prohibit the use of a distributed ledger for drug/license and ownership records. | Regulatory change or prohibition could block deployment or require re-architecture. |
| R3 | The legal validity of “ownership” and transfer recorded on the blockchain is accepted by regulators (or will be clarified before production). | If not accepted, the blockchain may serve only as an audit trail alongside traditional systems. |
| R4 | Prescription and controlled-substance rules are out of scope for MVP; there is no legal obligation to enforce prescription at sale in MVP. | If regulation requires prescription check at sale in MVP, scope increases (Doctor, Prescription asset). |

**Recommendation:** Confirm with legal/regulatory counsel before production deployment.

---

## 2. Integration Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| I1 | No ERP, warehouse, or pharmacy management system integration is required for MVP. | Integration with SAP, etc., would add scope, time, and cost. |
| I2 | Identity for Government, Manufacturer, Pharmacy (and optionally Citizen) can be managed within the project (Fabric CA or existing IdP integrated via API). | Need for deep integration with existing government identity or e-health systems could delay MVP. |
| I3 | The REST API is the only integration point for the frontend and future systems; no direct Fabric SDK from external systems in MVP. | Direct ledger access from external systems would require additional security and operations work. |
| I4 | Data entered in the MVP is manual or batch (e.g. CSV) where needed; no real-time integration with manufacturing or warehouse systems. | Real-time integration would require additional non-functional and design work. |

---

## 3. Data Privacy Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| P1 | Citizen identifiers (e.g. for “current owner” when a unit is sold to a citizen) may be stored on-chain in minimal form; applicable data protection law (e.g. GDPR, local health data law) allows or is addressed by consent/legal basis. | Stricter interpretation could require off-chain storage of PII with only a hash or reference on-chain. |
| P2 | Verification by UUID does not expose personal data beyond what is necessary for authenticity (e.g. “sold to citizen” vs. citizen name/ID). | If verification must show no PII, design must restrict fields returned by VerifyUnit. |
| P3 | Data retention and right-to-erasure are governed by policy; the append-only nature of the blockchain is accepted (no “erasure” of past records, only possible off-chain handling of PII). | A legal requirement to “delete” on-chain data could conflict with immutability; design exception or legal clarity would be needed. |

**Recommendation:** Document data flows and obtain privacy/legal sign-off before go-live.

---

## 4. Scalability Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| S1 | MVP transaction volume remains within approximately 5,000 writes/day and approximately 2–5 TPS peak. | Sustained higher volume would require more peers, orderer tuning, or architecture change. |
| S2 | A single channel and single orderer (or small Raft cluster) are sufficient for MVP. | Need for multi-channel or higher throughput would extend Phase 1/2. |
| S3 | The number of organisations remains three (Government, Manufacturer, Pharmacy); new manufacturers/pharmacies join as additional identities under existing orgs or as new orgs with minimal config change. | A large number of distinct orgs may require channel design or policy review. |
| S4 | Verification read load can be served by API and optional cache; ledger read from peers is sufficient. | Very high verification load might require dedicated read replicas or caching strategy. |

---

## 5. Technical & Operational Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| T1 | The Hyperledger Fabric version chosen (e.g. 2.x LTS) remains supported for the project lifecycle. | Early deprecation or breaking changes would require upgrade effort. |
| T2 | The team has or can acquire skills in Fabric, chaincode (Go/Node), and the chosen API/frontend stack. | Skill gaps could delay delivery or require different resourcing. |
| T3 | A cloud environment (AWS or Azure) is available and approved for deployment; there is no on-premise-only constraint for MVP. | On-prem or hybrid could change deployment timeline and security model. |
| T4 | There is no requirement for full node operation by citizens; citizens use the verification portal only. | If citizens must run nodes, design and operations model would change significantly. |

---

## 6. Business Assumptions

| # | Assumption | Impact if wrong |
|---|------------|-----------------|
| B1 | At least one Government entity, one Manufacturer, and one Pharmacy are committed to pilot or production use. | Lack of committed participants could make the pilot ineffective. |
| B2 | Budget and timeline (e.g. approximately 11 weeks for MVP) are acceptable; there is no major cut in scope or timeline without a corresponding scope reduction. | Aggressive cuts without scope change increase delivery risk. |
| B3 | Decisions (e.g. UX, field names, validation rules) can be made in a timely manner during development. | Delayed decisions can delay milestones. |

---

## 7. Risks (Summary)

| Risk | Likelihood | Impact | Mitigation |
|------|------------|--------|------------|
| Regulatory change or clarification blocks or delays production | Medium | High | Early legal/regulatory engagement; design for flexibility (e.g. optional prescription layer). |
| Scope creep (e.g. prescription, ERP) | High | Medium | Strict PRD and change control; Phase 2 backlog. |
| Performance below target under load | Low | Medium | NFR and load tests in Phase 4; tune Fabric and API. |
| Key person or vendor dependency | Medium | Medium | Documentation, runbooks, and knowledge transfer in Phase 4. |
| Data privacy finding requires rework | Medium | Medium | Privacy review before production; minimal PII on-chain. |
| Fabric or dependency vulnerability | Low | Medium | Track security advisories; plan patch and upgrade windows. |

---

## 8. How to Use This Document

- **In contracts:** Reference “Assumptions” in the development contract; state that a material change in assumptions may trigger a change request.
- **In planning:** Review assumptions with stakeholders and legal/privacy before each phase.
- **In risk review:** Update likelihood/impact and mitigations as the project progresses.

---

*This document should be read in conjunction with the PRD, Timeline, and Legal/Commercial document. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
