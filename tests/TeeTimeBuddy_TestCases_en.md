# TeeTimeBuddy – Test Case Catalog

**Version:** 1.0
**Date:** July 2026
**Purpose:** Functional and security-related test cases for the live version of TeeTimeBuddy (Golfclub Hösel e.V.)

---

## Legend

| Abbreviation | Meaning |
| --- | --- |
| **High Priority** | Core functionality; must work before every release |
| **Medium Priority** | Important functionality, but not a blocker for release |
| **Low Priority** | Convenience/peripheral functionality |
| 🤖 | Fully automatable via UI (filling out forms, clicking, checking text) |
| ⚙️ | Can be automated, but requires prepared test data (e.g., specific flight status) |
| 👥 | Requires two parallel sessions/users |
| 🔍 | Requires verification at the database or HTTP level; not visually detectable via the UI |

---

## 1. Registration

#### TC-REG-01 – Successful registration with required fields
- **Priority:** High | **Automation:** 🤖
- **Prerequisites:** Email address is not yet registered
- **Steps:**
  1. Open the registration page
  2. Fill in first name, last name, email, password (≥ 8 characters), and confirm password
  3. Submit
- **Expected Result:** A new member is created, automatically logged in, and redirected to the home page. The member is assigned to the Hösel Golf Club (club_id = 1).

#### TC-REG-02 – Registration including optional fields
- **Priority:** Medium | 🤖
- **Steps:** Additionally, fill in the join date, handicap, and pace of play
- **Expected result:** All values are saved correctly and displayed in the profile

#### TC-REG-03 – Required Field Missing
- **Priority:** High | 🤖
- **Steps:** Submit the form without a first name
- **Expected Result:** Error message; account not created

#### TC-REG-04 – Email Address Already Taken
- **Priority:** High | 🤖
- **Prerequisites:** A member with the same email address already exists
- **Expected Result:** Clear error message; no duplicate registration; no silent overwrite

#### TC-REG-05 – Password too short
- **Priority:** High | 🤖
- **Steps:** Enter a 7-character password
- **Expected result:** Form is rejected with a corresponding message

#### TC-REG-06 – Password and confirmation do not match
- **Priority:** High | 🤖
- **Expected result:** Error message; no account is created

#### TC-REG-07 – Start date is in the future
- **Priority:** Medium | 🤖
- **Steps:** Enter a date for tomorrow or later
- **Expected result:** Validation error, as the start date must not be in the future

#### TC-REG-08 – Handicap outside the valid range
- **Priority:** Medium | 🤖
- **Steps:** Enter handicap = 55 (valid range: -10 to 54)
- **Expected result:** Value is rejected or limited to the valid range

#### TC-REG-09 – Invalid email format
- **Priority:** Medium | 🤖
- **Steps:** Enter, for example, “thomas@”
- **Expected result:** Client- or server-side validation takes effect

#### TC-REG-10 – Registration Link on the Login Page
- **Priority:** Low | 🤖
- **Expected Result:** The link is visible and correctly leads to the registration page

---

## 2. Login / Logout / Session

#### TC-LOGIN-01 – Successful Login
- **Priority:** High | 🤖
- **Expected Result:** Redirected to the secure area; name/photo appear in the header

#### TC-LOGIN-02 – Login with Incorrect Password
- **Priority:** High | 🤖
- **Expected Result:** Error message, no access, no indication of whether the email or password was incorrect (protection against enumeration)

#### TC-LOGIN-03 – Login with a non-existent email address
- **Priority:** High | 🤖
- **Expected result:** Same generic error message as for TC-LOGIN-02

#### TC-LOGIN-04 – Accessing a protected page without logging in
- **Priority:** High | 🤖
- **Steps:** Directly access the URL of a protected page (e.g., game list) without an active session
- **Expected result:** Redirected to the login page

