# CSS Pseudocode Descriptions — HPTC Website

This guide explains the logic of `css/style.css` in simple pseudocode. Pseudocode is a human-readable description of what the CSS rules are intended to do; it is not executable CSS or JavaScript.

## 1. Global design variables
```text
START stylesheet
  DEFINE the brand colors, text colors, background colors,
         common shadow and rounded-corner size
  REUSE these variables throughout the website
END
```

## 2. Basic page rules
```text
FOR every element
  INCLUDE padding and borders in its total width and height
END

SET smooth scrolling for anchor navigation
SET a consistent font, text color and line spacing for the page
IF an image is wider than its container
  SCALE it down and preserve its aspect ratio
END IF
```

## 3. Accessibility skip link
```text
HIDE the "Skip to content" link off-screen
WHEN keyboard focus reaches the link
  MOVE it into the visible screen area
  SHOW it above other page elements
END WHEN
```

## 4. Navigation and hero section
```text
STYLE the top information bar with a dark background
STYLE the main navigation using the primary brand color
CREATE a large hero section with layered gradient backgrounds
CENTER the hero content vertically
PLACE decorative circles behind the text
KEEP the text layer above the decoration
```

## 5. Buttons and hover behavior
```text
MAKE buttons rounded and bold
WHEN pointer hovers over a button
  MOVE the button slightly upward
  ADD a shadow
  TRANSITION the visual changes smoothly
END WHEN
```

## 6. Hero decoration and animation
```text
CREATE a circular decorative element
REPEAT the float animation
  START at normal vertical position
  MOVE slightly upward halfway through the animation
  ROTATE slightly
  RETURN to the original position
END REPEAT
```

## 7. Content sections, carousel and cards
```text
GIVE page sections consistent vertical padding
ROUND the carousel container and clip overflow
ARRANGE carousel text in a vertical column
FOR each information card
  APPLY white background, border, padding and shadow
  SET position context for decorative child elements
  WHEN hovered, lift the card and strengthen its shadow
END FOR
```

## 8. Call-to-action and footer
```text
CREATE a full-width gradient call-to-action area
USE contrasting text and a clear button
STYLE the footer with a dark background and muted text
ARRANGE footer links in a flexible row
```

## 9. Fixed back-to-top control
```text
PLACE the back-to-top link at the bottom-right of the browser window
KEEP it above normal page content
MAKE it circular and easy to identify
WHEN hovered, move it slightly upward
```

## 10. Inner pages, tables, news and forms
```text
REUSE the gradient page header on inner pages
STYLE the programs table using the site's colors
MAKE the featured news panel a gradient block
PLACE news items in a vertical list
GIVE the contact form a padded, lightly colored panel
STYLE input focus with a visible border and focus ring
```

## 11. Responsive tablet layout
```text
IF screen width is 767.98 pixels or less
  REDUCE hero height
  REDUCE decorative circle size
  ADJUST carousel padding and minimum height
  REDUCE section spacing
  ALLOW footer links to occupy the available row
END IF
```

## 12. Responsive mobile layout
```text
IF screen width is 480 pixels or less
  REDUCE hero content padding
  USE a compact hero heading size
  ADJUST carousel padding
  REDUCE topbar spacing
  HIDE the secondary topbar message
END IF
```

## 13. Reduced-motion accessibility
```text
IF the visitor's device requests reduced motion
  DISABLE smooth scrolling
  MINIMIZE animation duration
  MINIMIZE transition duration
  LIMIT repeated animation
END IF
```

## 14. Overall stylesheet flow
```text
BEGIN
  LOAD shared design variables
  APPLY base and accessibility rules
  STYLE shared navigation and page header
  STYLE hero, sections, cards and content components
  STYLE footer and floating controls
  APPLY keyframe animation
  CHECK viewport width and apply responsive rules
  CHECK reduced-motion preference and minimize movement if requested
END
```

**Important:** CSS describes presentation and layout; it does not perform procedural operations like a programming-language algorithm. These pseudocode descriptions are included to help explain the intended behavior during the practical demonstration.
