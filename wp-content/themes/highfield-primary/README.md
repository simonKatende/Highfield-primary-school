# Highfield Primary School WordPress Theme

A clean, professional, trust-focused school website theme that reflects a serious, disciplined, affordable-quality brand.

## Theme Features

- **Institutional Design**: Minimalist, white-dominant background with professional typography
- **Brand Colors**: Blue primary (#1e3a8a), Red accent (#dc2626), Gold/Yellow accent (#f59e0b)
- **Typography**: Merriweather (headings), Open Sans (body text)
- **Responsive**: Desktop-first design, fully responsive
- **No Page Builders**: Pure PHP-based WordPress theme
- **No Animations**: Clean, static design as per specification
- **Trust-Focused**: Every element designed to build parent trust

## File Structure

```
highfield-primary/
├── style.css                    # Theme header and stylesheet
├── functions.php                # Theme functions and setup
├── theme.json                   # Block editor configuration
├── header.php                   # Site header with navigation
├── footer.php                   # Site footer
├── front-page.php               # Home page template
├── page-about.php               # About the School page
├── page-academics.php           # Academics page
├── page-co-curricular.php       # Co-Curricular Activities page
├── page-gallery.php             # Gallery page
├── page-contact.php             # Contact Us page
├── index.php                    # Fallback template
├── single.php                   # Single post template
├── archive.php                  # Archive template
├── 404.php                      # Error page template
├── assets/
│   ├── css/
│   │   └── main.css             # Custom styles
│   └── js/
│       └── main.js              # Minimal JavaScript
├── inc/
│   ├── template-functions.php   # Helper functions
│   └── template-hooks.php       # Form handlers and hooks
└── THEME-SETUP.md               # Setup instructions

```

## Pages Included

1. **Home** (`front-page.php`) - Hero, Introduction, Highlights, CTA
2. **About the School** (`page-about.php`) - Background, Vision, Mission, Values, Goal
3. **Academics** (`page-academics.php`) - Licensing, UNEB, Curriculum, Teaching Approach
4. **Co-Curricular Activities** (`page-co-curricular.php`) - MDD, Sports, Benefits
5. **Gallery** (`page-gallery.php`) - Grid layout with image placeholders
6. **Contact Us** (`page-contact.php`) - Location, Phone, Hours, Contact Form, Map

## Design Specifications

### Colors
- **Primary Blue**: #1e3a8a (dominant, buttons, links)
- **Accent Red**: #dc2626 (used sparingly, no large backgrounds)
- **Accent Gold**: #f59e0b (icons, dividers only)
- **White**: #ffffff (background dominant)
- **Text Dark**: #1f2937 (primary text)
- **Text Gray**: #374151 (secondary text)

### Typography
- **Headings**: Merriweather (serif), 48px/36px/28px hierarchy
- **Body**: Open Sans (sans-serif), 16-18px
- **Line Height**: 1.6-1.8 for readability

### Layout Rules
- Consistent margins: 60px desktop, 30px mobile
- Left-aligned body text (not centered)
- Plenty of white space
- Buttons: solid blue, white text, minimal hover
- No gradients, no shadows (unless very subtle)
- No decorative patterns

## Setup

See `THEME-SETUP.md` for detailed setup instructions.

Quick setup:
1. Activate theme in WordPress admin
2. Create required pages
3. Set Home as front page
4. Create and assign navigation menu
5. Replace content placeholders

## Content Placeholders

The theme includes clear placeholders for:
- School photos (Gallery and various pages)
- UNEB centre number (Academics page)
- Physical address & phone numbers (Contact page)
- Logo files (Header - optional)
- School Background paragraph (About page)

All placeholders are clearly marked with `[PLACEHOLDER: ...]` text.

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design tested on mobile, tablet, desktop
- Graceful degradation for older browsers

## WordPress Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.7 or higher

## License

GNU General Public License v2 or later

## Notes

- Theme follows strict institutional design specifications
- No sliders, no animations as per specification
- Minimal JavaScript (only essential functionality)
- All code follows WordPress Coding Standards
- Proper escaping and sanitization throughout
