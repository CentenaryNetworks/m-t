<?php
/* Everything that makes this installation M&T rather than one of the other
 * academies.
 *
 * THIS IS THE ONLY PER-SITE PHP FILE. Every other .php file in this repository
 * is shared verbatim with SPS, Fungi and the rest, and is written here by
 * tools/sync-backend.php in the SPS repository, which overwrites without
 * asking. It refuses to touch this one.
 *
 * So: if you want to edit a page because "M&T says X and SPS says Y", the answer
 * is a new key in here and brand('key') in the shared page — added to SPS and
 * synced back out. Edit the page here instead and the next sync reverts you.
 *
 * Nothing secret belongs here — this file is deployed into the web root with
 * everything else. Credentials live in ~/private/mtacademy-config.php.
 *
 * STOOD UP 12 Sep 2026, cloned from Equinix because Equinix is the academy
 * whose chrome has the same shape M&T's mark needs: a small square logo with
 * a wordmark beside it. Every value below marked PLACEHOLDER was not supplied
 * and must be before this site is announced.
 */

return [

  /* The academy, and the company whose academy it is. The company's own name
     is "M&T Development"; the academy follows the house pattern of
     "<company> Academy" using the short form, the way "SPS Academy" does. */
  'academy'       => 'M&T Academy',
  'company'       => 'M&T Development',

  /* Used mid-sentence — "for M&T employees", "Fully funded by M&T". */
  'company_short' => 'M&T',

  /* The mark M&T supplied (M-T/_brand-source/MT-AI-f.webp), unaltered. It is a
     90px raster, which is enough for the 34px it is shown at in the nav; ask
     for a vector copy before it is ever printed or shown large. Not redrawn
     as SVG on purpose — an approximation of somebody's trademark is worse
     than a small copy of the real one. */
  'logo'          => 'mt-logo.webp',
  'logo_alt'      => 'M&T Development',

  /* Set beside the logo on the PHP pages, matching the static pages' lockup. The
     tile's own "DEVELOPMENT" lettering is unreadable at 34px, so without this the
     sign-in, contact and admin pages showed an unlabelled square. Plain "M&T":
     chrome_wordmark() escapes it, so do not write &amp; here. */
  'wordmark'      => 'M&T',

  /* Centenary runs the academy for every company, so registrations and reset
     notifications go to Centenary, not to the client. */
  'academy_email'   => 'kgomotso@centenarynetworks.com',

  /* Optional; omitted rather than rendered blank. */
  'enquiries_email' => '',

  /* Kgomotso's cellphone, on her instruction of 29 Oct 2026: she takes the
     academy's calls herself. The same number is on every academy. */
  'phone'         => '+27 81 015 5135',
  'phone_href'    => '+27810155135',
  'office_hours'  => 'Monday–Friday, 08:00–17:00 SAST',

  /* PLACEHOLDER examples in the registration form. M&T's real employee
     number format is not known; this only shows the field's shape. */
  'empno_example' => 'e.g. MT1234',
  'dept_example'  => 'e.g. Construction, Property Management, Leasing',

  /* Centenary Networks' accreditation, not the client's. Identical on every
     site because it is one accreditation held by one provider. */
  'accred_no'     => '07-QCTO/SDP180526182035',
  'accred_valid'  => '15 May 2026 – 14 May 2031',

  /* Bumped on any release that changes styles.css or a .js file.
     See asset() in lib/chrome.php for why this is not optional. */
  'asset_version' => '20261208b',

  /* Self sign-up (11 Nov 2026, as on SPS since 10 Nov): a person creates their
     own account on signup.php and puts themselves on a course, with no HR step.
     Accounts appear in Admin > Users and can be disabled there. Also switches
     on the study-only learner nav and drops the Profile link. */
  'self_signup' => '1',
  /* Graduates page taken off, 11 Nov 2026 (nav, footer and the page). */
  'hide_graduates' => '1',

  /* The signed-in app frame (16 Nov 2026, Sibusiso): a left sidebar and top
     bar for learners (Home, Skills, My files, Account) and for staff (the
     admin links, grouped), in place of the top nav on the signed-in pages.
     The public site is unchanged. See chrome_app_shell() in lib/chrome.php. */
  'app_shell' => '1',

  /* The study tutor (16 Nov 2026, Kgomotso): answers from the course material,
     static until a model is connected. Sidebar item, a Home card, and an
     "Ask your tutor" panel on module pages. See lib/tutor.php. */
  'tutor' => '1',
  /* The paid AI Tutor tab (8 Dec 2026, Sibusiso): Claude writes the answers, for
     learners an admin switches on (Administration > AI Tutor). '1' = per learner,
     'all' = every learner (the company pays). See lib/tutor_claude.php. */
  'ai_tutor' => '1',
  /* 9 Dec 2026, as on SPS: the Careers page (careers.html) in the top menu, the job seekers' CV form
     (careers-apply.php) and Administration > Careers. Needs /setup (table job_applications). */
  'careers' => '1',
  'nav_extra' => ['careers' => 'Careers'],
  /* The guided tour of the signed-in area (18 Nov 2026, synced from SPS): Skip tour / Back / Next,
     once on first arrival, replayed from "Take the tour". See tour.js. */
  'tour' => '1',
];
