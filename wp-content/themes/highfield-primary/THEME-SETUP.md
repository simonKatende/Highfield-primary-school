# Highfield Primary Theme - Setup Instructions

## Theme Activation

1. Go to **Appearance > Themes** in WordPress admin
2. Find "Highfield Primary" theme
3. Click **Activate**

## How WordPress Templates Work

WordPress uses a template hierarchy to determine which template file to use:

- **`front-page.php`**: Automatically used when you set a page as the static front page in Settings > Reading
- **Custom Page Templates**: Templates with `Template Name:` header appear in the **Page Attributes > Template** dropdown when editing a page
- **Default**: If no template is selected, WordPress uses `page.php` (or `index.php` as fallback)

**Why you might see blank pages:**
- If you don't select a template, WordPress tries to use the page content (which is empty)
- The custom templates provide all the page structure and content
- You MUST select the template from the dropdown for each page (except Home, which uses front-page.php automatically)

## Page Setup

Create the following pages in **Pages > Add New**:

### Step-by-Step Instructions:

1. **Home Page**
   - Go to **Pages > Add New**
   - Title: "Home" (or "Highfield Primary School")
   - **Leave the content area EMPTY** (the template will provide all content)
   - Click **Publish**
   - **Important**: After creating, go to **Settings > Reading**
     - Select "A static page"
     - Choose "Home" as your Homepage
     - This makes WordPress use `front-page.php` template

2. **About the School**
   - Go to **Pages > Add New**
   - Title: "About the School"
   - In the **Page Attributes** box (right sidebar), find **Template** dropdown
   - Select **"About the School"** from the template list
   - You can add content in the editor for "School Background" section (optional - template has placeholders)
   - Click **Publish**

3. **Academics**
   - Go to **Pages > Add New**
   - Title: "Academics"
   - In **Page Attributes > Template**, select **"Academics"**
   - Leave content empty (template provides all content)
   - Click **Publish**

4. **Co-Curricular Activities**
   - Go to **Pages > Add New**
   - Title: "Co-Curricular Activities"
   - In **Page Attributes > Template**, select **"Co-Curricular Activities"**
   - Leave content empty
   - Click **Publish**

5. **Gallery**
   - Go to **Pages > Add New**
   - Title: "Gallery"
   - In **Page Attributes > Template**, select **"Gallery"**
   - Leave content empty
   - Click **Publish**

6. **Contact Us**
   - Go to **Pages > Add New**
   - Title: "Contact Us"
   - In **Page Attributes > Template**, select **"Contact Us"**
   - Leave content empty
   - Click **Publish**

### Important Notes:

- **Template Selection**: You MUST select the template from the **Page Attributes** box in the right sidebar when editing each page
- **If you don't see the Template dropdown**: Make sure you're in the page editor (not post editor) and check the **Screen Options** (top right) to ensure "Page Attributes" is enabled
- **Home Page**: The Home page template (`front-page.php`) is automatically used when you set a page as the static front page in Settings > Reading
- **Empty Content**: Most pages can have empty content - the templates provide all the structure. Only "About the School" might need content for the "School Background" section

## Navigation Menu Setup

1. Go to **Appearance > Menus**
2. Create a new menu (or edit existing)
3. Name it "Primary Menu" (or any name)
4. Add the following pages to the menu in this order:
   - Home
   - About the School
   - Academics
   - Co-Curricular Activities
   - Gallery
   - Contact Us
5. Check "Primary Menu" under "Menu Settings" at the bottom
6. Click **Save Menu**

## Site Settings

1. Go to **Settings > General**
   - Site Title: "Highfield Primary School"
   - Tagline: (optional description)

2. Go to **Settings > Reading**
   - Choose "A static page"
   - Homepage: Select "Home" page
   - Posts page: Leave as default or create a separate page

## Logo Setup (Optional)

1. Go to **Appearance > Customize** (or **Appearance > Customize > Site Identity**)
2. In the left sidebar, click **Site Identity**
3. You should now see **Logo** section with "Select Logo" button
4. Click **Select Logo** and upload your school logo image
5. Adjust the logo size if needed (recommended: max height 80px, width flexible)
6. Click **Publish** to save
7. The logo will appear in the header instead of the text site title

**Note:** If you don't see the "Select Logo" option:
- Make sure the Highfield Primary theme is activated
- Refresh the Customizer page
- The logo option should appear after the theme support is added (which is now included)

## Content Placeholders to Replace

After setup, replace these placeholders with actual content:

1. **School Photos** (Gallery page and various pages)
   - Replace placeholder divs with actual images
   - Upload images via Media Library
   - Use featured images or insert directly into pages

2. **UNEB Centre Number** (Academics page)
   - Find the text: `[UNEB Centre Number: To be provided]`
   - Replace with actual centre number

3. **Physical Address & Phone Numbers** (Contact page)
   - Find: `[Address: To be provided]`
   - Find: `[Phone: To be provided]`
   - Replace with actual information

4. **School Background Paragraph** (About page)
   - Add approved paragraph content in the page editor

5. **Google Map** (Contact page - optional)
   - Replace map placeholder div with Google Maps embed code
   - Or leave as placeholder if not needed

## Contact Form

The contact form is built-in and functional. It will send emails to the WordPress admin email address set in **Settings > General**.

To customize email settings or use a contact form plugin:
- Install Contact Form 7 plugin (optional)
- Or customize the form handler in `inc/template-hooks.php`

## Color Customization (Optional)

The theme uses the exact brand colors specified. If you need to adjust them:
- Edit CSS variables in `assets/css/main.css`
- Variables are defined at the top in `:root` section

## Testing Checklist

- [ ] All 6 pages are created and accessible
- [ ] Navigation menu is set up and working
- [ ] Home page is set as front page
- [ ] Theme is activated
- [ ] Logo is uploaded (if available)
- [ ] Contact form is tested
- [ ] All pages display correctly on desktop
- [ ] All pages display correctly on mobile
- [ ] Placeholders are identified and ready to replace

## Notes

- The theme follows strict institutional design specifications
- No sliders or animations are included (as per spec)
- All styling is desktop-first, mobile-responsive
- Brand colors: Blue primary (#1e3a8a), Red accent (#dc2626), Gold accent (#f59e0b)
- Typography: Merriweather (headings), Open Sans (body)
