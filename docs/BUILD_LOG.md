# TutorSaathi — Build Log

> Living changelog of the phased build. Each step lists what was added, key files,
> DB changes, security notes, tests, and rollback. Update this after every step.

**Stack:** Laravel 12 · PHP 8.2 · MySQL (`tutorsaathi`) · Tailwind · Blade · Filament (admin) · Breeze (auth)

**Admin login:** `/admin/login` — `admin@tutorsaathi.test` / `ChangeMe@123` (override via `ADMIN_EMAIL`/`ADMIN_PASSWORD`).

---

## Progress overview

| Step | Feature | Status |
|------|---------|--------|
| 1 | Auth + roles + Filament admin panel + email verification | ✅ Done |
| 2 | Master data (subjects, classes, boards, cities) + admin CRUD | ✅ Done |
| 3 | Tutor & student profiles, pivots, factories, role choice on register | ✅ Done |
| 4 | Tutor profile editing + secure private document upload | ✅ Done |
| 5 | Admin tutor verification (approve/reject) + audit log + notify | ✅ Done |
| 7 | Public tutor listing + detail pages (SEO slugs, filters, sort) | ✅ Done |
| 9 | Tuition request flow (lead-release business rule) | ✅ Done |
| 12 | Reviews & ratings (moderated, denormalised) | ✅ Done |
| 13 | Homepage + role dashboards (student/tutor) | ✅ Done |
| 14 | SEO landing pages + sitemap.xml + robots.txt | ✅ Done |
| 15 | Notifications wiring + security hardening | ✅ Done |
| 8/11 | Map search (Leaflet + OSM + Haversine) | ✅ Done |
| — | Admin dashboard widgets · Queued notifications | ✅ Done |

**Test suite:** 95 passing. **Phase 1 complete. Phase 2 in progress.**

---

## Conventions established

- **Roles:** single `role` enum column on `users` (`student`/`tutor`/`admin`) + `App\Enums\UserRole`. No Spatie (deferred).
- **Enums:** `UserRole`, `TeachingMode`, `FeeType`, `TutorStatus`, `DocumentType` in `app/Enums`. Each has `label()` / `options()` helpers.
- **Role gate:** `role` middleware alias → `EnsureUserHasRole` (also blocks `is_active=false`). Used as `role:tutor`, `role:admin`.
- **Admin super-access:** `Gate::before` in `AppServiceProvider` returns true for admins.
- **Slugs:** `App\Models\Concerns\HasSlug` trait (auto-unique slug from `name`, `active()` scope, slug route key). TutorProfile has its own slug logic (from user name).
- **Audit:** `AdminActivityLog::record($action, $subject, $meta)` — admin id + polymorphic subject + JSON meta + IP.
- **Private files:** verification docs on `local` disk (`storage/app/private`), served only via policy/role-checked download routes. Photos on `public` disk.
- **Base controller** uses `AuthorizesRequests` (L12 ships it empty).
- **Factories** set realistic defaults incl. `role` + `is_active` on users (matches DB defaults so in-memory models pass middleware).

---

## Step 1 — Auth, roles, admin panel

- Breeze (Blade) installed → register/login/verify/profile.
- Migration: `role` (enum, indexed), `phone`, `is_active`, soft-deletes on `users`.
- `User` implements `FilamentUser` + `MustVerifyEmail`; `canAccessPanel()` = active admin only.
- `EnsureUserHasRole` middleware + `role` alias in `bootstrap/app.php`.
- `AdminUserSeeder` (idempotent) wired into `DatabaseSeeder`.
- Filament panel at `/admin`.
- **Rollback:** `migrate:rollback --step=1`; remove alias, `FilamentUser`/`MustVerifyEmail`.

## Step 2 — Master data

- Tables (unique slug + `is_active` indexed): `subjects`, `class_levels`, `boards`, `cities` (cities also `state`, `latitude`, `longitude`).
- Models use `HasSlug`. `MasterDataSeeder`: 16 subjects, 12 classes, 6 boards, 12 Indian cities w/ lat-long.
- Filament resources under **"Master Data"** nav group (optional auto-slug, active filter).
- Note: table is `class_levels` (model `ClassLevel`) to avoid PHP `class` keyword. Pivot naming `class_level_tutor_profile`.
- **Rollback:** `migrate:rollback --step=4` (drops the 4 tables).