#### TC-LOGIN-05 – Logout Ends Session
- **Priority:** High | 🤖
- **Steps:** Log in, click “Logout,” then click the “Back” button in the browser or access a protected URL again
- **Expected Result:** Access is no longer possible; redirected to the login page

#### TC-LOGIN-06 – Session Persists Across Multiple Pages
- **Priority:** Medium | 🤖
- **Expected Result:** User remains logged in while navigating between the playlist, profile, and "Create Announcement" pages

#### TC-LOGIN-07 – Session ID changes after login (session fixation protection)
- **Priority:** Medium | 🔍
- **Steps:** Compare the session cookie value before and after login
- **Expected result:** The session ID changes after a successful login (`session_regenerate_id()`)
- **Note:** Requires access to cookie values; cannot be verified visually

---

## 3. Create an announcement

#### TC-ANK-01 – Create an announcement with all required fields
- **Priority:** High | 🤖
- **Steps:** Select date, start time, course, number of holes, then submit
- **Expected result:** The announcement appears in the game list; the creator is automatically the first “participant” in the flight

#### TC-ANK-02 – Cannot be created without logging in
- **Priority:** High | 🤖
- **Expected result:** Redirected to login page

#### TC-ANK-03 – All three course options selectable
- **Priority:** Medium | 🤖
- **Steps:** Create one announcement each for North, South, and Short Course
- **Expected Result:** All three options work and are displayed correctly

#### TC-ANK-04 – 9-hole and 18-hole selection
- **Priority:** Medium | 🤖
- **Expected result:** Both options are selectable and are saved/displayed correctly

#### TC-ANK-05 – Maximum Flight Size Is Enforced
- **Priority:** High | 🤖 ⚙️
- **Background:** A flight consists of a maximum of 4 people (1 creator + 3 players)
- **Steps:** Try setting `max_mitspieler` > 3 (if possible via the UI, e.g., using a numeric field instead of a dropdown)
- **Expected Result:** Value is limited to a maximum of 3 or rejected

#### TC-ANK-06 – Announcement without Free-Text Comment
- **Priority:** Low | 🤖
- **Expected Result:** Comment is optional; announcement is still created correctly

#### TC-ANK-07 – Date in the Past
- **Priority:** Medium | 🤖
- **Expected Result:** Should be rejected or at least flagged with a warning (check depending on implementation; if necessary, mark as an open question for Thomas)

---

## 4. Playlist & Filters

#### TC-LIST-01 – Chronological Display of All Pending Announcements
- **Priority:** High | 🤖
- **Expected Result:** List is sorted by date

#### TC-LIST-02 – Filter by Date
- **Priority:** Medium | 🤖 ⚙️

#### TC-LIST-03 – Filter by Course (North/South/Short Course)
- **Priority:** Medium | 🤖 ⚙️

#### TC-LIST-04 – Filter by Number of Holes (9/18)
- **Priority:** Medium | 🤖 ⚙️

#### TC-LIST-05 – Combining Multiple Filters Simultaneously
- **Priority:** Low | 🤖 ⚙️

#### TC-LIST-06 – Correct Map Content (Name, Handicap, Available Tees)
- **Priority:** High | 🤖
- **Expected Result:** Displayed values match the actual data records

#### TC-LIST-07 – Expandable cards show detailed view
- **Priority:** Medium | 🤖

#### TC-LIST-08 – Full announcement is marked as “full” and registration is no longer possible
- **Priority:** High | 🤖 ⚙️
- **Prerequisites:** Flight is already full (4/4)
- **Expected Result:** “I’m in” button is disabled or not visible

#### TC-LIST-09 – Empty list displayed correctly
- **Priority:** Low | 🤖 ⚙️
- **Expected result:** Meaningful error message instead of a blank/incorrect page

---

## 5. Register to Participate

#### TC-TEIL-01 – Successful “I’m in” registration
- **Priority:** High | 🤖
- **Expected result:** The number of available spots is immediately reduced by 1

