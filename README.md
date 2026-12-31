# 💼 Portfolio

A custom-built WordPress classic theme for my personal portfolio. Designed to prioritise performance, clarity and maintainability.

👉 **Visit live site:** [jamiewilliams.me ↗](https://jamiewilliams.me)

<img src="./screenshot.png" alt="Portfolio preview" width="100%" />

## 📋 Overview

This project is a fully custom WordPress theme which I developed to show my work in a clear, focused and professional way.

Instead of spreading the content across multiple pages, I made the decision to centre the site around a single, structured front page which is supported by individual project pages. The goal was to reduce friction for potential employers. Key information is immediately accessible without unnecessary effort or navigation.

The theme was designed from scratch in Figma and built using a classic WordPress theme architecture. Throughout the project, I focused not just on creating a visually clean result, but also demonstrating key WordPress development practices.

### 🧰 Tech Stack

![WordPress](https://img.shields.io/badge/WordPress-%23117AC9.svg?style=for-the-badge&logo=WordPress&logoColor=white)
![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/javascript-%23323330.svg?style=for-the-badge&logo=javascript&logoColor=%23F7DF1E)
![CSS3](https://img.shields.io/badge/css-%23663399.svg?style=for-the-badge&logo=css&logoColor=white)
![HTML5](https://img.shields.io/badge/html5-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white)

## 🚀 Core Features

### 🗂️ Project CPT, Taxonomies & ACF Fields

I created a custom `project` post type which is used for single project posts in `content.php` and project post cards in `front-page.php`. It's registered via ACF and exported to PHP.

- **Technology Taxonomy:** A custom `jpt_technology` taxonomy is attached to project posts, making it simple to display each project's tech stack on the project cards (`card.php`) and single project posts (`content.php`). I get the terms with `get_the_terms()` and loop over them to render each technology name
- **Project Field Group :** I created the project field group with a set of ACF fields, I register them in `acf.php`. They add structured data to each project: a release date, GitHub URL(s), live site URL and a WYSIWYG field for the project's main content. The fields are used across `card.php` and the single post `content.php`

### 🎛️ Editable Content & Colours

I can update the site from the WordPress admin without editing code. Everything is kept where WordPress users would expect to find it:

- **Home Page:** The intro and about section content are edited on the Home page itself, using a group of ACF fields registered in `acf.php`
- **Customizer:** I added colour pickers and footer text to the Customizer in `customizer.php`, next to the built-in site title, tagline, logo and menu options. Changes can be previewed before they're published, and the colours are output as CSS variables

Saving also clears the page cache in `cache.php`, so changes show up straight away.

### 📌 Sticky Header

A slim header stays at the top of every page, so visitors can always get to my projects, about section and contact links. It uses `position: sticky`, and `scroll-padding-top` stops it from covering a heading when a link jumps to it.

On the front page, my name and photo are already in the intro, so the header's copy is hidden at first and fades in on scroll. This uses a CSS scroll-driven animation in `animations.css` instead of JavaScript. Browsers that don't support it show the name all the time.

### 🖼️ Project-First Layout

The front page opens with my projects, so employers can see my work straight away. They sit two to a row in the order set in WordPress, so the first two are visible straight away on most laptops.

Each project page is built from the same post data in `content.php`:

- **Contents List:** `jpt_get_project_content()` in `helpers.php` adds an ID to each section heading and returns the headings, which are used to build the contents list. It only shows when there are three or more sections, and it stays in view while scrolling on desktop
- **Screenshot Grid:** The same function links each screenshot to its full-size image, so screenshots can be shown as a compact grid
- **Lightbox:** Clicking a screenshot opens it in a native `<dialog>`, using a small script in `lightbox.js`. Visitors can move between screenshots with the buttons or arrow keys. If JavaScript is turned off, the link opens the image file instead
- **Next Project:** `jpt_get_next_project()` links each project to the next one, in the same order as the front page

### 🔗 Links

I use three main link styles, so it's clear what can be clicked:

- **Text Links:** Links among text are always underlined, except in the front page intro, where they're underlined on hover
- **Menu Links:** Links in menus and lists are underlined on hover, since their position already shows that they're links
- **Block Links:** Project cards are clickable as a whole, using one link that's stretched over the card. This means screen readers only read out the project title as the link

Most links that open in a new tab end with an arrow. It's added in `typography.css` to links with `target="_blank"`, with alternative text for screen readers.

### 🎬 Animations & Page Transitions

Animations are used selectively to fit the site's aesthetic without being distracting:

- **Page Transitions:** When opening a project, its image grows from the card into the project page. This uses CSS cross-document view transitions, so it doesn't need any JavaScript. Browsers that don't support it load the page normally
- **Fade In Up:** Project cards fade in once as they scroll into view, using `IntersectionObserver` in `animate.js`. The first two projects don't fade in, so the images at the top aren't delayed

The styles are in `animations.css`. Users who prefer reduced motion don't get any movement, only the fade in the header, and the content is still visible if JavaScript is turned off.

### 📈 Performance Optimisations

- **Self-Hosted Fonts:** Fonts are self-hosted instead of being loaded from Google Fonts. This removes a third-party request. I use variable fonts that only include Latin characters, so one small file covers every weight. This reduced the fonts loaded on the front page from around 430 KB to under 70 KB
- **Font Inlining & Preloading:** To prevent font flickering on load, all the fonts are inlined and the important fonts are preloaded
- **Conditional Enqueuing:** Styles and scripts are only loaded where needed. For example, certain stylesheets are enqueued conditionally based on the current PHP template and the mono font is only inlined on project posts and standard pages (where code can appear)
- **Dequeuing Gutenberg Styles:** WordPress ships block editor styles that I didn't need since I developed a classic theme. Therefore, I dequeued them to reduce unnecessary bloat
- **Enqueued Stylesheets > `@import`:** Instead of importing all styles into `main.css` with `@import` (which has known performance issues), I enqueued each stylesheet in `enqueue.php`
- **Cache Busting:** Each stylesheet and script uses its last modified time as its version with `filemtime()`. Browsers can cache the files for a long time, but visitors still get the latest version whenever I change one
- **Image Optimisation:** I converted PNGs to WebPs, this reduces file sizes. The main image on each page uses `loading="eager"` and `fetchpriority="high"` to prioritise loading, and the project images further down are lazy loaded. The `sizes` attribute matches the layout, so browsers can download the right size for each screen

## ⚠️ Challenges

### 🔤 Font Flickering

The issue I had was a noticeable flickering during page load/reload. The solution to this was to self-host, inline and preload fonts. Instead of relying on externally hosting Google fonts, I moved to a self-hosted setup. The important fonts that are above the fold on the front page are preloaded.

### 👤 About Section Data

The about section has 5 subsections, some having text, links, dates and titles, not just a simple text field. The ACF repeater field is only available with the paid version, so I originally kept the content in a PHP array. It worked, but I had to edit code and deploy the theme just to add a new skill.

I moved the content into ACF fields on the Home page. Instead of a repeater, each list is a textarea with one entry per line, such as `Title | Dates | Link`. This keeps everything on one screen, and I can reorder entries by moving a line.

I created a helper function in `helpers.php` which turns a textarea field into an array of lines and skips any empty ones:

```php
function jpt_get_lines( $field ) {
    return array_filter( array_map( 'trim', explode( "\n", (string) get_field( $field ) ) ) );
}
```

The experience, certifications and education sections all use `list.php`, which splits each line into its title, dates and optional link. The skills section uses the same helper function.

### 🖼️ Image Performance & Flickering

Project post thumbnails flickered on page load/reload, this was an issue because they're above the fold. I had to make sure the browser was prioritising them by using `loading="eager"`, `"fetchpriority="high"` and `decoding="sync"` on the thumbnail. The images used across the site have been converted from PNG to WebP, this reduced the file sizes.

### ⚙️ Maintainability & Reusability

The theme is structured in a maintainable way to remain easy to work with during development. `functions.php` uses `require_once` for each `/includes` file, instead of `functions.php` becoming one giant file. I've added reusable helper functions and template parts to avoid repetition. For example, `list.php` is one template part which is reused for the experience, certifications and education sections.

The CSS is also structured. The `/css/base` folder has the styles that are used across the theme. It contains: `global.css`, `typography.css`, `variables.css`, `animations.css` and `content.css`. By keeping these separate from page-specific styles makes it easy to maintain consistency. For example, I created a reusable `.jpt-subtext` class defined in `typography.css` and it's used wherever that text style is needed.

### 🧩 Avoiding Unnecessary Complexity

Since this is a theme for my personal portfolio site and not a client project, I intentionally left out some WordPress features to avoid overengineering and unnecessary bloat. Internationalisation and block theme features were left out. There would be no real benefit integrating these. I also kept headings, fonts, text sizes and layout in the code, since they rarely change. I prioritised a clean codebase focused only on what the site required.

## 📸 Screenshots

### 🏠 Front Page

<img src="./assets/images/front-page.png" alt="Front page" width="100%" />

### 📰 Single Project Post

<img src="./assets/images/single.png" alt="Single project page" width="100%" />