## Step 3 — Profiles + registration role

- Tables: `student_profiles`, `tutor_profiles` (slug, photo, headline, bio, qualification, experience, teaching_mode, board, fee_min/max, fee_type, availability, city, area, lat/long, status, is_featured, rating_avg/count, soft-deletes; composite index `status,is_featured,city_id,teaching_mode`).
- Pivots: `subject_tutor_profile`, `class_level_tutor_profile` (composite PKs).
- Models + relationships (`User::studentProfile/tutorProfile`, `TutorProfile::subjects/classLevels/board/city`) + factories (`.approved()`, `.featured()`).
- Registration form: **role choice (student/tutor)** — admin can never self-register; matching empty profile created in a transaction.
- **Rollback:** `migrate:rollback --step=4`.

## Step 4 — Tutor profile editing + documents

- Table `tutor_documents` (type enum, original_name, private path, mime, size, status).
- `TutorProfilePolicy` (`update`, `manageDocuments` — owner only) + `Gate::before` admin bypass.
- `UpdateTutorProfileRequest` (enum rules, `fee_max >= fee_min`, lat/long ranges, image ≤2MB, exists checks).
- `DashboardController` (role redirect) + `Tutor\{Dashboard,Profile,Document}Controller`.
- Docs upload → **private `local` disk**; download via policy-checked route. Photo → public disk.
- Routes under `['auth','verified','role:tutor']`, Tailwind views (dashboard, profile edit, docs).
- Fixed `UserFactory` to set `role` + `is_active`.
- **Rollback:** `migrate:rollback --step=1` (drops `tutor_documents`); remove tutor routes/controllers/policy/request/views.

## Step 5 — Admin tutor verification

- Table `admin_activity_logs` + `AdminActivityLog::record()` helper.
- `TutorVerified` notification (approve/reject emails, reject reason).
- Filament `TutorProfileResource` (Verification group, live pending badge, status filter default Pending, infolist, documents relation manager with download).
- Approve/Reject actions → update status + audit + notify tutor.
- Admin private-doc download: `/manage/tutor-documents/{document}/download` (`role:admin`).
- **Rollback:** `migrate:rollback --step=1` (drops `admin_activity_logs`); remove resource/model/notification/controller/route.

## Step 7 — Public tutor listing + detail

- `TutorSearchService` (approved-only; filters subject/class/city/mode/fee/rating; sorts relevance/rating/fee/latest; paginate 12).
- `Public\TutorListingController` (validates filters vs DB) + `Public\TutorProfileController` (slug, approved-only → 404 otherwise).
- Routes: `/tutors`, `/tutors/{slug}` (plural to avoid collision with `/tutor/*` authed area).
- Views: `x-public-layout` (SEO meta + OG + canonical), `x-tutor-card`, listing (filter sidebar + sort + pagination), detail (Schema.org Person + AggregateRating JSON-LD).
- Placeholder: detail CTA "Send tuition request" disabled for logged-in users → wired in Step 9.
- **Rollback:** remove 2 routes, 2 controllers, service, 4 view files. No DB change.

## Step 9 — Tuition request flow (the core business rule)

- `RequestStatus` enum (pending/accepted/rejected/completed/cancelled).
- Table `tuition_requests`: parties (student_id, tutor_profile_id), hint fields (subject, class, city, mode, area, preferred_time), **protected contact** (student_name, parent_name, phone, email, message), lifecycle (status), **lead release** (contact_released, released_at, released_by). Indexes on `(tutor_profile_id,status)`, `(contact_released,status)`, `student_id`.
- **`TuitionRequest` model = the moat:**
  - `$hidden` on all contact fields (no accidental serialization leak — tested).
  - `firstName()` = only the first name is ever a tutor-facing hint.
  - `contactVisibleTo(User)` = admin OR student-owner always; owning tutor **only after release**.
