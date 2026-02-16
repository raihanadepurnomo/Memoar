## 2024-05-23 - Interactive Quiz Accessibility
**Learning:** Converting `div` based interactive options to `button` elements significantly improves keyboard accessibility but requires careful CSS resets (text-transform, letter-spacing, appearance) to match original "card" designs.
**Action:** When refactoring custom selection grids, always add explicit CSS resets for `button` elements and implement `aria-pressed` or `aria-selected` to communicate state.