#### TC-PART-02 – Duplicate registration is prevented
- **Priority:** High | 🤖
- **Steps:** Click “I’m in” again for a round you’ve already registered for (or the button should no longer be displayed at all)
- **Expected Result:** The same member cannot register a second time for the same event

#### TC-PART-03 – Registration not possible when the flight is full
- **Priority:** High | 🤖 ⚙️

#### TC-PART-04 – Creator does not appear twice in the participant list
- **Priority:** Medium | 🤖

#### TC-PART-05 – Registration not possible without logging in
- **Priority:** High | 🤖

---

## 6. Cancel Participation

#### TC-STORNO-01 – Successfully cancel your own registration
- **Priority:** High | 🤖

#### TC-CANCEL-02 – Spot becomes available again after cancellation
- **Priority:** High | 🤖
- **Expected Result:** The number of available spots increases; the flight becomes available for registration again if it was previously full

#### TC-STORNO-03 – Cannot Cancel Another User’s Registration
- **Priority:** High | 👥 🔍
- **Steps:** As User A, attempt to cancel User B’s registration via direct URL/parameter manipulation
- **Expected Result:** Access is denied (server-side authorization check)

---

## 7. Withdraw an announcement (including creator transfer)

This is the most complex business logic in the application and warrants special test coverage.

#### TC-ZURUECK-01 – Withdrawal with no registered participants
- **Priority:** High | 🤖
- **Preconditions:** The announcement has no participants other than the creator
- **Expected result:** The announcement is completely deleted

#### TC-ZURUECK-02 – Withdrawal with exactly one logged-in participant
- **Priority:** High | ⚙️
- **Preconditions:** One participant is logged in
- **Expected Result:** This participant becomes the new creator; their `participation` entry is removed; the announcement remains

#### TC-ZURUECK-03 – The new creator is the participant who registered the longest ago
- **Priority:** High | ⚙️
- **Prerequisites:** At least two participants with different registration times (`registered_on`)
- **Expected result:** The player who registered first (oldest `registered_on`) becomes the new creator—not the player who registered most recently

#### TC-ZURUECK-04 – `max_mitspieler` is correctly recalculated after transfer
- **Priority:** High | ⚙️ 🔍
- **Example:** Originally `max_mitspieler = 3`, Lena and Jonas are logged in. Thomas (creator) withdraws; Lena becomes the creator. Jonas remains the only player → `max_players` must be adjusted to 1 (previous number of players minus 1 for the new creator)
- **Expected result:** The calculation of available spots matches the new flight size exactly

#### TC-ZURUECK-05 – Note/comment is retained after transfer
- **Priority:** Medium | ⚙️

#### TC-ZURUECK-06 – Status is reset correctly (open/full)
- **Priority:** Medium | ⚙️

#### TC-ZURUECK-07 – Cannot withdraw another user’s announcement
- **Priority:** High | 👥 🔍
- **Steps:** User A attempts to withdraw User B’s announcement via URL manipulation
- **Expected result:** Access denied

---

## 8. Member Profile

#### TC-PROFILE-01 – Change game speed
- **Priority:** Medium | 🤖

#### TC-PROFIL-02 – Change Profile Note
- **Priority:** Low | 🤖

#### TC-PROFIL-03 – Upload profile picture (JPG)
- **Priority:** Medium | 🤖

#### TC-PROFIL-04 – Upload Profile Picture (PNG)
- **Priority:** Medium | 🤖

#### TC-PROFIL-05 – Uploading a Prohibited File Type Is Rejected
- **Priority:** High | 🤖
- **Steps:** Upload a file with the extension `.php` or `.exe`, renamed with the `.jpg` extension if necessary
- **Expected Result:** Only genuine image files are accepted (check the actual file type, not just the extension)
- **Note:** Security-related issue – verify whether only the file extension or also the MIME type/content is validated

#### TC-PROFIL-06 – Uploading a file larger than 2 MB is rejected
- **Priority:** Medium | 🤖

