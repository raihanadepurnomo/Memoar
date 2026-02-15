## 2025-05-23 - Missing ARIA labels on icon-only buttons
**Learning:** The application uses several icon-only buttons for carousels, video playback, and social links without `aria-label` attributes. This makes these controls inaccessible to screen reader users who will only hear "button" or "link" without context.
**Action:** Always verify that icon-only buttons have a descriptive `aria-label` or `sr-only` text. When auditing, check swiper controls and social media icons specifically.
