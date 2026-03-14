# ProBusiness WordPress Theme

A professional, feature-rich WordPress theme for business and professional services companies. Built with clean semantic HTML5, responsive CSS (custom, no framework dependency), vanilla JavaScript, and full WordPress best-practices.

---

## Screenshot Description

The theme screenshot (1200×900 recommended) should show:
- **Dark navy hero section** with headline "Grow Your Business With Expert Guidance", two CTA buttons, business stats row (500+ clients, 12+ years, 98% success rate), and a floating card with business growth metrics
- **Services grid** (3-column) on a light grey background showing 6 service cards with emoji icons, titles, descriptions, and prices
- **Dark testimonials slider** section with 3 side-by-side testimonial cards showing star ratings, quotes, and author info
- **Contact section** (light grey) with contact details on the left and a white form card on the right
- Navigation bar with logo, menu items, and a blue CTA button

---

## Features

| Feature | Details |
|---|---|
| Custom Post Types | `services` (public, with archive) and `testimonials` (private) |
| Custom Meta Boxes | Service: price, icon, duration, features list. Testimonial: author name/role/company/email, star rating |
| Contact Form | AJAX submission → saves to custom DB table, admin email notification, auto-reply to user, rate limiting, honeypot anti-spam |
| WordPress Customizer | Colors (primary/secondary/accent), hero content, stats, services/testimonials section text, contact info, social links, CTA, footer |
| SEO | Meta description, Open Graph, Twitter Card, schema.org (ProfessionalService, Service, Article, BreadcrumbList), canonical URLs, SEO meta box per post |
| Admin Dashboard | Two widgets: "Recent Submissions" (last 8 with status badges) + "Site Overview" (counts for services, testimonials, submissions, pages, posts) |
| Admin Submissions Page | Paginated table with status filter tabs, inline status update, delete, email/reply links |
| Sample Content | 6 services, 6 testimonials, 5 pages (Home/About/Services/Contact/Blog), 4 sample form submissions — imported automatically on theme activation |
| Responsive Design | Mobile-first breakpoints at 576/768/992/1200px; hamburger menu, stacked layouts |
| Accessibility | Skip link, ARIA labels/roles, focus management, `aria-expanded`, `aria-live` for form messages |

---

## Directory Structure

```
probusiness/
├── style.css                         # Theme header + all CSS
├── functions.php                     # Theme setup, enqueue, helpers, body class
├── header.php                        # <head>, sticky nav, skip link
├── footer.php                        # Footer grid, social links, scripts
├── index.php                         # Blog index / fallback
├── front-page.php                    # Homepage (hero, services, why-us, testimonials, contact, CTA)
├── page.php                          # Default page template
├── single.php                        # Single blog post
├── single-services.php               # Single service (with sidebar, features, pricing)
├── archive-services.php              # Services archive
├── 404.php                           # 404 error page
├── .gitignore
├── README.md
├── assets/
│   ├── css/                          # (Add custom overrides here if needed)
│   ├── js/
│   │   ├── main.js                   # Sticky header, mobile menu, slider, scroll animations, counter
│   │   ├── contact-form.js           # AJAX form, validation, character counter
│   │   └── customizer-preview.js     # Live Customizer postMessage handler
│   └── images/                       # Theme images (logo, screenshot, etc.)
├── inc/
│   ├── post-types.php                # Register Services CPT + Service Category taxonomy + Testimonials CPT
│   ├── custom-fields.php             # Meta boxes for Services and Testimonials
│   ├── contact-form.php              # AJAX handler, DB table, admin page for submissions
│   ├── customizer.php                # All WordPress Customizer sections/settings/controls
│   ├── admin-widget.php              # Dashboard widgets
│   ├── seo.php                       # Meta tags, Open Graph, Twitter Card, Schema.org, SEO meta box
│   └── sample-content.php           # Demo data importer
└── page-templates/
    ├── template-services.php         # Services page with category filter
    └── template-contact.php          # Standalone contact page
```

