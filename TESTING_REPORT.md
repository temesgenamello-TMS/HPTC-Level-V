# TESTING AND DEBUGGING REPORT
## HPTC Responsive Website — Test Record

**Project:** Create and Apply Advanced CSS for Responsive Website Development  
**Test status:** Prepared test plan; execute and complete the result column on the target computers before assessment.

### 1. Test environment
Recommended browsers: Google Chrome and Mozilla Firefox (current stable versions).  
Recommended viewport widths:
- Mobile: 375px and 430px
- Tablet: 768px and 1024px
- Desktop: 1366px and 1440px

### 2. Functional and responsive test cases
| ID | Test | Expected result | Result |
|---|---|---|---|
| T01 | Open `index.html` | Home page loads without missing local files | Pending execution |
| T02 | Use each navigation link | All six pages open correctly | Pending execution |
| T03 | Resize to mobile width | Navbar collapses and content stacks without horizontal overflow | Pending execution |
| T04 | Resize to tablet and desktop | Grid and typography adapt to available width | Pending execution |
| T05 | Use carousel controls | Previous/next controls change carousel slide | Pending execution |
| T06 | Submit empty contact form | Browser validation highlights required fields | Pending execution |
| T07 | Submit valid contact form | Success status appears; form resets; no data is sent | Pending execution |
| T08 | Activate skip link with keyboard | Focus/navigation moves to main content | Pending execution |
| T09 | Navigate using keyboard | Interactive links and controls remain reachable | Pending execution |
| T10 | Enable reduced-motion preference | Decorative animation and transitions are reduced | Pending execution |
| T11 | Check sticky navigation | Navigation remains at top while scrolling | Pending execution |
| T12 | Check back-to-top control | Control returns to main content | Pending execution |

### 3. CSS and accessibility review
- Confirm all six HTML files load `css/style.css`.
- Confirm no horizontal scrolling at target viewport widths.
- Check focus visibility and sufficient contrast for text and controls.
- Confirm form labels are associated with their inputs.
- Check image alternatives if approved images are added later.
- Validate HTML and CSS using W3C validators before final submission.

### 4. Defect log
| Issue | Correction | Status |
|---|---|---|
| No verified official contact data supplied | Avoided fabricated phone/email; use verified details before publishing | Content confirmation required |
| Form has no server endpoint | Clearly labelled as demonstration-only; no transmission occurs | Production integration required |
| Bootstrap is CDN-hosted | Internet access is required; local hosting can be configured for offline use | Optional improvement |

### 5. Tester sign-off
Tester name: ______________________________  
Date: __________________  
Browser/device: ___________________________  
Assessor comments: __________________________________________________  
Final status: ☐ Satisfactory  ☐ Needs correction
