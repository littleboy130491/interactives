---
name: interactive-storytelling
description: Transform an abstract idea into an original interactive storytelling website where the visitor experiences the argument instead of just reading it. Use for campaign pages, scroll-led stories, microsites, manifestos, explainers, and concept demonstrations.
---

# Interactive Storytelling Website

Build a website where the visitor does not merely read the argument — they experience it. A complete result combines four systems; if any is missing, the site is incomplete:

- **Content** — what the visitor must understand.
- **Layout** — how attention and pacing are controlled.
- **Visual assets** — how abstract ideas become visible.
- **Interactivity** — how visitor input changes the experience and demonstrates the thesis.

## Non-Negotiable Interactivity Contract

Animation is not interaction. These may support the experience but never satisfy the interaction requirement: fade-in reveals, parallax, marquees, floating objects, autoplay timelines, looping illustrations, auto-appearing text, decorative hover, scroll-position progress bars.

Unless the user explicitly requests a static mock-up, the implementation must include:

- **One primary direct-control interaction** that demonstrates the central thesis — e.g. draggable before/after comparison, meaningful state toggle, selectable signals that change an outcome, range control that transforms a scene, click-driven sequence with visible consequences, input-driven diagram.
- **Two supporting interactions** that change visible state — e.g. scroll-controlled chapter state, tabs/step selectors, pointer-responsive lens, reactive character, click-to-reveal evidence, stateful CTA.
- **Two input categories** from: click/tap, drag, scroll, pointer movement, keyboard, range input.
- A visible response to every input; touch behaviour for every essential interaction; keyboard access for content-changing controls; reduced-motion behaviour; real event handling or native controls (a control that looks interactive but has no behaviour is a failed implementation).

**Primary proof rule** — before coding the main interaction, complete:

> The visitor understands ____ because they can ____ and observe ____.

If the sentence is weak, redesign the interaction. Example: *The visitor understands that presentation changes perceived business quality because they can compare two versions of the same company and observe how the conclusion changes.*

## Core Strategic Principle

Build the entire page around one visitor transformation:

> The visitor should leave believing that [target belief] because they experienced [central demonstration].

Every section, asset, and interaction must support this transformation.

## When to Use

Use for: interactive campaign pages, scroll-led stories, thought-leadership microsites, brand manifestos, product/service explainers, educational landing pages, concept demonstrations, before-and-after stories, immersive portfolio pieces, interactive sales education.

Do not use for: multi-page corporate sites, dashboards/admin apps, articles where interaction adds no explanatory value, e-commerce catalogues, task-completion-first interfaces, static concepts (unless explicitly requested).

## Required Inputs

Gather or infer: subject, desired belief, audience (and what they currently believe), reference sites, brand context (colours, typography, voice, assets, commercial goal), output format, and the primary interaction opportunity. When information is limited, make reasonable assumptions and record them in the README — never drop the interaction requirement because the brief is incomplete.

## Reference-Site Rule

Extract a design and interaction **language**, never proprietary expression.

- Extract: emotional tone, pacing, density, contrast, narrative rhythm, spatial behaviour, typographic hierarchy, interaction categories, transition rhythm, asset logic.
- Never copy: exact layouts, original copy, distinctive illustrations, brand characters, logos, recognisable compositions, proprietary animations, unique interaction choreography.

## Required Workflow

Follow the phases in order. Never jump from reference site to visual styling.

**1. Strategic thesis.** Document current belief, target belief, business consequence, and central demonstration (what the visitor manipulates, compares, or activates). No layout work until all four are clear.

**2. Causal model.** Translate the topic into 3–6 memorable stages, e.g. Signal → Interpretation → Emotion → Decision; Problem → Mechanism → Demonstration → Consequence → Resolution; Before → Friction → Insight → Transformation → Next step. This becomes the narrative backbone and often a sticky/step-driven interaction.

**3. Claims vs. demonstrations.** List the claims (statements to communicate) and the demonstrations (things visitors can change, compare, select, reveal, control). A central claim that *can* be demonstrated must not be delivered only as copy.

**4. Persuasion arc.** Default sequence: Hook → Reframe → Mechanism → Demonstration → Consequence → Resolution → CTA. Every section answers one clear question.

**5. Interaction inventory (mandatory, before coding).** One row per planned interaction: ID, section, purpose, user input, visible state change, thesis connection, touch behaviour, keyboard behaviour, reduced-motion behaviour. Must include the primary direct-control interaction plus two supporting ones. State exactly what changes visually and how it supports the argument. No implementation until the inventory is complete.

