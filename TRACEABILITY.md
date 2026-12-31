# Requirements Traceability Checklist & Pre-Production Policy Inputs

## 1. Requirements Traceability Matrix

| PRD Requirement | Module | Route / View | Database Entity | Automated Test | Status |
|---|---|---|---|---|---|
| FR-PUB-001, FR-PUB-002: Plain-language service directory & search (with DLI synonym) | Public Portal | `services.index` / `public/services/index.blade.php` | `service_categories`, `services`, `search_logs` | `PublicPortalTest` | Implemented & Tested |
| FR-PUB-003, FR-PUB-004: Complete service detail + Report a problem link | Public Portal | `services.show` / `public/services/show.blade.php` | `services`, `service_steps`, `service_requirements`, `service_fees`, `service_slas`, `legal_references` | `PublicPortalTest` | Implemented & Tested |
| FR-PUB-005..007: CMS draft/review/publish/archive workflow | CMS | `admin.services.*` / `admin/services/form.blade.php` | `services`, `content_reviews`, `audit_logs` | `CmsWorkflowTest` | Implemented & Tested |
| FR-DOC-001..008: Searchable document library, downloads, versioning, superseded links | Public & CMS | `publications.*`, `admin.publications.*` | `publications`, `publication_versions` | `PublicPortalTest`, `CmsWorkflowTest` | Implemented & Tested |
| FR-GRM-001..007: Single public intake without login, "Not sure" MDA route, unique reference, queued ack | Public GRM | `grm.landing`, `grm.create`, `grm.store`, `grm.confirmation` | `grievances`, `grievance_attachments`, `grievance_events`, `grievance_notifications` | `PublicGrmTest` | Implemented & Tested |
| FR-GRM-008..014: Central triage, lead & supporting MDA assignment, reassignment | Central GRM | `admin.grievances.assign`, `admin.grievances.return-triage` | `grievance_assignments`, `grievance_supporting_mda` | `GrmCaseManagementTest` | Implemented & Tested |
| FR-GRM-015..018: MDA work queues, internal notes vs public responses, MDA isolation, addressed vs closed dates | MDA GRM | `admin.grievances.*` / `admin/grievances/show.blade.php` | `grievances`, `grievance_messages`, `grievance_events` | `GrmCaseManagementTest` | Implemented & Tested |
| FR-GRM-019..023: Public tracking with 2nd verification factor (OTP), no internal notes/PII exposed | Public GRM | `grm.track`, `grm.track.send-code`, `grm.track.verify-code` | `grievances` | `PublicGrmTest` | Implemented & Tested |
| FR-GRM-024..028: Configurable SLA, escalation command, central register CSV/Print export with PII controls | Reporting & SLA | `admin.reports.*`, `admin.sla-policies.*`, `grm:check-escalations` | `grievance_sla_policies`, `grievance_escalations` | `GrmReportingAndSlaTest`, `SlaCalculatorTest` | Implemented & Tested |
| Auth, active-user check, 9-role RBAC & audit trail | Identity & Audit | `login`, `admin.users.*`, `admin.audit-logs.*` | `users`, `roles`, `permissions`, `audit_logs` | `AuthenticationTest`, `AccessBoundaryTest` | Implemented & Tested |

## 2. State Data & Policy Decisions Required Before Production

The following items are **not fabricated** in this codebase and require formal confirmation from the Plateau State Secretariat before production launch:

1. **Confirmed Participating MDAs (Minimum 5):** Official MDA names, acronyms, physical addresses, verified phone/email contacts, office hours, designated primary/backup GRM officers, supervisors and escalation contacts.
2. **Verified Service Content & Approved Fees:** Signed-off procedures, step-by-step requirements, official fee schedules (amounts, units, revenue channels) and legal references for each published service.
3. **Signed Service Level Agreements (SLAs):** Formally approved turnaround times per MDA/category/service (`is_signed = true` in `grievance_sla_policies` / `service_slas`).
4. **NDPA 2023 Privacy Notice & Retention Schedule:** Legal approval of the Data Controller identity, lawful basis, privacy notice text (`resources/views/public/pages/privacy.blade.php`), and closed-case retention policy.
5. **Sensitive Case Handling SOP:** Designated authority and restricted routing rules for corruption, fraud, harassment, or SEA/SH grievances (`grievance_categories.is_sensitive`).
6. **Production Identity Assets & Hosting:** Official Plateau State logo/crest, approved brand colour tokens (currently provisional in `resources/css/app.css`), HTTPS domain, SMTP credentials, and approved Nigerian SMS gateway adapter/credentials (`GRM_SMS_DRIVER`, `GRM_SMS_API_KEY`).
