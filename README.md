**** Idea ****
StageHub, Internship Management Platform
Problem: Internship paperwork (agreements, applications, evaluations) is scattered across emails and paper forms, and universities struggle to track which students are placed.

**** Main actors ****  
Tek-UP Student, Company representative that have agreament with tek-up, Academic supervisor, Administrator.

Main functionalities: 
- Companies publish internship offers with required skills.
- Students build profiles, upload CVs and photos, and apply with a motivation letter. 
- Supervisors generate and track internship agreements. 
- Evaluations are submitted by companies and supervisors. 
- Notifications track status changes. 
- Admins view placement statistics.
==> Estimated tables  10 

File integration: Student CVs and motivation letters (PDF), company logos (images), signed internship agreements (PDF), evaluation reports (PDF, downloadable).


**** Why we choose it ****

Built around a real problem that students at TEK-UP and similar institutions face directly, which makes the domain easy to explain and demonstrate .

Estimated of 10 entities with varied relationship types  and an inheritance-friendly User model ( each one of us will have at least 3 table to manage -- nzidou nchoufou ken thama wela na9sou ) . ==> Rich use case, class, sequence, activity, and deployment diagrams
Security (roles, voters for application ownership), Forms, file uploads , PDF generation , notifications, search, and admin statistics.


**** Team Division ****

Entities: User, StudentProfile, Company, InternshipOffer, Skill, Application, InternshipAgreement, Evaluation, Notification, ActivityLog .

**** Member 1 - Offers and Companies ****
Entities : 
[ Company |  InternshipOffer | Skill ] 
Attributes :
[ Company ] = [ id | name | sector | city | website | logoPath | verified (bool) ]
[ InternshipOffer ] =  [ id | title | description | startDate | endDate | durationWeeks | city | status (draft, published, closed) ]
[ Skill ]: [ id | name ]

CRUD: 
Full CRUD for companies and offers. 
Skills are managed by admins.
Frontend pages: 
Company dashboard, offer creation and edit forms, public offer catalog with search and filters (skill, city, duration), offer detail page with logo.
Backend responsibilities:
 Logo upload with validation, offer search and filtering with Doctrine QueryBuilder, pagination, company verification workflow.

**** Member 2- Students and Applications ****

Entities:
 [ StudentProfile | Application | Notification ]
Attributes: 
[ StudentProfile ] = [ id | studentNumber | program | promotion | cvPath | photoPath ]
[ Application ] = [ id | status (submitted, shortlisted, accepted, rejected, withdrawn) | motivationLetter | letterPath | submittedAt ]
[ Notification ] =  [ id | message |  isRead |createdAt ]

CRUD: 
Students manage their profile and applications. 
Notifications are created and read.
Frontend pages: 
Student profile with CV upload, application form, "My applications" page with status tracking, notification center.
Backend responsibilities: 
PDF upload validation, application status transitions, notification dispatch on status change, downloadable CV and letter.

**** Member 3 -  Authentication, Agreements, and Administration ****

Entities: 
[ User |  InternshipAgreement | Evaluation |  ActivityLog ]
Attributes: 
[ User ] = [ id | email |  password (hashed) | roles | firstName | lastName ]
[ InternshipAgreement ] =  [ id | status (draft, pending, signed) | filePath | signedAt ]
[ Evaluation ] = [ id | type (company or academic) | score | comments | reportPath | submittedAt ]
[ ActivityLog ] = [ id | action | entityType | entityId | createdAt ]

CRUD: 
Admins manage users and roles. 
Supervisors manage agreements. 
Evaluations are created and edited by their authors.
Frontend pages:
Login and registration, role-based dashboards, agreement generation and signing page, evaluation forms, admin statistics dashboard, activity log viewer.
Backend responsibilities: 
Security configuration (firewall, roles, voters), PDF agreement generation and download, admin statistics queries, audit logging via event subscribers.

**** work flow ****
1-Getting access
The student registers with a TEK-UP institutional email. Registration is the only entry point, and the account starts in a pending or active state depending on the platform's rules. Once logged in, the student is taken to a dashboard that shows offers, applications, and notifications.
2-Completing the profile
Before applying, the student fills in their program, promotion, and student number, then uploads a CV as a PDF and optionally a profile photo. Without a complete profile, the application step can be blocked, which makes sure companies always receive usable information.
3-Browsing offers. 
The student opens the catalog of published offers from verified partner companies. They can search by keyword and filter by skill, city, or duration. Each offer shows the company, the required skills, and the dates.
4.Applying. 
The student chooses an offer and submits an application with a motivation letter, uploaded as a PDF. The system checks the file type and size, then saves the application with the status submitted. A second application to the same offer is rejected. The company receives a notification.
5.Waiting and tracking.
The student follows the application on the "My applications" page. While it's still open, they can withdraw. Each time the company changes the status, the student gets a notification:
Shortlisted: the company wants to know more.
Rejected: the application ends, and the student can apply to other offers.
Accepted: the internship moves to the agreement stage.
6.Internship agreement.
 After acceptance, the academic supervisor generates the internship agreement PDF from the application data. The student is notified, downloads the document, and signs it by uploading the signed version. The supervisor and company are notified when it's complete, and the status becomes signed.
7.The internship
The student completes the internship. The platform doesn't manage daily work, but the signed agreement gives the internship a fixed period and a recorded status.
8.Evaluation.
 At the end, the company submits its evaluation with a score and comments, and the supervisor submits an academic evaluation. Once these are submitted, the student can view and download them from their profile. The student can't edit them.
9.Closing
The application ends in a completed state, and the activity log keeps a record of every step for the administrator's statistics and audits.
Throughout the process, the student never has to check for updates manually. Each step sends a notification to the next person who needs to act, which replaces the email chains and paper forms the platform is meant to remove.