---

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher (PHP 8.x recommended)
- MySQL 5.7+ or MariaDB 10.3+
- WordPress 5.8 or higher
- A local development environment (e.g. [LocalWP](https://localwp.com/), [XAMPP](https://www.apachefriends.org/), [MAMP](https://www.mamp.info/), or [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/))

### Installation

1. **Install WordPress** locally (e.g. using LocalWP for the quickest setup)

2. **Copy theme to WordPress themes directory:**
   ```bash
   cp -r /path/to/probusiness /path/to/wordpress/wp-content/themes/probusiness
   ```
   Or create a symlink:
   ```bash
   ln -s /path/to/probusiness /path/to/wordpress/wp-content/themes/probusiness
   ```

3. **Activate the theme:**
   - Log in to WordPress Admin (`/wp-admin`)
   - Go to **Appearance → Themes**
   - Find **ProBusiness** and click **Activate**

4. **Import demo content (automatic):**
   - On theme activation, sample content is automatically imported
   - If not, go to **Dashboard** → look for the "Import Demo Content" notice and click the button
   - Or visit: `Dashboard → Contact Forms → (look for import notice)`

5. **Set up a static front page (if not done automatically):**
   - Go to **Settings → Reading**
   - Set "Your homepage displays" to "A static page"
   - Set **Homepage** to "Home" and **Posts page** to "Blog"

6. **Set up navigation:**
   - Go to **Appearance → Menus**
   - Create a new menu, add your pages (Home, Services, About, Contact)
   - Assign to the **Primary Navigation** location

7. **Customize the theme:**
   - Go to **Appearance → Customize**
   - Configure colors, contact info, hero content, social links, etc.

---

## Custom Post Types

### Services (`/wp-admin/edit.php?post_type=services`)

Add and manage your professional services. Each service supports:
- **Title** — Service name
- **Content** — Full description (Gutenberg or Classic Editor)
- **Excerpt** — Short description shown on cards
- **Featured Image** — Hero image for the single service page
- **Service Details meta box:**
  - Price (e.g. "From $2,500")
  - Price Note (e.g. "per project")
  - Icon (emoji: 💼, 📊, 💻, etc.)
  - Typical Duration (e.g. "4–6 weeks")
  - Featured service checkbox
  - Features list (dynamic bullet list)
- **Service Category** taxonomy for filtering

### Testimonials (`/wp-admin/edit.php?post_type=testimonials`)

Manage client testimonials. Each testimonial supports:
- **Title** — Descriptive label (e.g. "Jane Doe - Acme Corp")
- **Content** — The quote/testimonial text
- **Featured Image** — Author photo (shown as avatar)
- **Author Details meta box:**
  - Full Name
  - Job Title / Role
  - Company Name
  - Email (private, never displayed)
  - Star Rating (1–5)
  - Related Service (optional link to a service)

---

## Contact Form

### How It Works

1. User fills out the form on the homepage or Contact page
2. JavaScript validates the form client-side (real-time + on submit)
3. Form is submitted via AJAX to WordPress admin-ajax.php
4. PHP validates and sanitizes all data server-side
5. Submission is saved to the `wp_probusiness_contact` custom database table
6. Admin receives an email notification with all details
7. User receives an auto-reply confirmation email
8. Success/error message is displayed to the user

### Viewing Submissions

Go to **Contact Forms** in the WordPress admin sidebar. You can:
- View all submissions in a paginated table
- Filter by status (New / Read / Replied / Spam)
- Update submission status
- Delete submissions

### Anti-Spam Measures

- **Nonce verification** — Prevents CSRF attacks
- **Honeypot field** — Hidden field that bots fill in; if filled, submission is silently dropped
- **Rate limiting** — Maximum 3 submissions per IP per hour (stored as WordPress transients)
- **Server-side validation** — All data sanitized with WordPress functions

---

## WordPress Customizer

Access via **Appearance → Customize → ProBusiness Theme**

### Sections

| Section | Settings |
|---|---|
| Brand Colors | Primary color, Secondary/dark color, Accent color |
| Hero Section | Badge text, headline, subheading, CTA button text, stats (3 numbers + labels), hero image |
| Services Section | Section title and description |
| Why Choose Us | Title, description, feature image |
| Testimonials Section | Title and description |
| Contact Information | Phone, email, address, city, country, business hours, section title/desc |
| Social Media Links | Twitter/X, LinkedIn, Facebook, Instagram, YouTube |
| CTA Section | Title, description, button text (2), nav CTA button text |
| Footer | Logo text, tagline |

---

## SEO Features

The theme includes built-in SEO (disabled automatically if Yoast SEO, Rank Math, or All in One SEO is active):

- **Canonical URLs** — Prevents duplicate content
- **Meta description** — Per post/page or fallback to blog description
- **Open Graph tags** — Facebook/LinkedIn preview cards
- **Twitter Card tags** — Twitter preview cards
- **Schema.org JSON-LD** — Organization/ProfessionalService on all pages, Service schema on service pages, Article schema on blog posts, BreadcrumbList on inner pages
- **SEO Meta Box** — Custom title (60 char) and description (160 char) per post/page/service

---

## Admin Dashboard Widgets

### Recent Contact Submissions

Shows last 8 form submissions with:
- Name and email
- Subject
- Status badge (New/Read/Replied/Spam) with color coding
- Time since submission
- Link to full submissions page

### Site Overview

Shows quick counts for:
- Services
- Testimonials
- Contact form submissions
- Pages
- Blog posts

With quick-action buttons to add new services/testimonials or open the customizer.

---

## Customization

### Adding Custom CSS

Add styles to `style.css` or create a child theme.

### Overriding Colors Programmatically

The theme uses CSS custom properties. You can override in a child theme:
```css
:root {
    --primary-color: #7c3aed;
    --secondary-color: #111827;
    --accent-color: #10b981;
}
```

### Creating a Child Theme

Create a directory `probusiness-child/` with:

```css
/* style.css */
/*
Theme Name: ProBusiness Child
Template: probusiness
*/
@import url('../probusiness/style.css');
```

```php
// functions.php
<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
});
```

---

## Verification Checklist

After setup, verify these features work:

- [ ] Homepage loads with hero, services, testimonials, and contact form sections
- [ ] All 6 sample services display in the services grid
- [ ] Services have titles, descriptions, icons, and prices
- [ ] Testimonials slider shows 6 testimonials with star ratings
- [ ] Slider auto-advances every 5 seconds; prev/next buttons work
- [ ] Mobile hamburger menu toggles navigation (resize to < 768px)
- [ ] Contact form validates required fields client-side
- [ ] Contact form submits successfully and shows green success message
- [ ] New submission appears in Contact Forms admin page
- [ ] Admin receives notification email (check spam folder if needed)
- [ ] User receives auto-reply email
- [ ] Dashboard shows 2 ProBusiness widgets
- [ ] Customizer color changes update the site in real time
- [ ] Services page (`/services/`) shows all services with category filter
- [ ] Single service page shows features list, pricing, and sidebar
- [ ] 404 page displays correctly
- [ ] Page source includes Schema.org JSON-LD data
- [ ] Page source includes Open Graph meta tags
- [ ] Canonical URL tag present in page head

---

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile: iOS Safari 14+, Chrome Android 90+

---

## License

GNU General Public License v2 or later. See [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)
