# Medical Supply Chain Blockchain  
## Legal / Commercial Documents

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Legal & Commercial Guidance

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Legal, procurement, project owners, clients, development partners |

*This document provides guidance on legal and commercial instruments that should be in place before sharing detailed architecture and full blockchain design with development companies or clients. It does not constitute legal advice; qualified legal counsel should be engaged for drafting and review. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Non-Disclosure Agreement (NDA)

**Purpose:** The solution includes sensitive design (network topology, smart contract logic, APIs, security model). An NDA protects confidential information exchanged during RFP, negotiation, and development.

**Recommended contents:**

- **Definition of confidential information:** Technical specifications, architecture, PRD, chaincode logic, API design, business processes, and any data marked or reasonably understood as confidential.
- **Obligations:** The recipient shall not disclose to third parties, shall use the information only for the purpose of the project, and shall apply at least the same care as for its own confidential information.
- **Exclusions:** Information already public, independently developed, or rightfully received from another source without restriction.
- **Term:** Typically 2–5 years after disclosure or project end.
- **Return/destruction:** On request or project end, the recipient returns or destroys confidential materials and certifies compliance.

**Action:** Have legal counsel draft or review an NDA before sharing the full Technical Architecture, Smart Contract Logic Specification, and Data Model with external developers or clients.

---

## 2. IP Ownership Agreement

**Purpose:** Clarifies who owns what: pre-existing IP, deliverables, custom code, and improvements.

**Recommended contents:**

- **Client retains:** Pre-existing materials (e.g. overview, business requirements, domain knowledge). Optionally: full ownership of all deliverables (chaincode, API, frontend, documentation) upon payment.
- **Developer retains (if applicable):** Pre-existing tools, frameworks, libraries, and generic methods. No ownership of client-specific business logic or client data.
- **Deliverables:** All custom software developed for the Medical Supply Chain Blockchain project (chaincode, REST API, frontend, deployment scripts) to be owned by the client upon full payment, unless otherwise agreed (e.g. joint ownership or licence).
- **Open source:** Any use of OSS (e.g. Hyperledger Fabric, React) under their respective licences; no claim over OSS itself. Custom code written for the project is not OSS unless explicitly agreed.
- **Moral rights / patents:** Waiver or assignment of moral rights in deliverables; handling of patentable ideas (e.g. assign to client or grant licence).

**Action:** Agree and sign IP ownership before development starts; include in the main development contract or as a separate annex.

---

## 3. Development Contract

**Purpose:** Defines scope, responsibilities, acceptance, and liability.

**Recommended contents:**

- **Scope:** Reference to the PRD and MVP scope (Included/Excluded). Changes via a change request process with impact on timeline and cost.
- **Deliverables:** List (e.g. source code, documentation, deployment artefacts, runbooks). Acceptance criteria per milestone (reference the Timeline & Milestones document).
- **Responsibilities:** Client provides access, decisions, and content (e.g. branding, copy); developer designs, develops, tests, and delivers per specification.
- **Warranties:** Developer warrants that work will substantially conform to the PRD and will not knowingly introduce malicious code. No warranty that the system will be error-free; defects to be fixed during the warranty period (e.g. 30–90 days after acceptance).
- **Limitation of liability:** Cap on liability (e.g. total fees paid in the 12 months preceding the claim); exclusion of indirect/consequential damages unless mandatory law prevents it.
- **Indemnity:** Developer indemnifies client against third-party claims that deliverables infringe IP; client indemnifies developer for use of client-provided content and for client’s use of the system in violation of law.
- **Term and termination:** Project term; termination for cause (material breach, insolvency) and for convenience (with payment for work done and possibly termination fee). Effect of termination on IP, confidentiality, and return of materials.
- **Governing law and dispute resolution:** Applicable law and jurisdiction; preference for mediation/arbitration before litigation.

**Action:** Use the PRD, Technical Architecture, and Timeline as annexes to the contract so that scope and milestones are legally referenced.

---

## 4. Payment Schedule

**Purpose:** Aligns cash flow with milestones and reduces dispute risk.

**Recommended structure (example):**

| Milestone | % of Total | Trigger | Example (if total = 100) |
|-----------|------------|---------|---------------------------|
| Contract signing | 10–20% | Signature and NDA | 15% |
| Phase 1 complete | 20–25% | Network setup acceptance | 20% |
| Phase 2 complete | 25–30% | Smart contract acceptance | 25% |
| Phase 3 complete | 25–30% | API and frontend acceptance | 25% |
| Phase 4 complete | 15–20% | Testing and deployment sign-off | 15% |

- **Payment terms:** e.g. Net 30 from acceptance (signed acceptance certificate or deemed acceptance after X days without written defects).
- **Currency and method:** Agreed currency; wire transfer or other; invoice requirements.
- **Suspension:** If the client does not pay within Y days, the developer may suspend work after written notice; interest on late payment if permitted by law.

**Action:** Agree the payment schedule in the development contract; tie each phase to the Timeline acceptance criteria.

---

## 5. What to Send First (Minimum Package)

When approaching a development company or client, send **first**:

1. **Executive Summary** — So they understand the problem, users, value, MVP scope, and timeline.
2. **PRD** — So scope, roles, and functional requirements are clear.
3. **Technical Architecture (high-level)** — So they understand Fabric, private chain, organisations, API, and security posture.
4. **Smart Contract Logic Overview** — So they can estimate and propose an approach (not necessarily the full spec until NDA is in place).
5. **Timeline & Milestones** — So they can propose resources and plan.

**Do not send** until an NDA (and ideally IP/contract outline) is in place:

- Full chaincode or API code.
- Detailed security configuration (certificates, keys, exact ACLs).
- Full Data Model or internal participant data structures (unless under NDA).

---

## 6. Summary

| Document | Purpose |
|----------|---------|
| **NDA** | Protect confidential technical and business information. |
| **IP ownership** | Clarify ownership of deliverables and pre-existing materials. |
| **Development contract** | Define scope, acceptance, liability, and termination. |
| **Payment schedule** | Tie payments to milestones and avoid ambiguity. |

**Important:** Engage qualified legal counsel to draft or review these documents in your jurisdiction before sharing the full blockchain design with external parties.

---

*This document is for guidance only and does not replace legal advice. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
