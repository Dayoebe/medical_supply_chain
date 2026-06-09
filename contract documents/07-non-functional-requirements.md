# Medical Supply Chain Blockchain  
## Non-Functional Requirements

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** Non-Functional Requirements

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | Development teams, operations, clients, QA |

*This document defines non-functional requirements for the Medical Supply Chain Blockchain. It complements the Product Requirements Document and should be used for design, testing, and deployment. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Expected Transaction Volume (MVP)

| Metric | Target | Notes |
|--------|--------|--------|
| **Transactions per day** | Up to approximately 5,000 | Create unit, transfer, and related write transactions. |
| **Peak TPS** | Approximately 2–5 | Short bursts during business hours. |
| **Verification queries** | Read-only; may be higher (e.g. 500–1,000/day). | Queries do not write to the ledger; may be cached at API layer. |

The system MUST be designed to support at least 5,000 write transactions per day without degradation under normal load.

---

## 2. Response Time

| Operation | Target | Measurement |
|-----------|--------|-------------|
| **API response (read/query)** | < 3 seconds | P95, end-to-end (browser → API → chaincode → response). |
| **API response (write)** | < 5 seconds | P95 (submit transaction through commit). |
| **Verification page (by UUID)** | < 3 seconds | P95. |
| **Dashboard load (first paint)** | < 2 seconds | P95 for authenticated pages. |

Response time MUST be measured in a production-like environment (including network latency, endorsement, ordering, and commit).

Luminary includes a lightweight verification performance smoke command for deployment evidence:

```bash
php artisan luminary:performance-smoke --iterations=50
```

The command writes a JSON report under the configured performance report path and compares verification p95 latency against `LUMINARY_VERIFICATION_P95_TARGET_MS`. This does not replace full k6/JMeter production-like load testing, but it gives every release a repeatable baseline check.

---

## 3. Security Requirements

- **Transport:** All client-to-API and API-to-Fabric communication over TLS 1.2 or higher (HTTPS).
- **Identities:** Each user/role uses a distinct Fabric identity; no shared credentials. Certificates and private keys MUST be stored in a secure vault (e.g. AWS Secrets Manager, Azure Key Vault).
- **API authentication:** Dashboard endpoints require authentication (e.g. JWT or session); the verification endpoint (read-only by UUID) may be unauthenticated but MUST be rate-limited.
- **Authorisation:** Enforce role (Government / Manufacturer / Pharmacy) at both API and chaincode; reject requests that do not match asset ownership or role.
- **Secrets:** No hardcoded credentials or keys in source code or configuration files under version control.
- **Input validation:** Validate and sanitise all inputs (UUID format, dates, IDs) at API and in chaincode to prevent injection and malformed data.

---

## 4. Logging & Audit Requirements

- **Application logs:** API and application services MUST log request identifiers, user/role, action, and outcome (success/failure) without logging sensitive payloads (e.g. full certificates).
- **Audit trail:** The blockchain ledger is the primary audit trail for business events (drug type creation, license issuance/revocation, unit creation, ownership transfer). All such events MUST be recorded on-chain with timestamp and transaction ID.
- **Access logs:** Log authentication failures and unauthorised access attempts; retain logs for at least 90 days (configurable).
- **Log storage:** Logs MUST be stored in a durable store (e.g. cloud logging service) and access MUST be restricted.

---

## 5. Backup Policy

- **Ledger:** The Fabric ledger and state database are the source of truth. Backup strategy MUST include:
  - Periodic backup of peer ledger and state (e.g. daily); retention per organisational policy (e.g. 30 days).
  - Orderer ledger backup if ordering service state is critical for recovery.
- **Recovery:** A documented recovery procedure to restore peers from backup; RTO (Recovery Time Objective) and RPO (Recovery Point Objective) to be defined (e.g. RTO 4 hours, RPO 24 hours for MVP).
- **API/cache:** Any optional API-layer cache or database is disposable; no backup required for MVP if the source of truth is the blockchain only.

---

## 6. Cloud Deployment Expectations

- **Environment:** Deploy on a single cloud provider (AWS or Azure); exact regions to be defined.
- **Infrastructure as Code:** Network and API deployment SHOULD be scripted (e.g. Terraform, CloudFormation, or ARM) for repeatability.
- **High availability (MVP):** Single orderer and single peer per org acceptable for MVP; HA (multiple orderers/peers) may be Phase 2.
- **Scaling:** The API layer MUST be horizontally scalable (e.g. containerised behind a load balancer); Fabric scaling (adding peers/orderers) to be documented for Phase 2.
- **Monitoring:** Basic health checks and metrics (CPU, memory, disk, API latency, transaction success/failure rate) MUST be available (e.g. cloud monitoring and alerts).

---

## 7. Availability

- **Target (MVP):** 99% uptime during business hours (e.g. 08:00–20:00 local time); planned maintenance to be communicated in advance.
- **Critical path:** Ordering service and at least one endorsing peer per org must be available for writes; verification may be served from API cache if the ledger is temporarily unavailable (optional).

---

## 8. Compliance & Data Retention

- **Data retention:** Retain blockchain data per regulatory requirements (e.g. 5–10 years for pharmaceutical records); deletion of ledger data is out of scope for MVP (append-only).
- **Data privacy:** Personal data (e.g. citizen ID) stored on-chain MUST be minimised and compliant with applicable privacy laws (e.g. GDPR, local health data regulations). The verification response MUST NOT expose more than necessary for the authenticity check.

---

*This document should be read in conjunction with the Product Requirements Document and the Technical Architecture. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