- `TuitionRequestPolicy` — `view` (student-owner or target tutor), `manage` (owning tutor only). Blocks IDOR.
- `StoreTuitionRequest` FormRequest (phone regex, exists checks, enum mode).
- **Student flow:** `Student\TuitionRequestController` (create form prefilled from profile, store to approved tutor only, my-requests list). Routes under `role:student`, store is `throttle:6,1`.
- **Tutor flow:** `Tutor\RequestInboxController` — inbox shows **hints only**; detail shows full contact **only when `contactVisibleTo` is true**; accept/reject/complete via `manage` policy.
- **Admin flow:** Filament `TuitionRequestResource` (Leads group, badge = unreleased count). Admin **always sees full contact** (infolist). **Release action** (table + view page) → sets `contact_released`/`released_at`/`released_by`, logs `lead.released`, notifies tutor (`ContactReleased`).
- Tutor detail CTA wired: student → enquiry form; guest → login; tutor/admin → note. Nav links added (My Requests / Requests).
- **Gotcha fixed:** Filament `formatStateUsing`/`color` closures must name the param `$state` (injected by name) — `$s`/`$m` caused "enum not instantiable".
- **Rollback:** `migrate:rollback --step=1` (drops `tuition_requests`); remove enum, model, policy, request, notification, 2 controllers, Filament resource, student/tutor request routes + views, revert CTA + nav.

## Step 12 — Reviews & ratings

- `ReviewStatus` enum (pending/approved/rejected).
- Table `reviews`: `tuition_request_id` **unique** (one review per request), student_id, tutor_profile_id, rating (1–5), comment, status. Index `(tutor_profile_id,status)`.
- `Review` model (`approved()` scope) + factory (derives parties from a completed request). Relations: `TutorProfile::reviews`, `TuitionRequest::review` (hasOne).
- **`RatingService::recompute($tutor)`** — sets `rating_avg`/`rating_count` from **approved reviews only**. Pending reviews never affect the public rating.
- **Student flow:** `ReviewController` (create/store) gated by `ensureReviewable()` — must be the student's **own**, **completed**, **not-yet-reviewed** request (403 otherwise). Validation in `StoreReviewRequest` (rating 1–5). "Leave review" link on completed rows in My Requests; "Reviewed" once done.
- **Public:** tutor detail page shows up to 10 latest **approved** reviews + star rating.
- **Admin:** Filament `ReviewResource` (Leads group, badge = pending count, default filter Pending). Approve/Reject actions → set status, audit (`review.approved`/`review.rejected`), **recompute tutor rating**.
- Note: no ReviewPolicy model class — eligibility is request-based, enforced in controller.
- **Rollback:** `migrate:rollback --step=1` (drops `reviews`); remove enum, model, service, request, controller, resource, routes, review view, and the reviews block on tutor detail.

## Step 13 — Homepage + role dashboards

- **`HomeController`** (`/` → name `home`) feeds featured/latest approved tutors (6), popular subjects (12), cities (12), approved tutor count.
- **`home.blade.php`** (uses `x-public-layout`): hero + search (subject/city/mode → `/tutors`), popular subjects, how-it-works (3 steps), featured tutors (`x-tutor-card`), home-vs-online, why-choose, dual CTA (find tutor / become tutor), city links (SEO), FAQ (`<details>`).
- **Student dashboard:** `Student\DashboardController` + `/my/dashboard` (name `student.dashboard`) — request stat cards (total/pending/accepted/completed), quick links, recent 5 requests. Role dispatcher now sends students here (was generic view).
- **Tutor dashboard:** added `tuition_requests` + `pending_requests_count`; new "New requests" stat + "View student requests" link.
- Deleted default `welcome.blade.php` and generic `dashboard.blade.php` (unused). `route('dashboard')` still works (the role dispatcher).
- **Gotcha:** default `ExampleTest` hit `/` without a migrated DB → 500 once `/` became DB-backed. Added `RefreshDatabase` to it.
- **Rollback:** restore `welcome`/`dashboard` views + revert `/` route and dispatcher; remove HomeController, Student\DashboardController, home + student.dashboard views/routes. No DB change.

---

## Step 14 — SEO landing pages + sitemap + robots