**6. One job per section.** For each section define: visitor question, main claim, primary visual, interaction ID, emotional function, transition to next section. Delete or merge sections that repeat a job.

**7. Reference analysis → one design mode.** Document each reference per the Reference-Site Rule, then choose exactly one mode:
- **Mode A — Editorial/Contemplative** (premium, thoughtful, artistic): restrained palette, generous negative space, oversized statements, slower pacing, abstract assets, subtle pointer response, asymmetric grids, one substantial proof interaction.
- **Mode B — Bold/Product-Led** (energetic, explanatory, accessible): problem-first copy, bold contrast, framed modules, expressive illustrations, explicit stages, switches and selectors, kinetic text, old-vs-new comparisons.
- **Mode C — Hybrid** (credibility + clarity): premium restraint for the narrative, explicit demonstrations for the central proof, one strong direct-control interaction, restrained supporting motion.

Do not mix patterns from every reference.

**8. Content before visual polish.** Write at four levels: one-sentence core thesis; short chapter statements; 1–3 short supporting paragraphs per chapter; interaction microcopy (prompts, labels, control states, result text). Interaction prompts must be explicit ("Drag to compare", "Select the signals you notice") — never rely on cursor shape or animation alone to explain interaction. Prefer business consequences over abstract design praise; keep each section to one idea; make the CTA complete the argument, not just say "Contact us".

**9. Layout rhythm.** Alternate visual intensity: sparse statement → explanation → visual demonstration → direct interaction → consequence → quiet resolution. Useful section types: full-viewport hero, sticky narrative chapter, split comparison, interactive board, causal sequence, text-dominant consequence, closing manifesto + CTA. Never make every section equally dense or animated.

**10. Original visual assets.** Choose assets that explain the concept, not decorate it (abstract metaphor, interface mock-up, character, diagram, object metaphor, typographic composition, CSS scene, SVG visualisation, before/after interface). For each asset document: concept represented, why it is clearer visually, how it changes during interaction, mobile fallback, text alternative. Prefer HTML/CSS/SVG or original generated illustrations over stock.

**11. Prototype the primary interaction first.** Do not build top-down from the header. The primary proof scene comes first, with: final control type, real event listeners, visible state changes, touch and keyboard behaviour, mobile layout, fallback content. A visual mock-up is not a prototype. Validate it before building decorative motion or secondary sections.

**12. Progressive enhancement.** Prefer semantic HTML, CSS variables, Grid/Flexbox, `clamp()` typography, sticky positioning, native buttons and range inputs, pointer events, IntersectionObserver, requestAnimationFrame, state classes. Use JS for interaction state, event binding, drag, progress calculations, content switching, dynamic results. Keep essential content available without JavaScript.

**13. Responsive translation.** Don't just shrink the desktop layout. For every interaction decide: identical, drag→range input, hover→tap, columns stack, motion reduced, asset simplified, labels moved outside the visual. Disable custom cursors on coarse-pointer devices. Important information must never depend on hover.

**14. Accessibility and motion.** Minimum: semantic headings, native controls where possible, visible focus states, keyboard-operable toggles/selectors, text alternatives for conceptual visuals, sufficient contrast, `prefers-reduced-motion` support, no meaning by colour alone, no hidden system cursor when scripts fail, `aria-live` for dynamic results where appropriate. Draggable comparisons need a native range or keyboard alternative; clickable cards must be `<button>`, not `<div>`.

**15. Runtime verification (mandatory before delivery).** For every inventory item verify: understandable initial state; correct state change on mouse/pointer, touch, and keyboard; consistent/reversible state on repeated use; usable at mobile width; meaning intact under reduced motion; no uncaught console errors; graceful failure on missing assets. If browser automation is unavailable, do a static audit instead (every inventory item has a DOM element, connected event handling, existing selectors, update functions that affect visible properties, touch/native input handling, no syntax errors) — and state in the README that runtime testing was not performed. Never claim runtime testing you didn't do.

**16. Story validation.** Ask: Can the argument be summarised after one viewing? Does each section add a new idea? Is the central demonstration unmistakable? Is the business consequence clear? Does the CTA follow logically? Does the thesis survive with motion disabled? Do supporting interactions add meaning, not decoration?

## Interaction Pattern Guidance

