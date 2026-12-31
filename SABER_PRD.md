# Product Requirements Document (PRD)

## Plateau State Ease of Doing Business Portal and Central Grievance Redress Mechanism (GRM)

| Document field | Value |
|---|---|
| Product | State Ease of Doing Business Portal with Central GRM |
| Programme context | State Action on Business Enabling Reforms (SABER) |
| Proposed state context | Plateau State (working assumption; confirm during inception) |
| Document type | Product Requirements Document |
| Version | 1.0 |
| Status | Draft for stakeholder validation |
| Prepared | 9 December 2026 |
| Primary technology | Laravel + Blade |
| Primary audience | State SABER Secretariat, participating MDAs, businesses, investors, citizens and implementation team |

> **Naming and product principle:** The public-facing product should be presented as the **Plateau State Ease of Doing Business Portal**, with SABER explained as the reform programme behind it. “SABER DLI 1”, “DLI 5” and similar programme terms may be retained as internal content metadata or reporting tags, but must not be the primary navigation language for visitors. The Secretariat brief specifically requires information to be titled and organised according to the service or subject a firm understands, such as “How to obtain a Certificate of Occupancy” under “Land and Property”.

---

## 1. Executive Summary

The project will deliver a professional, public-facing State Ease of Doing Business (EoDB) portal supported by a functional, State Central Grievance Redress Mechanism (GRM). The platform will provide a dependable point of access to government-to-business information, including reform documents, official procedures, service requirements, costs, timelines, Service Level Agreements (SLAs), government contacts, announcements and relevant publications.

The platform will also operate a unified grievance intake and management service. A business, investor or member of the public should have one clear route to submit a complaint or concern relating to a participating Ministry, Department or Agency (MDA). The system will register the complaint centrally, issue a unique reference number, route it to the responsible MDA, record the actions taken, monitor the response timeline, notify the complainant and preserve an auditable central record.

The product has three connected components:

1. **Public EoDB portal:** A searchable, structured information service for understanding how to interact with government when starting, operating or investing in the state.
2. **Central GRM:** A single grievance submission, routing, tracking and reporting workflow across participating MDAs.
3. **Administrative back office:** Content publishing, MDA configuration, grievance assignment, service-level monitoring, reporting, user and permission management, and audit records.

The initial release is not intended to replace every MDA’s operational system or turn the portal into a full e-permitting/payment platform. Its first responsibility is to make official information discoverable and to create a functioning, centrally monitored grievance channel. Transactional integrations can be added later when there is an approved business case and reliable integration access.

## 2. Background and Business Context

### 2.1 SABER context