- **`SeoLandingController`**: `subject`, `city`, `subjectCity` — each reuses `TutorSearchService` (approved-only) and renders `public/landing.blade.php` with a unique H1, meta title/description, intro copy, tutor grid, related internal links, and `ItemList` JSON-LD.
- **Routes** (prefixed → collision-safe): `/subject/{subject}` (`seo.subject`), `/city/{city}` (`seo.city`), `/subject/{subject}/city/{city}` (`seo.subject_city`).
- **`SitemapController`**: `/sitemap.xml` (`sitemap`) — home, listing, all subject + city landings, every approved tutor (chunked); `sitemap.blade.php` renders XML. `/robots.txt` (`robots`) — dynamic, absolute sitemap URL, disallows `/admin /my /tutor /manage`.
- Deleted Laravel's static `public/robots.txt` (it would shadow the dynamic route).
- Homepage subject/city chips now link to SEO landings (internal linking).
- **Programmatic SEO:** subjects × cities gives many keyword-targeted pages for free.
- **Rollback:** remove 2 controllers, landing + sitemap views, seo/sitemap/robots routes; restore `public/robots.txt`; revert homepage chip links. No DB change.

---

## Step 15 — Notifications wiring + security hardening

- **`NewTuitionRequest`** notification → sent to **all active admins** on new enquiry (business rule: admins get full lead first). Wired in `Student\TuitionRequestController::store` via `Notification::send`.
- **`RequestStatusUpdated`** → sent to the **student** when the tutor accepts/rejects/completes (Completed → "leave a review" CTA). Wired in `Tutor\RequestInboxController::updateStatus`.
- Existing notifications recap: `TutorVerified` (approve/reject), `ContactReleased` (lead release).
- **Rate limits:** enquiry `throttle:6,1`, review `throttle:10,1`, Breeze login throttled by default.
- **`SecurityHeaders`** middleware (appended to web group): `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Permitted-Cross-Domain-Policies: none`.
- **`.env.example`** documents production hardening: `APP_DEBUG=false`, `APP_URL=https://…`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, real mailer.
- **Rollback:** remove 2 notifications + their `notify`/`Notification::send` calls, `SecurityHeaders` middleware + its `web(append:)` registration, review throttle. No DB change.

---

## Phase 1 MVP — DONE ✅

Full journey works end to end: student discovers tutors (search / SEO landings) → sends enquiry → **admin gets full lead, tutor gets hints** → admin **releases** → tutor sees contact → tutor completes → student **reviews** → admin **moderates** → rating updates. Tutors self-register → build profile → upload docs → admin **verifies**. Homepage + role dashboards + SEO + sitemap + security headers in place. **73 tests green.**

### Pre-launch checklist (do on the server)
- Set the production `.env` block (see `.env.example`).
- Run `php artisan migrate --force && php artisan db:seed --class=MasterDataSeeder`, change the seeded admin password.
- `php artisan storage:link`, `npm run build`, `php artisan config:cache route:cache view:cache`.
- Configure a real mailer; set up `mysqldump` cron backups.

## Map search (Step 8/11) — DONE

- **`TutorSearchService`** radius filter via **MySQL Haversine** (no PostGIS). `lat`/`lng`/`radius` (default 15 km); nearest-first ordering overrides normal sort when a location is given.
- **CRITICAL gotcha:** `selectRaw`/`whereRaw` with `?` placeholders + `paginate()` + `withCount()` + `with()` misaligns the shared binding groups (count vs items queries) → filter silently no-ops. **Fix:** embed the `(float)`-cast coords via `sprintf('%.7F', …)` directly in the SQL (injection-safe, locale-independent) — no bindings.
- **Listing page:** Leaflet + OpenStreetMap (free CDN, no npm) — map with tutor markers/popups (`fitBounds`), radius select, "📍 Use my location" (browser geolocation → submit).
- **Profile edit:** Leaflet **pin picker** — click map or "use my location" to set read-only lat/lng inputs (replaces the old plain number fields).
- **Tests (SQLite):** registered `acos/cos/sin/radians` via `sqliteCreateFunction` so the real Haversine runs in-memory. Covers near-included / far-excluded / no-coords-excluded / invalid-coords-rejected / lat-without-lng-rejected.
- **Rollback:** revert `applyNearby` + lat/lng/radius validation, remove Leaflet blocks from listing/edit views, drop map test. No DB change.

## Admin dashboard widgets — DONE