- **Scroll reveal** — gradual comprehension, accumulation, sequential causality. Counts as supporting interaction only.
- **Sticky chapter** — one visual evolving through stages. Add tappable stage controls so users aren't limited to scrolling.
- **Draggable comparison** — same subject, one variable changes. Requires visible handle, explicit instruction, touch support, keyboard alternative, labels for both states.
- **Toggle/mode switch** — two discrete states compared. Must change content, interpretation, behaviour, or outcome — not just styling.
- **Cursor lens** — stories about attention, scrutiny, hidden signals. Essential information must not be pointer-only.
- **Signal selector** — several factors combining into one result. Show selected state, outcome, and interpretation.
- **Reactive character** — emotional/perceptual output. The reaction must map to a meaningful content state.
- **Kinetic text / magnetic CTA** — rhythm and supporting motion only; neither counts as a substantive interaction.

## Technical Standards

Structure: `index.html` + `README.md` (+ optional `styles.css`, `script.js`, `assets/`). Inline CSS/JS is fine for compact prototypes; separate files for larger projects.

JavaScript rules:

- `addEventListener`, never inline handlers; don't bind before the DOM is ready.
- Explicit interaction state; small named update functions; check queried elements exist.
- Pointer events when one implementation covers mouse + touch; passive listeners for scroll/touch where appropriate.
- No heavy work in scroll handlers; `requestAnimationFrame` for frequent visual updates; don't let drag block page scroll.

Interaction-state pattern (shape may vary, but every control needs an observable state→view relationship):

```js
const state = { mode: 'weak', selectedSignals: new Set() };

function render() {
  // Update visible classes, text, attributes, and values from state.
}

control.addEventListener('click', () => {
  state.mode = state.mode === 'weak' ? 'strong' : 'weak';
  render();
});

render();
```

## Definition of Done

Do not deliver until all applicable items hold:

- **Strategy** — one clear visitor transformation; understandable causal model; main interaction demonstrates the thesis.
- **Content** — every section has one job; interaction instructions visible; CTA completes the argument.
- **Interactivity** — one primary direct-control interaction, two supporting interactions, two input categories; every control produces a visible state change; every inventory item exists in code; no automatic animation counted as primary.
- **Responsive** — essential interactions work on touch; hover-only information has an alternative; mobile layout intentionally translated.
- **Accessibility** — content-changing controls keyboard-operable; visible focus states; reduced-motion behaviour; dynamic results announced when needed.
- **Technical** — no JS syntax errors, no missing selectors, no uncaught console errors (when runtime-tested); essential content survives JS failure.
- **Documentation** — README lists every interaction and how to activate it, plus any untested runtime behaviour; editable content locations documented.

If any required item fails, the project is not complete.

## Required Deliverables

`index.html` (+ optional `styles.css`, `script.js`, `assets/`, `story-map.md`, `design-decisions.md`), `README.md`, source ZIP when requested.

The README must include: concept summary, desired visitor belief, interaction inventory, exact activation instructions per interaction, browser requirements, mobile behaviour, accessibility notes, editable content locations, known limitations, runtime testing status. Example interaction list:

```md
## Interactions

1. Hero pointer response — move the pointer across the hero.
2. Story stages — scroll through the pinned section or select a stage button.
3. Website comparison — drag the range control or use arrow keys.
4. Trust signals — select signal buttons to update the confidence result.
```

## Default Decision Rules

When uncertain:

- Prefer one strong direct-control interaction over several decorative effects (still include the two supporting ones).
- Prefer demonstration over another explanatory paragraph.
- Prefer original CSS/SVG assets over generic stock imagery.
- Prefer clear contrast over excessive novelty; one coherent reference language over mixed styles.
- Prefer semantic HTML, progressive enhancement, and native controls.
- Prefer a shorter story with stronger causality.
- Never remove interactivity to finish the visual design faster.

## Reusable Prompt Pattern

> Create an original interactive storytelling website about [topic] for [audience]. The visitor should leave believing [desired belief]. Use [reference website] only to extract its interaction language, pacing, and visual character; do not copy its exact content or distinctive assets. Build the story around [causal model or central demonstration]. Before coding, define an interaction inventory containing at least one primary direct-control interaction and two supporting state-changing interactions. Implement and document every interaction, including touch, keyboard, mobile, and reduced-motion behaviour. Deliver [format] with a README that lists how each interaction is activated and whether runtime testing was completed.

## Final Self-Check

Before responding, confirm internally: What is the primary interaction, what event/control activates it, what visibly changes, and how does that prove the thesis? What are the two supporting interactions? Does mobile preserve essential interactions? Can keyboard users operate content-changing controls? Does reduced-motion preserve meaning? Did every inventory item reach the code? Am I delivering a genuinely interactive website, not an animated static design?

If any answer is unclear, revise before delivery.