The State Action on Business Enabling Reforms (SABER) programme is a World Bank-supported, performance-based programme implemented through the Federal Government and participating state governments. The programme focuses on improving the business-enabling environment, including land administration, private investment in fibre-optic infrastructure, investment promotion and public-private partnership (PPP) functions, and the efficiency and transparency of government-to-business services. The official PEBEC SABER page describes the programme scope and its Disbursement-Linked Indicators (DLIs). [PEBEC — SABER](https://www.pebec.gov.ng/saber)

The World Bank Programme Appraisal Document (PAD) describes the Programme Development Objective as improving the efficiency of land administration, the regulatory framework for private investment in fibre-optic infrastructure, services provided by investment promotion agencies and PPP units, and the efficiency and transparency of government-to-business services in participating states. [World Bank — SABER Programme Appraisal Document](https://documents1.worldbank.org/curated/en/099325109122238979/pdf/BOSIB088d393cd09608b3f09add2bcf17c9.pdf)

The portal should therefore support more than programme publicity. It should provide practical, current information that helps businesses understand government requirements, identify the right MDA, find legitimate costs and timelines, access the relevant documents and report service-delivery problems.

### 2.2 Secretariat brief: binding project requirements

The attached Secretariat brief, `EoDB.docx`, sets out the following requirements:

- Create a State Ease of Doing Business portal through which reform documents and publications can be accessed.
- Make all required published information easy for visitors to find.
- Use plain-language titles and place information under the relevant service or subject area. For example, information about obtaining a Certificate of Occupancy should be called “Process for obtaining a Certificate of Occupancy” or appear under “Land Administration”, rather than being labelled only “SABER DLI 1”.
- Create a functional State Central GRM with one unified channel for complaints, concerns and issues.
- Collect, track and manage grievances centrally across MDAs.
- Route each grievance to the relevant MDA or MDAs for resolution.
- Maintain backend records showing the central collection point for grievance data.
- Demonstrate that at least five MDAs’ queries are monitored and assigned through the central management system.
- Ensure the central register captures at least: complainant name, complainant contact information, date received, description of the issue and date the grievance was addressed by the MDA.

These are treated as mandatory acceptance requirements for the product. The five-MDA threshold is a minimum verification floor, not a technical limit. The system must support additional MDAs without redesign.

### 2.3 Additional requirements from SABER reference material

The World Bank PAD defines a GRM as a local and/or formal mechanism established to receive, assess, address and provide feedback on complaints or concerns. It states that the mechanism should acknowledge receipt, explain the response procedure and timeframe in the relevant SLA, and provide government contact details. It identifies complainant name and contact information, date received, issue and date of response as required case details. The PAD also recommends ticket IDs, documented case tracking and weekly/monthly reporting; for this project, those features are included as mandatory because the Secretariat brief calls for a central, functional and verifiable system. [World Bank PAD, DLI 5 verification material, pp. 99–100](https://documents1.worldbank.org/curated/en/099325109122238979/pdf/BOSIB088d393cd09608b3f09add2bcf17c9.pdf)

The PAD further specifies that published business procedures should identify the relevant MDA(s), sequential process steps, required documents, official costs, timeframes and applicable legal basis and/or SLA. Where official payments are required, the information should state the official fees and payment modes/locations. These fields are therefore included in the proposed service-information model.

### 2.4 Problem statement

Businesses and investors can face difficulty finding reliable, current and clearly explained information about state government requirements. Documents may exist but be difficult to locate, published under programme terminology, distributed across multiple MDA websites or presented without clear service context. This increases uncertainty, repeated visits, informal advice-seeking and the risk of misinformation about fees, requirements and timelines.

Grievances can also be fragmented across offices, phone calls, emails, paper registers or individual MDA channels. Without a central record, state-level management may find it difficult to confirm that grievances were received, assigned, addressed within the appropriate SLA and reported consistently.

### 2.5 Product vision

> **One trusted online destination to understand government business requirements, access official reform information and raise or track a service-delivery concern through a single state-wide channel.**

## 3. Product Objectives and Success Measures

### 3.1 Objectives

1. Establish an official, searchable and accessible EoDB information portal.
2. Make government-to-business services understandable through structured, plain-language service pages.
3. Provide a searchable document repository for reform documents, laws, policies, reports, plans, SLAs, fee schedules and publications.
4. Establish one central intake channel for grievances concerning participating MDAs.
5. Route and monitor complaints centrally, with clear case ownership, response history and escalation.
6. Maintain reliable evidence that the GRM is operational and covers at least five MDAs.
7. Give the Secretariat management information on service transparency, complaint volumes, response performance and unresolved issues.
8. Allow authorised state staff to maintain website content and case records without developer intervention.

### 3.2 Success measures

The platform should capture and report the following measures from launch:

| Area | Measure | Success condition |
|---|---|---|
| Discoverability | Search success and zero-result searches | Analytics identify common searches and content gaps; users can reach relevant services and documents through categories and search. |
| Content coverage | Published service profiles | All services approved for the initial scope have a complete and current service profile. |
| Document access | Searchable documents and publications | Approved reform documents and publications are published with usable titles, categories and metadata. |
| MDA coverage | Active GRM MDAs | At least five MDAs are configured, assigned responsible officers and able to receive and update cases before formal acceptance. |
| Unified intake | Grievances received centrally | All online grievances enter one central register before MDA assignment. |
| Minimum data | Completeness of mandatory grievance fields | Every submitted case records the required name, contact, received date, issue description and eventual response/addressed date. |
| Traceability | Case reference and event history | Each accepted grievance has a unique reference and a timestamped history of assignment, updates, response and closure. |
| Responsiveness | Acknowledgement and assignment time | The platform measures time to acknowledgement and MDA assignment against state-approved service standards. |
| Resolution | Cases addressed within SLA | Dashboard reports resolved cases within SLA, overdue cases, ageing and unresolved backlog. |
| Governance | Auditability | Administrative actions, access to sensitive cases and material case changes are logged. |

Numeric service targets (for example, acknowledgement within one business day or MDA assignment within a defined number of hours) must be approved by the Secretariat and participating MDAs. The PRD does not invent a Plateau-wide response deadline. Each grievance category or MDA may have its own approved SLA. Any time promise shown to the public must come from an approved policy or signed SLA.

## 4. Scope

### 4.1 In scope — Release 1 (MVP)

**Public EoDB portal**

- Official home page and institutional information.
- Business-facing navigation and subject categories.
- Service directory with searchable service profiles.
- Procedures, requirements, official charges, timelines, payment guidance, responsible MDA, service contacts and legal/SLA references.
- Publication/document library with search, filters, previews/downloads and metadata.
- News, notices, reform updates, FAQs and contact information.
- Search engine optimisation and analytics for public content.
- Mobile-responsive and accessible layouts.

**Central GRM**

- Public complaint submission without requiring the complainant to create a portal account.
- MDA/service issue selection, with a “Not sure which MDA” route to the central GRM desk.
- Unique case reference number and submission acknowledgement.
- Central grievance register and triage queue.
- Assignment to one lead MDA and, where required, one or more supporting MDAs.
- MDA officer and supervisor work queues.
- Case updates, internal notes, complainant-visible responses, attachments and status history.
- Public complaint tracking using a reference number and an additional verification step for sensitive case information.
- Email notifications and an extensible SMS notification integration.
- SLA monitoring, overdue alerts and escalation rules.
- Central dashboard, MDA-level dashboard, searchable case register and exportable reports.
- Restricted, audit-logged access to personal data and case attachments.

**Administration**

- Role-based access control.
- MDA and service configuration.
- Content management and publishing workflow.
- Document versioning and archiving.
- Grievance categories, routing rules, SLA rules and notification templates.
- Audit logs and system configuration.

### 4.2 Out of scope for MVP

The following are excluded unless separately approved:

- Replacing each MDA’s core case-management, permitting, land administration, tax or revenue system.
- Full online processing or issuance of permits, licences, Certificates of Occupancy or construction approvals.
- Online collection of government fees, payment gateway integration or reconciliation.
- A comprehensive PPP project lifecycle or procurement management platform.
- A state investment CRM, investor pipeline management system or investor aftercare case platform.
- Integration with every MDA database or legacy application.
- Native Android/iOS mobile applications.
- AI chatbot, AI-generated legal advice or automated decisions on grievances.
- Public disclosure of complainant identities or individual case details.

The MVP may provide links to existing official transactional channels where those channels are confirmed and maintained by the responsible MDA.

### 4.3 Future enhancements

- Integration with MDA permit/application systems and payment platforms.
- Additional languages, subject to translated and approved official content.
- Public, anonymised service-performance and GRM statistics.
- SMS/USSD-assisted grievance receipt for users with limited internet access.
- API access for approved state systems.
- A dedicated business/investor service account, if stakeholder research demonstrates a need.
- Expanded EoDB data dashboards and reform action-plan tracking.

## 5. Users, Personas and Permissions

### 5.1 Public users

| Persona | Primary need | Key capabilities |
|---|---|---|
| MSME/business owner | Find steps, costs, requirements and responsible offices | Browse/search services, download official documents, lodge a grievance, track a case. |
| Investor or professional adviser | Understand state requirements, rules, incentives and investment information | Search services and publications, view legal references, contact relevant MDAs, submit a grievance. |
| Citizen or service user | Raise a concern about an MDA service | Submit and track a grievance, receive updates and contact the GRM help desk. |
| Researcher/media/stakeholder | Obtain official policies, action plans and progress reports | Browse and download published resources. |

### 5.2 Internal users

| Role | Main responsibilities | Access boundary |
|---|---|---|
| Platform Super Administrator | Configure platform, users, permissions, MDAs, system settings and integrations | Full technical administration; sensitive case access should still be audited. |
| Secretariat Administrator | Oversee portal operations and central GRM | State-wide operational visibility and authorised case access. |
| Central GRM Manager | Triage incoming grievances, route cases, monitor due dates, escalate and close cases | State-wide GRM access. |
| MDA GRM Supervisor | Monitor cases assigned to their MDA, distribute workload, review responses and approve closure where policy requires | Own MDA cases, not unrelated MDA cases. |
| MDA GRM Officer | Investigate and update cases assigned to their MDA | Only cases assigned to their MDA and role. |
| Content Contributor | Draft or update service pages, publications and announcements | Draft/edit access; cannot publish without approval unless explicitly granted. |
| Content Publisher/Approver | Review, approve, schedule and publish content | Publishing rights; no automatic access to grievance details. |
| Monitoring and Evaluation/Read-only Officer | View authorised reports and export approved evidence | Read-only and privacy-filtered access. |
| Independent Verification/Read-only Reviewer | Verify website content and GRM records when formally authorised | Time-bound, read-only access to approved evidence only. |

Permissions must be granular. A role must not automatically receive access to all data merely because it is an administrative role. The system should record who viewed or changed sensitive case records.

## 6. Information Architecture and Navigation

### 6.1 Public navigation principle

Navigation must use language that businesses and citizens recognise. The DLI structure is programme terminology and must not be the only means of discovering services or publications.

### 6.2 Proposed public sitemap

```text
Home
├── Start and Run a Business
│   ├── Business Registration and Premises
│   ├── Licences and Permits
│   ├── Official Fees and Charges
│   └── Service Timelines and SLAs
├── Land and Property
│   ├── Certificate of Occupancy
│   ├── Land Search and Registration
│   ├── Survey and Land Administration
│   └── Property-related Publications
├── Planning and Building
│   ├── Building Plan Approval
│   ├── Development and Planning Permits
│   └── Inspection and Compliance
├── Infrastructure and Utilities
│   ├── Right-of-Way and Fibre Optic Infrastructure
│   ├── Electricity and Utility Infrastructure
│   ├── Mast, Tower and Antenna Permits
│   └── Road Opening and Reinstatement
├── Trade and Export
│   ├── Exporter Certification
│   ├── Trade Fees and Levies
│   └── Trade-related Guidance
├── Investment and PPP
│   ├── Invest in the State
│   ├── Investment Incentives and Guides
│   ├── Public-Private Partnerships
│   └── Investment Opportunities (only where approved information exists)
├── Publications and Resources
│   ├── Laws and Regulations
│   ├── Service-Level Agreements
│   ├── Fees and Procedures
│   ├── Reform Action Plans and Progress Reports
│   ├── Policies, Guidelines and Manuals
│   └── Reports and Data
├── Grievance Redress
│   ├── Lodge a Complaint
│   ├── Track a Complaint
│   ├── How the GRM Works
│   └── GRM Contact and Escalation Information
├── News and Announcements
├── About the Portal / About SABER
└── Contact
```

The Secretariat may adjust categories after the state’s actual service inventory is validated. Do not publish empty menu items or imply that a service exists when an MDA has not supplied verified information.

### 6.3 Home page content hierarchy

1. State identity header and clear portal name.
2. A concise, task-oriented lead message and prominent service search.
3. Three high-priority actions: **Find a Government Service**, **Browse Official Fees and Procedures**, **Lodge or Track a Complaint**.
4. Popular service categories, based on verified services and actual search behaviour.
5. Latest official notices or upcoming changes to fees/procedures, when the information is formally approved.
6. Featured publications or reform documents.
7. A short explanation of the GRM and its tracking function.
8. Contact and footer information, including privacy, accessibility and relevant official links.

Avoid a large, auto-rotating carousel as the primary home-page interaction. A single strong visual with useful actions is preferable to several generic campaign banners.

## 7. Functional Requirements — Public EoDB Portal

### 7.1 Service directory

The platform shall provide a directory of published government-to-business services.

Each service profile shall support:

- Plain-language service title (for example, “How to obtain a Certificate of Occupancy”).
- Short explanation of what the service is and who needs it.
- Relevant service category and optional internal DLI/reform tags.
- Responsible lead MDA and supporting MDA(s), where applicable.
- Eligibility or applicability conditions.
- Prerequisites and required documents.
- Numbered, sequential process steps.
- Official fees and charges, including unit/basis where relevant.
- Approved payment method and payment location/channel.
- Expected processing time or service turnaround time.
- Applicable SLA and service standards.
- Legal or regulatory basis, with links to the official source where available.
- Office address, telephone, email, website and opening hours.
- Available official online application link, if confirmed by the MDA.
- Last verified/updated date and content owner.
- Related documents, FAQs and other services.

**FR-PUB-001:** Visitors shall be able to browse services by plain-language category.

**FR-PUB-002:** Visitors shall be able to search services using terms from the business task, not only programme or DLI terminology.

**FR-PUB-003:** Each published service page shall display its responsible MDA and the required steps, documents, fees and timelines when these are available and approved.

**FR-PUB-004:** Each service page shall show a clear “Report a problem with this service” action that opens the GRM form with the relevant service/MDA preselected.

**FR-PUB-005:** Staff shall be able to mark a service as draft, published, under review, superseded or archived.

**FR-PUB-006:** Staff shall be able to set a review date and identify content that is due for revalidation.

**FR-PUB-007:** Where fee or procedure information changes, the system shall retain the previous version and record the effective date of the new version.

### 7.2 Publication and document library

The library shall serve as the authoritative public repository for approved reform documents and publications.

**Supported document classes** may include laws, regulations, policies, executive orders, service-level agreements, fees and charges schedules, service procedures, forms, reform action plans, progress reports, investment guides, PPP policies, export strategies, manuals, studies, datasets and approved notices.

Each record shall support:

| Metadata | Requirement |
|---|---|
| Display title | Required; written in a meaningful public-facing title. |
| Short description | Required; explains why the document is useful. |
| Category | Required; e.g. Land and Property, Infrastructure, Trade and Export. |
| Document type | Required; e.g. Law, SLA, Guide, Report, Form, Policy. |
| Responsible MDA | Required where applicable. |
| Publication date | Required. |
| Effective date | Optional, where relevant. |
| Review/expiry date | Optional, where relevant. |
| Version/status | Required; current, superseded, archived or withdrawn. |
| Related service | Optional, but recommended. |
| Internal programme tag | Optional; DLI/reform area metadata is not the primary public label. |
| File | PDF by default; approved office formats may be supported where necessary. |
| Accessibility information | File size, format and accessible HTML/summary where available. |

**FR-DOC-001:** Visitors shall be able to search by title, description, category, MDA, document type and relevant keywords.

**FR-DOC-002:** Visitors shall be able to filter by category, MDA, document type and publication year.

**FR-DOC-003:** Document results shall display the title, short description, document type, MDA, publication date and file type/size.

**FR-DOC-004:** A user shall be able to open a document detail page and download its file.

**FR-DOC-005:** Administrators shall be able to replace a document with a new version without deleting the old record or losing its audit history.

**FR-DOC-006:** Superseded documents shall be clearly labelled and shall link to the current version where one exists.

**FR-DOC-007:** The CMS shall prevent publication when essential metadata or the file is missing.

**FR-DOC-008:** Staff shall be able to prepare and export a document inventory for monitoring and verification.

### 7.3 Search and discoverability

- Global search shall cover services, procedures, documents, news, FAQs and relevant content pages.
- Search shall tolerate common wording variations and partial phrases.
- Search results shall be grouped by content type or allow users to filter by type.
- Search shall provide useful zero-result guidance and links to contact the help desk or lodge a GRM complaint where appropriate.
- Search analytics shall record search phrases, result selections and zero-result queries. Do not store unnecessary personally identifying details in search logs.
- DLI codes may be indexed as internal synonyms, but results must return the user-friendly service title.

### 7.4 News, notices and announcements

- Authorised staff shall create drafts, submit for review, publish, schedule and archive announcements.
- Notices about a change in fees or procedures shall state the affected service/MDA, summary of the change, date published, effective date and link to the approved source.
- Where a state policy requires advance public notice, the CMS shall allow an “effective from” date and an optional “consultation/feedback closes” date.
- The site shall visually distinguish a current notice from an archived announcement.

### 7.5 Institutional information and contact

The portal shall include a clear description of the State’s EoDB/SABER coordination arrangement, purpose, relevant secretariat contact details and official links. It must not publish unverified names, telephone numbers, personal email addresses or office addresses. All contact data shall have an accountable content owner and review date.

## 8. Functional Requirements — Central GRM

### 8.1 GRM operating principles

1. **One public entry point:** The portal shall provide one clearly identified channel for submitting a grievance concerning participating state MDAs.
2. **Central record first:** Every digital grievance shall be recorded in the central GRM before it is assigned to an MDA.
3. **Clear ownership:** Each case shall have one lead MDA and an identified responsible officer; supporting MDAs may be added where coordination is required.
4. **Traceability:** The system shall record when a grievance is received, acknowledged, triaged, assigned, updated, addressed and closed.
5. **Feedback:** The complainant shall receive acknowledgement and appropriate updates, subject to the state’s approved communication policy.
6. **Confidentiality:** Only authorised users shall see complainant contact details, case attachments and internal notes.
7. **Measurable service:** The system shall compare case progress with the relevant approved SLA.

### 8.2 Public complaint submission

The public GRM form shall be accessible without requiring the complainant to create an account. The Cross River State GRM provides a useful implementation reference: it offers a unified entry point, a service/MDA selection step, complaint submission and reference-number tracking without requiring account registration. [Cross River Unified GRM overview](https://ipb.cr.gov.ng/unified-grievance-redress-mechanism-portal/) · [Cross River GRM intake](https://grmportal.ipb.cr.gov.ng/frontend/index.php) · [Cross River complaint tracking](https://grmportal.ipb.cr.gov.ng/frontend/track.php)

**Required public form fields**

| Field | Rule |
|---|---|
| Complainant name | Required by the Secretariat’s minimum verification checklist. |
| Contact information | At least one verified or syntactically valid channel (phone or email) required; collect both where appropriate. |
| Related service/MDA | Required where known; provide “I am not sure” to route to central triage. |
| Complaint category | Required; categories configured by the Secretariat. |
| Description of issue | Required; allow a meaningful narrative. |
| Date received | System-generated at successful submission; must not be editable by public users. |
| Supporting attachment | Optional; file type and size restricted. |
| Preferred response channel | Optional or required according to approved contact policy. |
| Privacy notice acknowledgement | Required before submission. |

The system must also capture the source channel, case reference, initial status, routing decision and all subsequent case events. The exact text of the privacy notice and lawful basis for processing must be approved by the State’s authorised data protection/legal personnel before launch.

**FR-GRM-001:** A user shall be able to submit a grievance through a single public entry point.

**FR-GRM-002:** The system shall create a unique, non-sequential or sufficiently unpredictable public reference number, for example `GRM-20261209-7K4P2X`.

**FR-GRM-003:** The system shall display a submission confirmation containing the reference number, date received and the next-step explanation.

**FR-GRM-004:** The system shall send an acknowledgement through the available configured channel(s). The acknowledgement shall state the reference number, how to track the case, the expected response procedure/timeframe and official GRM contact details.

**FR-GRM-005:** A case shall not be considered successfully submitted until the central register has persisted the record and generated its reference number.

**FR-GRM-006:** The public shall not be able to choose an arbitrary MDA outside the configured list. The “not sure” option shall enter the central triage queue.

**FR-GRM-007:** The form shall show a concise warning not to upload passwords, bank card data or unrelated sensitive personal information.

### 8.3 Central intake, triage and assignment

**FR-GRM-008:** All new complaints shall appear in a central “New / Untriaged” queue.

**FR-GRM-009:** The Central GRM Manager shall be able to accept, classify, mark as duplicate, request clarification, reject with a reason, or assign a case.

**FR-GRM-010:** The system shall suggest the responsible MDA from the selected service/category mapping. The central officer must be able to confirm or amend the suggestion.

**FR-GRM-011:** The system shall support one lead MDA and multiple supporting MDAs for cross-cutting issues. The lead MDA remains accountable for coordinating the response unless the central manager changes ownership.

**FR-GRM-012:** The system shall record the assigned MDA, assigned officer, assigning officer, assignment date/time and reassignment reason.

**FR-GRM-013:** The assigned MDA shall receive a notification containing the case reference and an appropriate summary, without exposing unnecessary sensitive data in the notification body.

**FR-GRM-014:** The central GRM Manager shall be able to reassign or escalate a case with a recorded reason and complete event history.

### 8.4 MDA case management

Each MDA shall have a secure work queue for grievances assigned to it.

MDA officers shall be able to:

- View cases assigned to their MDA.
- Accept ownership or return a case to central triage with a reason if it is incorrectly routed.
- Assign a case to an authorised MDA colleague.
- Add internal notes visible only to authorised staff.
- Add complainant-visible progress updates or request clarification.
- Record investigative steps and actions taken.
- Upload permitted supporting documents.
- Propose a resolution and record the date addressed.
- Submit a response for supervisor approval where the MDA’s workflow requires it.

MDA supervisors shall be able to review cases, reassign within their MDA, approve responses and monitor SLA performance.

**FR-GRM-015:** Every case update shall be timestamped and associated with the logged-in user.

**FR-GRM-016:** Internal notes and public responses shall be stored and displayed as different message types.

**FR-GRM-017:** MDA users shall not be able to view or search cases assigned solely to other MDAs unless they are explicitly added as a supporting MDA or granted a separate authorised role.

**FR-GRM-018:** A MDA officer shall record the action taken and the date the grievance was addressed. The system shall preserve both the date of the MDA response and the date the central team or complainant confirmed closure if those occur at different times.

### 8.5 Case status model

The following statuses are proposed. Final labels may be adjusted to match the State’s adopted GRM standard operating procedure (SOP).

| Status | Meaning |
|---|---|
| Submitted | Complaint has been received centrally. |
| Acknowledged | Receipt acknowledgement has been sent. |
| Under Triage | Central GRM desk is reviewing the complaint. |
| Assigned | Lead MDA has been assigned. |
| Accepted by MDA | MDA has accepted case ownership. |
| In Progress | MDA is investigating or taking action. |
| Awaiting Complainant | Additional information is required from the complainant. |
| Escalated | Case has exceeded a rule, needs senior attention or involves multiple MDAs. |
| Response Submitted | MDA has recorded its response/action. |
| Addressed | MDA has marked the grievance as addressed and recorded the response date. |
| Closed | Central GRM officer has closed the case under the approved procedure. |
| Reopened | Case has been returned to active handling because it remains unresolved or new information was supplied. |
| Rejected / Out of Scope | Complaint was not accepted, with a documented reason and signposting where appropriate. |

Every status transition shall have a timestamp, actor and optional reason. Users shall not be permitted to skip required workflow steps unless an authorised override is recorded.

### 8.6 Public tracking

**FR-GRM-019:** A complainant shall be able to check progress using the complaint reference number.

**FR-GRM-020:** Access to personal information, attachments, internal notes or sensitive case details shall require a second verification factor, such as a one-time code sent to the contact method recorded on the case. A reference number alone should expose only a limited status summary.

**FR-GRM-021:** The tracking page shall show a safe public timeline, current status, last update, next expected action and contact route for help.

**FR-GRM-022:** The system shall not reveal MDA internal notes, personal data of officers, other complainants or confidential attachments on the public tracking page.

**FR-GRM-023:** If a case cannot be found or the user has lost the reference number, the page shall direct the user to the official GRM support contact and explain the identity verification process.

### 8.7 SLA monitoring, reminders and escalation

- The platform shall support configurable SLA policies by MDA, service, category or case priority.
- SLA configuration shall define the measurement unit, working days/hours, holidays, pause conditions, due-time calculation and escalation path.
- The system shall display elapsed time, due date, remaining time or overdue duration for authorised staff.
- Reminder and escalation schedules shall be configurable by the central GRM Manager.
- A case shall not be marked “within SLA” merely because it has been closed; the calculation must compare the relevant received/acknowledged/assigned/response timestamps against the approved rule.
- Where a case is paused while waiting for complainant information, the pause reason and start/end timestamps must be recorded. The dashboard must distinguish active handling time from total elapsed time.
- Any SLA value displayed publicly must be based on a signed or otherwise formally approved MDA SLA.

### 8.8 Central register and verification evidence

The system shall maintain one consolidated, queryable record of grievances. The central register shall support filtering by date range, MDA, service, category, status, priority and SLA outcome.

**Mandatory fields for the verification register**

1. Unique grievance reference number.
2. Complainant name.
3. Complainant contact information.
4. Date and time received.
5. Description of the issue.
6. Responsible MDA(s), including the lead MDA.
7. Date and time assigned to the MDA.
8. Current status.
9. MDA action/response.
10. Date and time grievance addressed by the MDA.
11. Date and time closed, if different.

The Secretariat shall be able to export a controlled register in CSV/XLSX and a printable PDF report. Export columns shall be configurable, with personal data excluded by default from general management reports. Only specifically authorised users may export complainant contact details.

**FR-GRM-024:** The central dashboard shall report cases received, assigned, in progress, addressed, closed, reopened, overdue and unassigned.

**FR-GRM-025:** The central dashboard shall show case volume by MDA and demonstrate activity for at least five configured MDAs.

**FR-GRM-026:** The system shall export an evidence register containing the minimum required fields, subject to role permissions.

**FR-GRM-027:** The system shall retain a timestamped event log sufficient to reconstruct how a case was received, assigned, handled and addressed.

**FR-GRM-028:** The system shall generate weekly and monthly operational reports, even though reporting cadence and public disclosure must be confirmed by the Secretariat.

### 8.9 Grievance categories and sensitive cases

The Secretariat shall define the final category list. Suggested starting categories include:

- Delay in a government-to-business service.
- Unclear or conflicting procedure/requirements.
- Unofficial payment request or fee discrepancy.
- Service-provider conduct or harassment.
- Poor communication or failure to respond.
- Application, permit or approval process concern.
- Trade, transport or levy-related issue.
- Other / Not sure.

The State must decide how allegations of corruption, fraud, sexual exploitation/abuse, harassment, security concerns or other sensitive complaints are handled. The platform shall support restricted case types, privileged access, discreet routing, protected attachments and escalation to the designated authority. Sensitive complaints must not be automatically exposed to the ordinary MDA service officer merely because the MDA was selected on the public form.

The portal must clearly distinguish this state service GRM from any separate World Bank programme-level grievance or accountability channel. The website may provide approved signposting to the relevant external channel, but must not imply that the state GRM adjudicates complaints outside its mandate.

## 9. Administration and Content Governance

### 9.1 Content publishing workflow

Proposed lifecycle:

`Draft → Submitted for Review → Reviewed → Approved → Published → Due for Review → Superseded / Archived`

- Contributors may create and edit drafts.
- Reviewers may request changes or recommend approval.
- Publishers may approve and publish within their scope.
- High-impact content such as official fees, legal procedure and SLA commitments should require approval by the responsible MDA or a formally designated authority.
- All material changes shall record author, reviewer, approver, timestamps and prior version.

### 9.2 MDA and service administration

Administrators shall manage:

- MDA name, acronym, mandate/description and official contacts.
- Active/inactive state and parent ministry, where applicable.
- Service ownership and supporting MDA mappings.
- GRM officers, supervisors and backup officers.
- Service categories and issue-to-MDA routing rules.
- SLA policy and escalation hierarchy.

A MDA must not be marked operational for GRM until at least one authorised officer and one escalation contact are configured and tested.

### 9.3 Document and service maintenance

- The CMS shall show documents/services due for review.
- The system shall record the staff member or MDA responsible for each item.
- Administrators shall be able to filter unpublished, expired, superseded and review-due content.
- Files must be stored with controlled access, validated extensions and file-size limits.
- Public document URLs should remain stable where possible; version changes should be managed at the record level.

## 10. Analytics, Reporting and Data Requirements

### 10.1 Public portal analytics

The platform should measure:

- Visits and page views by service category.
- Search queries, result clicks and zero-result searches.
- Most viewed service pages and publications.
- Document downloads by document ID and date.
- Most frequently accessed fee/procedure pages.
- GRM form start/completion and tracking-page usage.
- Referring sources and device types, where analytics configuration allows.

Analytics must be privacy-conscious and must not embed complainant details in page URLs, analytics events or third-party tracking parameters.

### 10.2 GRM management indicators

The central dashboard should report:

- Total grievances received by period.
- Complaints by MDA, service and category.
- New/untriaged, unassigned, assigned, in-progress, addressed, closed and reopened cases.
- Average and median acknowledgement, assignment and response time.
- Share of cases addressed within the relevant MDA SLA.
- Open cases by age bracket.
- Overdue cases and escalation count.
- Cases awaiting complainant response.
- Number of MDAs receiving and updating cases.
- Reassignment and return-to-triage frequency.

Filters should include date range, MDA, service, category, status, priority and SLA outcome. All charts and tables should be exportable where user permissions permit.

### 10.3 Data quality controls

- Required fields must be validated at entry.
- Received and event timestamps must be system-generated and stored consistently (UTC in storage, displayed in Africa/Lagos time).
- MDA and service values must come from controlled master data rather than free-text fields wherever possible.
- Duplicate detection may flag similar cases but shall not automatically delete or merge a grievance.
- The system shall retain the original submitted text and preserve subsequent corrections as events or versioned changes.
- Reports must distinguish “addressed by MDA” from “closed by central GRM”.

## 11. UI/UX and Visual Design Direction

### 11.1 Design objective

The website must look and behave like a credible state government digital service, not a generic AI-generated marketing template. It should communicate authority, clarity and practical usefulness. The visual language should be editorial and information-led, with disciplined typography, restrained colour, consistent spacing, strong content hierarchy, accessible forms and predictable components.

### 11.2 External design references and what to learn from them

| Reference | Observed pattern | Design lesson for this project |
|---|---|---|
| [GOV.UK Design System](https://design-system.service.gov.uk/) | Government-specific styles, reusable components and task-oriented patterns for forms, navigation and content. | Use consistent, tested components; make forms plain, accessible and predictable. Do not copy UK branding. |
| [Government of Rwanda Website Guidelines](https://guidelines.risa.gov.rw/books/government-of-rwanda-websites-guideline) | Institutional website guidance covering consistent identity, navigation, typography, search, layout, responsiveness and accessibility. | Establish a deliberate design system and content governance instead of styling every page independently. |
| [Cross River Unified GRM](https://ipb.cr.gov.ng/unified-grievance-redress-mechanism-portal/) | Central GRM introduction, clear lodge/track actions and explanation of the complaint journey. | Keep the GRM entry page simple; explain the process before or alongside the form. |
| [Cross River GRM intake](https://grmportal.ipb.cr.gov.ng/frontend/index.php) | Step-based process: choose MDA/service, fill form and confirm. | Use a guided, progressive complaint form with MDA/service mapping. |
| [Enugu Investment Development Authority — Publications](https://investment.enugustate.gov.ng/publications/) | A publication register that gives each resource a service/reform description and publication date. | Provide clear public titles and contextual descriptions; include DLI mapping only as secondary metadata. |
| [Kogi SABER Online Document Centre](https://kogistate.gov.ng/saber-online-document-centre/) | Searchable document inventory with category, type and ordering controls. | Use a real document catalogue with filters, not a wall of PDF links. |
| [Adamawa State SABER portal](https://saber.adamawastate.gov.ng/) | A state-specific SABER portal with reform-area coverage and separate report/document sections. | Keep the state-specific programme context and reform information discoverable; maintain content freshness and consistent editorial quality. |

These are functional and content-design references, not templates to copy. The final design should be based on stakeholder validation, approved state identity assets and usability testing with actual businesses and MDA staff.

### 11.3 Visual direction

**Recommended visual character:**

- Institutional, modern, calm and confident.
- Strong grid and alignment; generous but controlled whitespace.
- Editorial content layout with clear headings and readable body text.
- Neutral surfaces, subtle separators and limited accent colours.
- Restrained use of cards; use tables and structured lists where they communicate better.
- High-contrast buttons and links with clear labels.
- Clear focus states and accessible form errors.
- Real, local and properly licensed photography where a photograph adds meaning.

**Provisional design tokens — subject to the state’s approved identity guide:**

| Token | Suggested value | Use |
|---|---|---|
| Ink / primary text | `#182B3A` | Main text, headings and dark navigation elements. |
| Primary brand | `#1E5A50` | Primary actions, active navigation and selected states. |
| Accent | `#B4873B` | Small emphasis, labels and key highlights. |
| Page background | `#F6F7F5` | Main neutral canvas. |
| Surface | `#FFFFFF` | Content areas, forms and tables. |
| Border | `#D9DEE2` | Dividers, table borders and inputs. |
| Error | `#A52A2A` | Validation and critical warnings. |
| Success | `#246B45` | Confirmed success states. |

The proposed colours are design placeholders, not a claim about official Plateau State brand values. Replace them with approved government/agency colours and logo assets after confirmation. Do not invent a State seal, official crest, partner logo or programme endorsement badge.

**Typography:** Use a highly readable sans-serif such as Source Sans 3 or Public Sans for body text and interface labels. A restrained display face may be used for selected page headings, but readability and consistency take priority. Fonts should be self-hosted or sourced from a reliable, licensed provider and should not block content rendering.

**Photography:** Use real, state-relevant images of business activity, markets, productive sectors, infrastructure and public-facing service environments. Avoid fabricated photographs of government officials, fake investment projects, generic glass-office stock imagery or AI-created documentary-looking scenes. All images need appropriate rights, captions where necessary and meaningful alternative text.

### 11.4 Page-level UX specifications

**Home page**

- State identity bar with portal name, restrained navigation and clear contact access.
- A strong lead section with one direct proposition and a service-search field.
- Immediate access to “Find a Service”, “Browse Fees and Procedures”, “Lodge a Complaint” and “Track a Complaint”.
- Popular service topics based on verified content.
- A clean latest-publications/notice area.
- A small, clear “How the GRM works” explainer.

**Service detail page**

- Plain-language title and a short description.
- A visible “Responsible MDA” and last-updated label.
- A summary panel for cost, expected timeline and where/how to apply.
- Sequential numbered steps.
- Required-document checklist.
- Official/legal basis and downloadable forms.
- MDA contact details.
- Related services and “Report a problem with this service”.

**Document library**

- Search bar at the top.
- Filters for category, document type, MDA and year.
- Results presented as a readable table or list, not large decorative cards.
- Clear format/size/date labels and direct download action.
- Superseded files visibly marked and linked to current versions.

**GRM landing page**

- Clear statement of what can be reported.
- A prominent “Lodge a Complaint” and separate “Track a Complaint” action.
- A simple step diagram or ordered list: Submit → Acknowledgement → MDA Assignment → Review/Action → Response → Closure.
- Expected service standard, contact details and escalation route.
- Privacy/confidentiality explanation before form submission.

**GRM submission form**

- Short, clearly labelled steps.
- MDA/service selection before long-form complaint details.
- Conditional routing assistance and “Not sure” path.
- Inline validation, save-safe progress where technically feasible and clear upload instructions.
- Confirmation page that prominently displays the reference number and tracking instructions.

**Staff dashboard**

- Information-dense but uncluttered operational layout.
- Work queue as the primary content, with overdue and unassigned cases prominent.
- Filters and saved views for MDA, status, date and category.
- Charts only where they add operational insight; avoid decorative dashboards that obscure actual case records.

### 11.5 Responsive and accessibility requirements

- Mobile-first layouts, including the public complaint form and tracking page.
- Keyboard-operable navigation, forms, filters, dialogs and tables.
- Semantic headings, landmarks, labels, help text and error messages.
- Sufficient colour contrast and visible focus indicators.
- Do not use colour alone to indicate case status.
- Provide text alternatives for non-text content.
- Tables must remain usable on small screens, using responsive patterns rather than forcing page-wide horizontal scrolling where avoidable.
- Target **WCAG 2.2 AA** as the design and testing benchmark. W3C describes WCAG 2.2 as an international standard for making web content more accessible. [W3C — WCAG 2 Overview](https://www.w3.org/WAI/standards-guidelines/wcag/)

## 12. Technical Architecture

### 12.1 Architecture approach

Use a **modular Laravel monolith**. The public website, CMS, GRM, reporting and administration should be separate application modules within one maintainable Laravel codebase and one primary relational database. Do not introduce microservices or a JavaScript SPA for the MVP.

### 12.2 Recommended stack

| Layer | Technology | Notes |
|---|---|---|
| Backend | Laravel 13 (or latest supported stable release at project start) | Laravel 13 was released on 17 March 2026 and supports PHP 8.3–8.5 according to Laravel’s release notes. Confirm hosting compatibility before locking the exact version. |
| Language/runtime | PHP 8.3+ compatible with selected Laravel release | Use a currently supported PHP release. |
| Frontend rendering | Laravel Blade | Server-rendered pages for public content, staff dashboards and forms. |
| CSS | Tailwind CSS | Use a controlled design-token layer and reusable Blade components. |
| Lightweight interactions | Alpine.js | Dropdowns, tabs, conditional form behaviour and minor interface interactions only. |
| Database | MySQL 8.0+ | Relational storage for CMS, users, services, grievances and audit records. |
| Cache / queues | Redis where hosting supports it; database queue as fallback | Notifications, scheduled tasks, exports and other background jobs. |
| Build tooling | Vite | Compile and version frontend assets. |
| Charts | Chart.js or another lightweight chart library | Use for operational metrics, not decorative visuals. |
| Search | MySQL full-text for MVP; optional Meilisearch in later phase | Search by service title, description, document metadata and content. |
| File storage | Private server/object storage for case files; public controlled storage for published documents | Do not store sensitive complaint attachments in a public web directory. |
| Email | SMTP or approved transactional email provider | Queue outgoing messages and retain delivery logs. |
| SMS | Approved Nigerian SMS gateway, configurable | Provider and procurement decision to be made by the State. |
| Authentication | Laravel session authentication | Add MFA for privileged staff accounts. |
| Permissions | Laravel policies/gates and role-permission package if approved | Enforce MDA data boundaries at query and policy level. |

Laravel official release reference: [Laravel Release Notes](https://laravel.com/php/docs/releases).

### 12.3 Logical modules

1. **Public Website Module:** Home, about, contact, news, FAQs, notices and static pages.
2. **Service Information Module:** Service catalogue, procedures, steps, fees, SLAs, legal references and MDA information.
3. **Document Repository Module:** Document metadata, categories, uploads, version history, search and download records.
4. **GRM Module:** Intake, central triage, assignment, MDA case work queues, messaging, attachments, statuses, SLA timers, escalation and closure.
5. **Reporting and Analytics Module:** Portal analytics, service content coverage and GRM performance reports.
6. **CMS Module:** Content drafting, review, approval, publishing and archive management.
7. **Identity and Access Module:** Users, roles, permissions, MFA and MDA-level scope.
8. **Audit and Configuration Module:** System settings, configuration history, audit events and notification templates.

### 12.4 Suggested application structure

```text
app/
├── Actions/
│   ├── Grievances/
│   ├── Publishing/
│   └── Reporting/
├── Enums/
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   ├── Grm/
│   │   └── Admin/
│   ├── Middleware/
│   └── Requests/
├── Jobs/
│   ├── SendGrievanceAcknowledgement.php
│   ├── SendGrievanceNotification.php
│   └── GenerateGrmReport.php
├── Models/
├── Notifications/
├── Policies/
├── Services/
│   ├── Grm/
│   ├── Search/
│   └── Reporting/
└── Support/
resources/views/
├── layouts/
├── components/
├── public/
│   ├── home.blade.php
│   ├── services/
│   ├── documents/
│   ├── grm/
│   └── pages/
├── grm/
│   ├── central/
│   └── mda/
└── admin/
    ├── dashboard/
    ├── content/
    ├── services/
    ├── documents/
    ├── mdas/
    ├── users/
    ├── reports/
    └── settings/
```

The final structure may be adapted to Laravel conventions and the existing repository, but public-facing views and internal administration must remain clearly separated.

## 13. Core Data Model

The implementation should use normalised relational tables and explicit foreign keys. The following is the proposed logical model, not a mandate to create one table per bullet if a well-justified Laravel design uses a different normalisation.

### 13.1 Core content and service entities

- `mdas`: MDA name, acronym, description, parent ministry, address, phone, email, website, active status.
- `users`: staff accounts, identity and account status.
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions` or equivalent.
- `service_categories`: public category name, slug, description and sort order.
- `services`: title, slug, summary, category, lead MDA, status, owner, review date and publication dates.
- `service_mda`: supporting MDA relationship.
- `service_steps`: ordered instructions.
- `service_requirements`: document/prerequisite name and explanation.
- `service_fees`: charge name, amount/rate, unit, currency, effective dates, payment method and legal source.
- `service_slas`: turnaround value/unit, conditions, effective dates and approving authority.
- `legal_references`: law/regulation/SLA title, section/reference and URL or linked document.
- `publications`: title, slug, description, category, type, responsible MDA, dates, status and current-version pointer.
- `publication_versions`: file path, version, uploaded by, publication date, supersedes relationship and checksum.
- `publication_tags`: optional programme/DLI/internal tags.
- `news_posts`, `faqs`, `pages`, `announcements`.

### 13.2 GRM entities

- `grievance_categories`: category name, description and active state.
- `grievances`: unique reference, complainant identity/contact, issue description, received timestamp, channel, category, service, lead MDA, status, priority, SLA policy, response/addressed timestamp and closure timestamp.
- `grievance_assignments`: case, MDA, assigned officer, role (lead/support), assigned by, assignment time, acceptance time, reassignment time and reason.
- `grievance_events`: append-only case timeline for status changes, actions, escalation and key workflow events.
- `grievance_messages`: internal notes and complainant-visible messages as distinct message types.
- `grievance_attachments`: private file metadata, storage path, mime type, size, checksum, uploaded by and visibility.
- `grievance_sla_policies`: target, unit, working calendar, pause rules and escalation settings.
- `grievance_escalations`: escalation level, reason, assigned authority and timestamps.
- `grievance_notifications`: notification type, destination, delivery provider, status, attempt count and timestamps.

### 13.3 Platform governance entities

- `audit_logs`: actor, action, record type/id, timestamp, IP/session metadata where appropriate, before/after summary and reason.
- `content_reviews`: content record, reviewer, decision, comment and timestamp.
- `system_settings`: approved configurable values.
- `search_logs`: query, filters, result count, selected result and timestamp, without unnecessary personal data.
- `feedback`: page or service feedback, optional contact details only where necessary.

### 13.4 Key data rules

- Use stable primary keys and foreign keys; do not use a document title or MDA acronym as the relational key.
- Use soft deletion only where appropriate. Never hard-delete grievance history or audit records through ordinary administration.
- Store system timestamps in UTC and display them in `Africa/Lagos` local time.
- Encrypt sensitive complainant fields at rest using an application-managed encryption strategy and protect decryption keys through environment/secret management.
- Keep GRM attachments private and serve them through authorised download controllers or short-lived signed links.
- Retain old publication versions and fee/service records for audit and historical reference.
- Apply appropriate retention and secure disposal rules after the State approves a records-retention schedule.

## 14. Security, Privacy and Compliance

### 14.1 Privacy by design

The GRM processes personal information such as names, phone numbers, email addresses, complaint narratives and attachments. The system must be designed in line with the Nigeria Data Protection Act 2023 and current NDPC guidance. The Act establishes the legal framework for personal information processing and requires fair, lawful and accountable handling. The NDPC’s 2025 General Application and Implementation Directive materials emphasise privacy by design/default and safeguards. [Nigeria Data Protection Act 2023](https://ndpc.gov.ng/wp-content/uploads/2024/03/Nigeria_Data_Protection_Act_2023.pdf) · [NDPC General Application and Implementation Directive 2025](https://ndpc.gov.ng/wp-content/uploads/2025/03/NDP-ACT-GAID-2025-MARCH-20TH.pdf)

Before go-live, the State should:

- Identify the government entity acting as data controller and relevant processors.
- Approve a privacy notice describing purpose, lawful basis, information collected, access, retention, contact point and data-subject rights.
- Complete a Data Protection Impact Assessment if required by the nature and risk of processing.
- Approve retention periods for closed and sensitive grievances.
- Define access and disclosure rules for complainant identity and grievance attachments.
- Execute appropriate data-processing agreements with hosting, email and SMS service providers.
- Establish an incident and breach-response procedure.

### 14.2 Security controls

- Enforce HTTPS across the entire portal.
- Use secure password hashing and MFA for privileged users.
- Enforce role-based permissions, MDA data isolation and least privilege.
- Apply CSRF protection, output escaping, request validation, rate limiting and secure session settings.
- Protect complaint submission and tracking endpoints against automated abuse.
- Restrict attachment extensions, MIME types, file sizes and executable content; scan uploads where infrastructure supports it.
- Store private files outside the public web root or in private object storage.
- Use short-lived, authorised file links rather than public attachment URLs.
- Record privileged access, exports, case reassignment, changes to case status and publication of official information.
- Maintain encrypted backups and regularly test restoration.
- Separate development, staging and production environments. Do not use live complaint data in development or testing.
- Apply security updates to Laravel, PHP, server packages and third-party dependencies.

### 14.3 Records and auditability

The system shall preserve an auditable history of grievance actions and published document changes. Administrative users must not be able to silently alter or remove previous case events. Audit access and retention must be defined by the State’s records policy.

## 15. Non-Functional Requirements

| Category | Requirement |
|---|---|
| Availability | Production availability target to be agreed with the State and hosting provider; planned maintenance must be communicated. |
| Performance | Public pages should load quickly on mid-range mobile devices and constrained connections; compress and appropriately size images and files. |
| Responsiveness | Support current major desktop, tablet and mobile browsers. |
| Accessibility | Target WCAG 2.2 AA and validate critical user journeys with keyboard and screen-reader testing. |
| Scalability | Support additional MDAs, documents, services and grievance volume without schema redesign. |
| Maintainability | Modular Laravel code, reusable Blade components, service classes, automated tests and documented configuration. |
| Data integrity | Foreign keys, server-side validation, transaction-safe grievance submission and immutable event history. |
| Security | Apply secure development practices, least privilege, MFA for privileged roles and private case-file storage. |
| Interoperability | Keep clear module boundaries and use documented APIs/webhooks only where a later integration is approved. |
| Search | Provide relevant, filterable service and document search; log zero-result searches for content improvement. |
| Localisation | Display date/time in Africa/Lagos time; English is the initial content language unless otherwise directed. |
| Backup and recovery | Backup frequency, recovery time objective (RTO) and recovery point objective (RPO) to be agreed and tested before production launch. |
| Browser support | Latest stable Chrome, Edge, Firefox and Safari, plus supported Android/iOS browsers. |

## 16. Acceptance Criteria

### 16.1 Public portal acceptance

- [ ] The public can reach the portal without login.
- [ ] Primary navigation uses business/service language rather than exposing DLI labels as the main navigation structure.
- [ ] Visitors can search and filter service information and publications.
- [ ] Each approved service profile identifies the responsible MDA and displays available official steps, requirements, fees, timelines and references.
- [ ] Each approved document has a plain-language title, description, category, type, date and download link.
- [ ] Superseded documents are labelled and link to the current version where available.
- [ ] Content can be drafted, reviewed, approved and published by authorised staff.
- [ ] The site works on mobile and passes agreed accessibility checks.

### 16.2 Central GRM acceptance

- [ ] A single, clearly visible public channel accepts grievances for participating MDAs.
- [ ] Public users can submit a grievance without creating a portal account.
- [ ] Every submitted grievance is stored in one central database/register.
- [ ] Every submitted grievance receives a unique reference number.
- [ ] The form captures complainant name, contact information, date received and issue description.
- [ ] The system records the MDA assigned and assignment date.
- [ ] At least five MDAs are configured, with designated and tested GRM officers/supervisors.
- [ ] A central officer can see and assign grievances to the five or more MDAs from one dashboard.
- [ ] MDA users can update only cases within their authorised scope.
- [ ] The system records the MDA response/action and date addressed.
- [ ] Complainants receive acknowledgement with reference number and approved response procedure/timeframe.
- [ ] Complainants can track progress using their reference number and appropriate verification.
- [ ] Internal notes are not visible on the public tracking page.
- [ ] Central management can export a register containing the Secretariat’s mandatory verification fields.
- [ ] The system can demonstrate case monitoring and assignment activity across at least five MDAs using test/UAT cases and then real operational cases after launch.
- [ ] Status history, assignment history and key administrative events are auditable.
- [ ] Dashboard reporting shows received, assigned, addressed, unresolved and overdue cases by MDA.

### 16.3 Security and operational acceptance

- [ ] HTTPS is enabled.
- [ ] MFA is enabled for privileged accounts.
- [ ] Role and MDA permissions have been tested, including negative access tests.
- [ ] Sensitive attachments are not publicly accessible.
- [ ] Privacy notice and records-retention rules are approved.
- [ ] Backup and restore procedure has been tested.
- [ ] Email notification delivery is tested; SMS is tested if included in the contracted MVP.
- [ ] Critical user journeys pass functional, accessibility and security tests.

## 17. Recommended Test Scenarios

1. A business owner searches “get a building permit” and finds the relevant page without knowing the DLI number.
2. A user searches “Certificate of Occupancy” and finds the correct land-administration process and supporting documents.
3. A visitor filters the document library by category, MDA, type and publication year and downloads the current approved document.
4. An MDA contributor drafts a new service procedure; the authorised reviewer requests a correction; the publisher approves it; the published page displays the correct version.
5. A complainant selects an MDA service, submits a complaint and receives a unique reference number and acknowledgement.
6. A complainant selects “I am not sure” and the case enters the central triage queue.
7. A central GRM manager assigns one grievance to a lead MDA and adds a supporting MDA.
8. An MDA officer updates a case and records action taken; the central manager can see the updated timeline.
9. An MDA officer attempts to view a case assigned to another MDA and is denied access.
10. A complainant tracks a case and sees the public status but cannot view internal notes or attachments.
11. A case passes its approved SLA due date and appears in the overdue queue with escalation indicators.
12. An MDA marks a case addressed; the system records the response date and retains the separate closure date.
13. A central manager exports the central register and demonstrates the required fields and five-MDA coverage.
14. A user submits invalid or malicious file content and the upload is rejected safely.
15. A keyboard-only user completes the search, complaint submission and tracking journeys.
16. A staff account is disabled and can no longer access the system; its previous actions remain in the audit trail.

## 18. Delivery Plan and Phasing

### Phase 0 — Inception and validation

- Confirm target state, brand identity, domain and hosting constraints.
- Identify the SABER Secretariat/portal owner and GRM central operating unit.
- Obtain current service inventory and list of business-enabling MDAs.
- Validate at least five initial GRM MDAs, their contacts, supervisors and case-routing responsibilities.
- Obtain signed SLAs, approved response timelines, escalation rules and contact details.
- Collect approved documents, service procedures, fee schedules, laws, notices and reports.
- Agree privacy notice, records-retention policy and sensitive grievance handling SOP.
- Confirm email/SMS providers, hosting, backup and operations arrangements.

### Phase 1 — Product foundation and design system

- Repository audit and technical setup.
- Database schema and authentication/permissions foundation.
- Public design system and responsive Blade layout.
- Navigation, homepage, service directory, service details and document library.
- CMS content workflow and MDA master data.

### Phase 2 — Central GRM

- Public grievance submission and tracking.
- Central triage queue and MDA assignment.
- MDA work queues, messages, status updates and response records.
- SLA timer, reminders, escalation and notifications.
- Central register, reports and exports.
- Minimum five MDA configuration and permission tests.

### Phase 3 — Analytics, evidence and operational readiness

- Portal analytics and GRM performance dashboard.
- Exportable verification register and reporting pack.
- Data migration and content validation.
- UAT with businesses, Secretariat and participating MDAs.
- Accessibility, performance, privacy and security testing.
- Staff training, operational manual and go-live checklist.

### Phase 4 — Post-launch enhancement

- Monitor search and content gaps.
- Improve service information based on feedback.
- Add more MDAs and services.
- Consider integrations, multilingual content and public aggregate dashboards based on approved demand.

## 19. Key Risks, Dependencies and Mitigations

| Risk / dependency | Potential impact | Mitigation |
|---|---|---|
| Incomplete or outdated MDA service information | Public portal becomes unreliable and damages trust. | Assign a content owner per MDA; require approval and periodic review dates; show last-updated labels. |
| Unapproved fees or response timelines | Incorrect public information and disputes. | Publish only formally verified values with effective dates and source references. |
| Weak MDA participation | Cases remain unassigned or unresolved. | Obtain formal MDA designation, primary and backup officers, escalation contacts and training before activation. |
| Central GRM has no operating SOP | Technology exists but complaints are not managed consistently. | Approve a GRM SOP covering triage, routing, response, escalation, sensitive cases and closure. |
| Unclear responsibility for multi-MDA cases | Delays and accountability gaps. | Assign one lead MDA and require a recorded coordinating owner. |
| Privacy breach involving complainant data | Legal, safety and reputational harm. | Privacy by design, strict access boundaries, private file storage, MFA, audit logs and staff training. |
| Hosting lacks required PHP/queue/backup support | Deployment or reliability issues. | Complete hosting assessment before stack version is locked; select compatible managed hosting. |
| Low public awareness | Low adoption and limited grievance intake. | Publish clear portal link through MDA websites, official social channels, business associations and service offices. |
| Content is organised around DLIs rather than user tasks | Visitors cannot find useful information. | Enforce public-facing content taxonomy and plain-language title rules in the CMS. |
| Over-customised or generic visual design | Low trust and poor usability. | Use a documented design system, actual state assets, real local photography and usability reviews. |

## 20. Assumptions and Decisions Requiring Stakeholder Confirmation

The PRD uses these working assumptions. They must be confirmed before detailed implementation:

1. **State identity:** Plateau State is assumed based on the related PIPRA workstream. Confirm the official portal name, state identity assets, logo/seal, colours and domain.
2. **Operating owner:** Confirm which office/secretariat owns the portal, who approves public content and which office operates the central GRM desk.
3. **Initial MDA scope:** Confirm the first five or more MDAs and the service categories mapped to each MDA.
4. **SLA policy:** Obtain approved service response and grievance response timelines. Do not copy Cross River’s stated 96-hour handling statement or another state’s SLA as a Plateau commitment.
5. **GRM channels:** Confirm whether email, SMS, telephone and walk-in/manual complaints will be accepted in addition to the online form, and who enters offline cases into the central register.
6. **Identity and privacy:** Confirm whether name and contact are mandatory in every grievance type, the handling of confidential complainants, the authorised lawful basis, privacy notice and retention rules.
7. **Sensitive cases:** Confirm restricted routing and escalation for corruption, fraud, harassment, SEA/SH or other protected categories.
8. **Content inventory:** Obtain verified service procedures, fees, SLAs, legal references, publications and their responsible MDA owners.
9. **Integrations:** Confirm approved email/SMS providers and any existing MDA systems to be linked.
10. **Infrastructure:** Confirm hosting, backup, domain, certificate, SMTP, logging, security monitoring and deployment access.

## 21. Research Notes and External References

The following public sources informed the requirements and design direction. The Secretariat’s attached `EoDB.docx` remains the controlling project brief where requirements differ.

1. **Presidential Enabling Business Environment Council (PEBEC), SABER programme page** — programme objectives, reform areas and DLI structure: https://www.pebec.gov.ng/saber
2. **World Bank, Nigeria: State Action on Business Enabling Reforms (SABER) Programme Appraisal Document, P177442** — programme objective; DLI 5 definition of GRM; acknowledgement, service timeframe, government contacts and core grievance information; service information requirements and verification process: https://documents1.worldbank.org/curated/en/099325109122238979/pdf/BOSIB088d393cd09608b3f09add2bcf17c9.pdf
3. **World Bank, SABER Disclosable Restructuring Paper, 12 March 2026** — current programme restructuring reference; useful for avoiding hard-coded programme dates and ensuring that programme-period content remains configurable: https://documents.worldbank.org/en/publication/documents-reports/documentdetail/099031226082534947
4. **Adamawa State SABER Portal** — state-specific reform portal, reform-area pages, document library and reports: https://saber.adamawastate.gov.ng/
5. **Cross River State Unified GRM overview** — public complaint route, track action, no-account submission explanation and complaint journey: https://ipb.cr.gov.ng/unified-grievance-redress-mechanism-portal/
6. **Cross River State GRM intake** — MDA/service selection and multi-step submission: https://grmportal.ipb.cr.gov.ng/frontend/index.php
7. **Cross River State complaint tracking** — reference-number-based status search: https://grmportal.ipb.cr.gov.ng/frontend/track.php
8. **Enugu State Investment Development Authority, Publications** — publication register with plain-language service document titles, categories, DLI/reform descriptions and dates: https://investment.enugustate.gov.ng/publications/
9. **Kogi State Government, SABER Online Document Centre** — searchable document catalogue with category, type and ordering filters: https://kogistate.gov.ng/saber-online-document-centre/
10. **GOV.UK Design System** — reusable public-service styles, components, patterns and accessibility guidance: https://design-system.service.gov.uk/
11. **Rwanda Information Society Authority, Government of Rwanda Websites Guideline** — government website consistency, navigation, search, responsiveness, accessibility and content-management guidance: https://guidelines.risa.gov.rw/books/government-of-rwanda-websites-guideline
12. **W3C Web Accessibility Initiative, WCAG 2 Overview** — accessibility standard and WCAG 2.2 guidance: https://www.w3.org/WAI/standards-guidelines/wcag/
13. **Laravel Release Notes** — current Laravel version and support policy; verify again at implementation start: https://laravel.com/php/docs/releases
14. **Nigeria Data Protection Commission, Nigeria Data Protection Act 2023** — statutory framework for personal data processing: https://ndpc.gov.ng/wp-content/uploads/2024/03/Nigeria_Data_Protection_Act_2023.pdf
15. **Nigeria Data Protection Commission, General Application and Implementation Directive (2025)** — implementation guidance, including privacy by design/default: https://ndpc.gov.ng/wp-content/uploads/2025/03/NDP-ACT-GAID-2025-MARCH-20TH.pdf

---

# Appendix A — Antigravity Project Build Prompt

Copy the prompt below into Antigravity after adding this PRD to the project workspace as the primary product reference.

```text
You are acting as a senior product engineer, Laravel software architect, business analyst, UI/UX designer and QA lead. Your task is to scaffold and implement the “Plateau State Ease of Doing Business Portal with Central Grievance Redress Mechanism (GRM)” described in the attached SABER_PRD.md.

The PRD is the primary source of truth. Read it completely before making implementation decisions. Do not silently omit requirements, invent government policies, fabricate fees, create false official statistics, or make up MDA contacts. Where state-specific data is unavailable, build the configurable data structure and use clearly labelled demo placeholders only in local development. Never seed fabricated content into production.

PRODUCT GOAL
Build a professional public-sector digital service, not a generic AI-generated marketing website. The public product should be presented as the State Ease of Doing Business Portal. SABER is the programme context, not the only navigation language. Businesses must be able to find official procedures and documents using plain-language service terms. The Central GRM must provide a single public intake route, central case register, routing to at least five configured MDAs, case tracking, SLA monitoring, reporting and auditable records.

NON-NEGOTIABLE TECHNOLOGY CONSTRAINTS
- Backend: Laravel 13 or the latest supported stable Laravel version compatible with the selected hosting/runtime.
- PHP: version supported by that Laravel release; verify this before scaffolding.
- Frontend: Blade server-rendered templates.
- CSS: Tailwind CSS with a documented design-token system.
- Small UI interactions: Alpine.js only where necessary.
- Database: MySQL 8.0+.
- Build assets with Vite.
- Use Laravel queues for notifications and report generation where available.
- Do not introduce React, Vue, Next.js, a separate SPA frontend or microservices for the MVP.
- Use a modular monolith with clear boundaries between public portal, CMS, GRM, reports and administration.

FIRST ACTION — REPOSITORY AND REQUIREMENTS AUDIT
1. Inspect the existing repository before changing files. Identify the Laravel/PHP versions, installed packages, database configuration, existing routes, models, migrations, views, assets, authentication and deployment assumptions.
2. If this is an existing application, preserve working features and naming conventions unless a documented change is required. Do not overwrite or recreate a working project blindly.
3. If the repository is empty, scaffold a clean Laravel application using the version verified above.
4. Produce a short implementation plan and requirements traceability checklist mapping each PRD requirement to a module, route/view, database entity and test.
5. Identify unresolved state-policy inputs (MDA list, SLA times, approved fees, contact information, privacy notice, sensitive-case procedure). Build configuration support for them; do not invent them.

DESIGN DIRECTION
Create a polished, restrained, institutional website inspired by the usability principles and reusable patterns of GOV.UK Design System and Rwanda’s Government Website Guidelines, while retaining the approved Plateau State identity. These are references for quality and structure, not a design to copy.
- Use a disciplined grid, clear typographic hierarchy, strong contrast and purposeful whitespace.
- Use real state-approved logos/identity assets only. Do not invent a state seal, ministry logo or programme endorsement.
- Use an editorial homepage with one strong lead section, a practical service search and clear actions.
- Make “Find a Government Service”, “Browse Fees and Procedures”, “Lodge a Complaint” and “Track a Complaint” immediately visible.
- Build service detail pages around responsible MDA, cost, timeline, steps, documents, legal basis, contact details and last-updated date.
- Build the document library as a searchable, filterable catalogue/table with title, category, document type, MDA, publication date and file size.
- Make the GRM landing page explain the process and separate “Lodge” from “Track”.
- Make staff dashboards operational and information-led: actionable queues, overdue cases and filters first; charts second.
- Avoid generic gradients, oversized rounded-card grids, decorative glassmorphism, floating blobs, random icon rows, fake dashboard metrics, meaningless slogans, excessive animation, automatic hero carousels and AI-generated-looking stock photography.
- Use actual local imagery only where available and approved. Otherwise use refined colour blocks, typographic composition and neutral placeholders.
- Create reusable Blade components for buttons, navigation, breadcrumbs, alerts, badges, form fields, data tables, empty states, pagination, document rows and status timelines.
- Make the entire public and administrative experience responsive and target WCAG 2.2 AA.
- Use consistent spacing, typography, border, colour and focus tokens. Do not style each page independently.

IMPLEMENTATION ORDER
Stage 1 — Foundation
- Configure Laravel, MySQL, Vite, Tailwind, Alpine and environment settings.
- Implement authentication, role/permission foundations, admin layout and public layout.
- Add migrations and models for MDAs, service categories, services, publications, users, roles, permissions and audit logs.
- Add factories/seeders only for clearly labelled local demo data.
- Write feature tests for authentication and access boundaries.

Stage 2 — Public EoDB website
- Implement home, about, contact, service directory, service detail, document library, document detail, news/announcements, FAQs and static information pages.
- Implement plain-language taxonomy. DLI/reform area can be secondary metadata but must not be the only category or menu label.
- Implement search and filters for service pages and documents.
- Implement CMS create/edit/review/approve/publish/archive workflow with document versioning.
- Enforce service-page completeness: responsible MDA, steps, requirements, fees, timelines, legal references, contact information and update date where available.

Stage 3 — Central GRM public workflows
- Implement public complaint submission without requiring user registration.
- Capture complainant name, contact information, date received (system-generated), issue description, category, related service/MDA and optional attachments.
- Provide “Not sure which MDA” for central triage.
- Generate a unique grievance reference after the central database transaction commits.
- Show a confirmation page and send queued acknowledgement notifications.
- Implement complaint tracking by reference number with an additional verification step before revealing sensitive information.
- Never expose internal notes, private attachments or personal information on a public tracking page.

Stage 4 — Central and MDA case management
- Implement central intake/triage queue.
- Implement lead-MDA and supporting-MDA assignment.
- Implement MDA-specific queues, officer assignment, supervisor review, internal notes, complainant-visible responses, attachment handling, status events and reassignment history.
- Implement the proposed status workflow from the PRD.
- Enforce MDA access isolation with policies and query scopes. Add negative tests proving an MDA user cannot view another MDA’s cases.
- Preserve grievance events and audit history; do not hard-delete cases.

Stage 5 — SLA, notifications and reporting
- Implement configurable SLA rules; do not hard-code a universal response time.
- Implement working-hours/calendar handling, pause conditions and escalation rules.
- Implement email notifications and a provider-agnostic SMS adapter interface. Keep provider credentials in environment/secret settings.
- Implement dashboards for central GRM and each MDA.
- Implement case-register export to CSV/XLSX and printable PDF with role-based personal-data controls.
- Make the report demonstrate the mandatory name, contact, date received, issue description, MDA assignment and date addressed fields.
- Ensure at least five MDAs can be configured and activated. Do not assume that five MDA demo records prove operational readiness; mark demo records clearly.

Stage 6 — Security, accessibility and QA
- Review every public and admin route for authentication and authorisation.
- Add rate limiting and anti-abuse controls for grievance submission and tracking.
- Validate uploaded file types, size and storage location; keep GRM files private.
- Add audit logs for case views/exports and key administrative actions.
- Add unit/feature tests for all critical business rules.
- Test mobile layouts, keyboard navigation, semantic labels, contrast, focus, validation errors and screen-reader landmarks.
- Test search, filters, pagination, document versions and all status transitions.
- Test failed notification delivery and retries.
- Test database backup/restore procedure and document the operational steps.

ENGINEERING QUALITY RULES
- Use Form Request classes for validation, Policies/Gates for access control, migrations for schema, seeders for local demo data and service/action classes for workflow logic.
- Use database transactions for grievance creation, assignment and state transitions where multiple writes must succeed together.
- Do not place business logic in Blade templates.
- Use named routes and route model binding safely.
- Use pagination for large tables and server-side filtering.
- Escape output and validate uploaded files.
- Keep all configuration secrets out of source control.
- Add tests for both allowed and denied access.
- Do not create dead buttons or decorative controls that do nothing.
- Every primary action must perform a real operation and provide success/error feedback.
- Include useful empty states, validation messages, loading indicators and failure states.
- Keep code readable and documented; avoid unnecessary packages.

DELIVERABLES
1. Working Laravel application with public EoDB portal, central GRM and admin back office.
2. Database migrations, models, seeders and factories.
3. Role/permission and MDA access-control implementation.
4. Reusable Blade design system and responsive pages.
5. Searchable services and publication catalogue.
6. End-to-end GRM intake, central assignment, MDA handling, tracking and reporting.
7. Automated tests for core acceptance criteria.
8. README with setup, environment variables, queue/cron requirements, storage configuration, deployment and backup instructions.
9. Requirements traceability checklist showing implemented, tested, blocked and awaiting-policy-input items.
10. A clearly documented list of state data still needed before production (MDA list, verified content, signed SLAs, contacts, privacy text, sensitive-case routing and notification provider credentials).

WORKING METHOD
Work in small, reviewable stages. After each stage, summarise what was implemented, list the files and migrations changed, run the relevant tests and report failures honestly. Do not claim a feature is complete until its main user journey and authorisation tests pass. Prioritise a solid public content experience and a fully traceable Central GRM over decorative features.
```

---

**End of PRD**