- **`AdminStatsOverview`** (StatsOverviewWidget): tutors awaiting verification, leads to release, reviews to moderate, students/tutors counts — each colored (warning when action needed). `$isLazy = false` so counts render inline (also makes them testable).
- **`LatestTuitionRequests`** (TableWidget, full-width): last 8 requests with status + released flag.
- Auto-discovered via the panel's `discoverWidgets`. Tested: dashboard renders stat labels for admin; non-admin gets 403.

## Queued notifications — DONE

- All 4 notifications (`NewTuitionRequest`, `RequestStatusUpdated`, `ContactReleased`, `TutorVerified`) now `implements ShouldQueue` → email sending happens in the background, not during the web request.
- `QUEUE_CONNECTION=database` (jobs table already exists). `.env.example` documents: **run `php artisan queue:work`** (or Supervisor in prod); for quick local testing without a worker use `QUEUE_CONNECTION=sync`.
- Tests: all notifications implement `ShouldQueue`; sending pushes `SendQueuedNotifications` to the queue. Existing `Notification::fake()` assertions still pass.

## Sitemap cache — DONE

- `SitemapController::index` now wraps the rendered XML in `Cache::remember('sitemap.xml', 3600, …)` — no more re-querying every tutor per crawl.
- Cache is busted on tutor approve/reject (`Cache::forget('sitemap.xml')` in `TutorProfileResource::transition`) so newly-approved tutors appear immediately; otherwise self-expires hourly.
- Tested: new tutor added after priming is absent until cache cleared, then present.

---

## 🎯 Phase 1 = 100% COMPLETE (all 15 steps + all 4 optional leftovers).

---

# Phase 2 — Monetize & smooth

## P2.1 — Saved tutors (student wishlist) — DONE

- Pivot `saved_tutors` (user_id + tutor_profile_id composite PK) + `User::savedTutors()` belongsToMany.
- `Student\SavedTutorController`: `toggle` (attach/detach approved tutor by slug, back with status) + `index` (paginated saved list). Routes under `role:student`: `GET /my/saved`, `POST /my/saved/{slug}`.
- UI: ♡/♥ Save button on tutor detail (students only; `isSaved` computed in `Public\TutorProfileController`); saved-list page reuses `x-tutor-card` with a remove button; "Saved" nav link.
- Tests: save/unsave toggle, index lists only saved, cannot save unapproved (404), non-student 403, guest → login redirect.
- **Rollback:** `migrate:rollback --step=1` (drops `saved_tutors`); remove controller, routes, `savedTutors()`, save UI + nav link.

## P2.2 — Complaints — DONE

- `ComplaintStatus` enum (open/in_review/resolved/dismissed). Table `complaints`: user_id (complainant), nullable tutor_profile_id (subject), subject, message, status, admin_note, resolved_at. Model + factory + `User::complaints()`.
- **User side (any authenticated user):** `ComplaintController` (index = own complaints, create form with optional `?tutor=slug` prefill, store). `StoreComplaintRequest` validation. Routes under `auth`, store `throttle:6,1`. Views + "Complaints" nav link. Users see only their own + the admin response.
- **Admin side:** Filament `ComplaintResource` (Support group, open-count badge, default Open filter). "Update" action sets status + `admin_note` (shown back to user) + stamps `resolved_at` on resolve/dismiss + audit `complaint.updated`. View infolist.
- Tests: file complaint, validation, own-only listing, guest→login, admin moderate (status+note+resolved_at+audit).
- **Rollback:** `migrate:rollback --step=1` (drops `complaints`); remove enum, model, controller, request, resource, routes, views, nav link, `User::complaints()`.

## P2.3 — Featured listing — DONE

- Infra already existed (`is_featured` column, card badge, relevance sort). Added:
  - Admin **quick Feature/Unfeature toggle** action on the tutor list (approved-only, dynamic label/colour) → flips `is_featured` + audit (`tutor.featured` / `tutor.unfeatured`). (Edit-form toggle also still works.)
  - Homepage "Featured tutors" now shows **genuinely featured** tutors first, **falling back to top-rated** when none are featured (so the section is never empty).
- Tests: admin toggle flips + audits (note: filter table to Approved first, since default filter is Pending); homepage prefers featured; homepage fallback to top-rated.
- **Rollback:** remove `toggleFeatured` action/method; revert HomeController featured query. No DB change.

## Pending / optional (post-MVP)
- Register-route throttle (login already throttled).
