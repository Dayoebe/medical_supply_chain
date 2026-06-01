# Medical Supply Chain Blockchain  
## UI/UX Wireframes (Basic)

---

**Classification:** Confidential — For Recipients and Authorized Parties Only  
**Project:** Medical Supply Chain Blockchain (MSCB)  
**Document Type:** UI/UX Wireframes

| Document Control | |
|------------------|---|
| **Version** | 1.0 |
| **Date** | 02.10.2026 |
| **Status** | Issued for Review |
| **Audience** | UX/UI designers, frontend developers, clients, product owners |

*This document provides basic wireframes for the Medical Supply Chain Blockchain user interfaces. It is not intended as final visual design; refinement in Figma or equivalent is recommended. Distribution beyond authorized recipients requires prior written consent.*

---

## 1. Government Dashboard Layout

```
+------------------------------------------------------------------+
|  Medical Supply Chain Blockchain    [Gov User] [Logout]          |
+------------------------------------------------------------------+
|  Home | Drug Types | Licenses | Participants | Audit              |
+------------------------------------------------------------------+
|                                                                   |
|  Dashboard                                                        |
|  -----------------                                                |
|  +----------------+  +----------------+  +----------------+      |
|  | Drug Types     |  | Licenses       |  | Units (total)  |      |
|  |     12         |  |     8 valid    |  |    1,240       |      |
|  +----------------+  +----------------+  +----------------+      |
|                                                                   |
|  Recent actions                                                   |
|  -----------------                                                |
|  • License issued to PharmaCorp (Drug X) - 02 Oct 2026             |
|  • DrugType "Drug Y" created - 01 Oct 2026                        |
|  • License L-004 revoked - 28 Sep 2026                            |
|                                                                   |
|  [ + Register Drug Type ]  [ + Issue License ]  [ Register Org ]  |
|                                                                   |
+------------------------------------------------------------------+
```

**Key screens for Government:**  
- **Drug Types:** List and “Create Drug Type” form (drugTypeId, name, description).  
- **Licenses:** List (filter by manufacturer, status); “Issue License” (drugTypeId, manufacturerId, expiresAt); “Revoke” / “Prolong” per license.  
- **Participants:** List of Manufacturers and Pharmacies; “Register” form.  
- **Audit:** Read-only list of recent transactions or link to explorer.

---

## 2. Manufacturer Dashboard Layout

```
+------------------------------------------------------------------+
|  Medical Supply Chain Blockchain    [Manufacturer User] [Logout] |
+------------------------------------------------------------------+
|  Home | My Licenses | Create Unit | Transfer | My Units            |
+------------------------------------------------------------------+
|                                                                   |
|  My Licenses                                                      |
|  -----------------                                                |
|  | Drug Type   | Status  | Expires   | Action   |                  |
|  | Drug A      | Valid   | 2026-12-31| --       |                  |
|  | Drug B      | Valid   | 2026-06-30| Prolong  |                  |
|  | Drug C      | Revoked | 2025-01-15| --       |                  |
|                                                                   |
|  Create Medicine Unit                                             |
|  -----------------                                                |
|  Drug Type:    [Dropdown: Drug A, Drug B ]                        |
|  Expiration:   [Date picker]                                       |
|  (Unit UUID generated automatically or paste UUID)                 |
|  [ Create Unit ]                                                  |
|                                                                   |
|  Transfer to Pharmacy                                              |
|  -----------------                                                |
|  Unit UUID:    [________________]  [ Look up ]                    |
|  To Pharmacy:  [Dropdown]                                         |
|  [ Transfer ]                                                     |
|                                                                   |
+------------------------------------------------------------------+
```

**Key flows:**  
- View only own licenses; create unit only for a valid license; select pharmacy from list for transfer.

---

## 3. Pharmacy Dashboard Layout

```
+------------------------------------------------------------------+
|  Medical Supply Chain Blockchain    [Pharmacy User] [Logout]      |
+------------------------------------------------------------------+
|  Home | Received Units | Transfer to Citizen                      |
+------------------------------------------------------------------+
|                                                                   |
|  Units I Own                                                      |
|  -----------------                                                |
|  | Unit UUID (short) | Drug Type | Expiration | Status | Action  | |
|  | 550e84...         | Drug A   | 2026-08-01 | active | Transfer| |
|  | 6ba7b8...         | Drug B   | 2026-05-15 | active | Transfer| |
|                                                                   |
|  Transfer to Citizen                                              |
|  -----------------                                                |
|  Unit UUID:    [________________]  [ Look up ]                    |
|  Citizen ID:   [________________]                                 |
|  [ Transfer ]                                                     |
|                                                                   |
+------------------------------------------------------------------+
```

**Key flows:**  
- List units where currentOwner = this pharmacy; transfer to citizen by unit UUID and citizen ID.

---

## 4. Verification Page (Public)

```
+------------------------------------------------------------------+
|  Medical Supply Chain Blockchain — Verify Medicine                |
+------------------------------------------------------------------+
|                                                                   |
|        Verify a medicine unit by its unique code (UUID)           |
|                                                                   |
|        +----------------------------------------------------+    |
|        | Enter unit UUID:                                    |    |
|        | [_______________________________________________]   |    |
|        |                                        [ Verify ]   |    |
|        +----------------------------------------------------+    |
|                                                                   |
|        Example: 550e8400-e29b-41d4-a716-446655440000              |
|        (Found on packaging or receipt)                             |
|                                                                   |
+------------------------------------------------------------------+

        --- After "Verify" (success) ---

+------------------------------------------------------------------+
|  Verification result                                              |
+------------------------------------------------------------------+
|  Unit ID:     550e8400-e29b-41d4-a716-446655440000                |
|  Drug type:   Drug A (Paracetamol 500mg)                           |
|  Status:      Active                                              |
|  Current owner: Pharmacy "City Pharmacy"                          |
|  Expiration:  2026-08-01                                          |
|  Created:     2026-01-15 by Manufacturer "PharmaCorp"            |
|  -----------------------------------------------------------------|
|  Transfer history:                                                |
|  1. System → PharmaCorp (Manufacturer) - 2026-01-15              |
|  2. PharmaCorp → City Pharmacy - 2026-02-20                       |
|                                                                   |
|  [ Verify another ]                                               |
+------------------------------------------------------------------+

        --- Not found ---

+------------------------------------------------------------------+
|  No unit found for this code. Check the code and try again        |
|  or contact the seller.                                           |
|  [ Try again ]                                                    |
+------------------------------------------------------------------+
```

**No login required;** single input (UUID) with clear success and not-found states.

---

## 5. Wireframe Summary

| Screen | User | Main elements |
|--------|------|----------------|
| Government dashboard | Government | KPIs, Drug Types CRUD, Licenses issue/revoke/prolong, Participants |
| Manufacturer dashboard | Manufacturer | My Licenses, Create Unit, Transfer to Pharmacy |
| Pharmacy dashboard | Pharmacy | Units I own, Transfer to Citizen |
| Verification page | Public / Citizen | UUID input, result (drug type, owner, status, history) or “not found” |

---

*These wireframes are a starting point for design and development. For the full documentation index, see the README in this folder.*

---

*Document date: 02.10.2026 | Medical Supply Chain Blockchain | Confidential*
