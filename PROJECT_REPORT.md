# PROJECT REPORT
## Create and Apply Advanced CSS for Responsive Website Development
**Institution:** Hawassa Polytechnic Technical College  
**Department:** Information and Communication Technology  
**Qualification:** ICT — Level V  
**Project type:** Competency-based practical project

### 1. Introduction
This project implements a responsive institutional website for the scenario in the supplied practical project brief. The website provides six interconnected pages: Home, About, Departments, Programs, News and Contact. It uses semantic HTML5, an external CSS3 stylesheet, Bootstrap 5 and a small JavaScript file.

### 2. Objectives
- Create and apply reusable CSS according to technical requirements.
- Design layouts that adapt to mobile, tablet and desktop screens.
- Demonstrate advanced CSS positioning and stacking.
- Apply modern CSS features and accessible interaction states.
- Integrate and customize Bootstrap 5 components.
- Maintain consistent styling and navigation across six pages.
- Prepare the website for testing and practical demonstration.

### 3. Tools and technologies
HTML5, CSS3, Bootstrap 5.3.3 (CDN), JavaScript, Visual Studio Code (recommended), and a modern browser such as Chrome or Firefox.

### 4. Design and implementation
The website uses a shared navy, teal and lime color system defined with CSS custom properties in `css/style.css`. A shared navigation and footer appear on all pages. Semantic landmarks (`header`, `nav`, `main`, `section`, `article`, `footer`) support readable structure. The layout combines Bootstrap's responsive grid with CSS Flexbox and CSS Grid-compatible card layouts. Fluid headings use `clamp()`.

### 5. CSS techniques demonstrated
| Requirement | Implementation |
|---|---|
| External stylesheet | `css/style.css` linked from all six pages |
| Selectors and box model | Element, class, attribute, pseudo-class selectors; `box-sizing: border-box` |
| CSS variables | `:root` design tokens for colors, radius and shadows |
| Flexbox | Navigation, footer, hero actions and content alignment |
| CSS Grid | CSS Grid is available for card layout extension; Bootstrap grid is used for page columns |
| Media queries | Breakpoints at 767.98px and 480px |
| Positioning | Static document flow; relative card positioning; absolute pseudo-element outlines; fixed back-to-top control; sticky navigation |
| Stacking | Layered hero decoration, navigation and floating control with z-index |
| Modern effects | Transitions, transforms, keyframes, gradients, shadows and pseudo-elements |
| Responsive functions | `clamp()` for fluid typography |
| Accessibility | Skip link, visible focus behavior, labels, descriptive control names, semantic landmarks and reduced-motion media query |

### 6. Bootstrap implementation
Bootstrap 5.3.3 is integrated through the official jsDelivr CDN. The project uses a responsive collapsible navbar, grid system, card-like components, carousel, responsive table, form controls and validation styling. Custom styles override and extend Bootstrap presentation.

### 7. Page descriptions
- **Home:** college introduction, welcome section, carousel, feature cards and call to action.
- **About:** background, vision, mission and values.
- **Departments:** department overview cards.
- **Programs:** sample training areas and learning focus table.
- **News:** featured story and announcement list.
- **Contact:** location/institution details and client-side validated inquiry form.

### 8. Testing and quality assurance
A manual test plan is provided in `TESTING_REPORT.md`. The site should be checked in Chrome and Firefox at mobile, tablet and desktop widths. The contact form is a front-end demonstration only; it does not transmit or store personal information.

### 9. Limitations and recommendations
The source brief does not contain official department names, verified program catalogue, phone number, email address, admission dates or news items. Illustrative content has been used where necessary and is identified in the website. Confirm these facts with the college before deployment. For production, connect the form to a secure server-side endpoint, optimize and locally host approved images, add a privacy notice, and run formal HTML/CSS validation and accessibility testing.

### 10. Conclusion
The project delivers the six-page responsive website and demonstrates the core HTML, CSS and Bootstrap techniques required by the practical project scenario. The accompanying testing report and README support review, demonstration and future maintenance.