#### TC-PROFIL-07 – Profile picture appears in the header on all pages
- **Priority:** Low | 🤖

---

## 9. Security

#### TC-SEC-01 – SQL injection in the login form
- **Priority:** High | 🤖
- **Test data:** e.g., `' OR '1'='1` as email or password
- **Expected result:** No login, no SQL-related error message, no system error (prepared statements are effective)

#### TC-SEC-02 – SQL Injection in Filter/Search Fields
- **Priority:** High | 🤖

#### TC-SEC-03 – XSS in Free-Text Fields (Comment)
- **Priority:** High | 🤖
- **Test Data:** `<script>alert(1)</script>` in the comment field of an announcement or profile
- **Expected Result:** Text is displayed as plain text (escaped by `htmlspecialchars()`); no script is executed

#### TC-SEC-04 – Passwords Not Visible in Plain Text
- **Priority:** High | 🔍
- **Expected Result:** The plaintext password does not appear in any view, page source code, or error message; only the bcrypt hash is stored in the database

#### TC-SEC-05 – Access to other users’ records via URL manipulation (IDOR)
- **Priority:** High | 👥
- **Steps:** Enter another user’s `ankuendigung_id` or `mitglied_id` in the URL and attempt to view or modify their data
- **Expected Result:** Access is denied on the server side, not just hidden on the client side

#### TC-SEC-06 – Session Cookie Protection
- **Priority:** Medium | 🔍
- **Expected Result:** The cookie should ideally be set with `HttpOnly` (not readable via JavaScript)

---

## 10. Edge Cases & Thresholds

#### TC-EDGE-01 – Handicap Thresholds Exactly -10 and 54
- **Priority:** Medium | 🤖

#### TC-EDGE-02 – Entry Date = Today’s Date
- **Priority:** Low | 🤖

#### TC-EDGE-03 – Flight exactly full (last available seat is taken)
- **Priority:** High | ⚙️
- **Expected Result:** Status changes to “full” exactly when the fourth participant signs up

#### TC-EDGE-04 – Two users register simultaneously for the last available seat
- **Priority:** High | 👥
- **Steps:** Two sessions simultaneously click “I’m in” when only 1 spot remains available
- **Expected Result:** Only one of the two is registered; no overbooking of the flight (race condition, often a weak point in simple prototypes)

#### TC-EDGE-05 – Very long entries in free-text fields
- **Priority:** Low | 🤖

#### TC-EDGE-06 – Umlauts and special characters in names/comments
- **Priority:** Medium | 🤖
- **Test data:** e.g., “Müller-Größ, Comment: ‘Relaxed & brisk, coastal breeze also welcome’”
- **Expected result:** Correct storage and display without garbled characters (Unicode handling)

---

## 11. Cross-Browser

#### TC-BROWSER-01 – Consistent display in Safari, Chrome, Firefox
- **Priority:** Medium | 🤖 (if the test system supports multiple browser engines)

#### TC-BROWSER-02 – Dropdown/select elements displayed correctly in Safari
- **Priority:** Low | 🤖
- **Background:** Safari requires `-webkit-appearance: none` for consistent height in `<select>` elements; a known issue has occurred here in the past

---

## Appendix: Questions for the Test System Before Deployment

These test cases are only as good as the test system’s ability to execute them. Before putting the system into production, it’s worth clarifying the following points:

1. Can the system log in and maintain a session across multiple pages?
2. Can it prepare test data in a specific state (e.g., “a flight with exactly 3 out of 4 seats occupied”)?
3. Can it simulate two parallel user sessions (for race condition and authorization tests)?
4. Does it check only visible UI states, or does it also check HTTP responses/status codes and cookie properties?
5. How does it handle client-side disabled buttons if the server-side validation might be missing (IDOR tests)?
6. Are the test results deterministically reproducible, or are they more heuristic/AI-generated with each run?
