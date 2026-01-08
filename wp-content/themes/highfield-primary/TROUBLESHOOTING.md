# Troubleshooting Guide

## Blank Pages Issue

### Problem: Pages show as blank/empty

**Solution:**
1. Make sure you've selected the correct template in **Page Attributes > Template** dropdown
2. If you don't see the Template dropdown:
   - Click **Screen Options** (top right of page editor)
   - Make sure "Page Attributes" is checked
   - The Template dropdown should appear in the right sidebar

3. For the Home page:
   - Make sure you've set it as the static front page in **Settings > Reading**
   - Select "A static page" and choose your Home page

### Problem: Template dropdown is empty

**Possible causes:**
- Theme not activated: Go to **Appearance > Themes** and activate "Highfield Primary"
- Cache issue: Clear browser cache or try a different browser
- WordPress version: Make sure you're using WordPress 5.8 or higher

### Problem: Page shows default WordPress styling

**Solution:**
- Make sure the Highfield Primary theme is activated
- Check that you selected the correct template from the dropdown
- Clear any caching plugins

## Template Not Working

### Check Template Selection:
1. Edit the page in WordPress admin
2. Look at the right sidebar for **Page Attributes** box
3. Find **Template** dropdown
4. Select the appropriate template:
   - "About the School" for About page
   - "Academics" for Academics page
   - "Co-Curricular Activities" for Co-Curricular page
   - "Gallery" for Gallery page
   - "Contact Us" for Contact page

### Verify Template Files Exist:
All template files should be in: `wp-content/themes/highfield-primary/`
- `front-page.php` (Home)
- `page-about.php` (About the School)
- `page-academics.php` (Academics)
- `page-co-curricular.php` (Co-Curricular Activities)
- `page-gallery.php` (Gallery)
- `page-contact.php` (Contact Us)

## Navigation Menu Not Showing

1. Go to **Appearance > Menus**
2. Create a menu or edit existing
3. Add pages to the menu
4. Under **Menu Settings**, check "Primary Menu"
5. Click **Save Menu**

## Contact Form Not Working

The contact form sends emails to the WordPress admin email address.

**To check/fix:**
1. Go to **Settings > General**
2. Verify the "Administration Email Address" is correct
3. Test the form - check if email arrives
4. Check spam folder

**If emails don't send:**
- Your hosting/server may need email configuration
- Consider installing a contact form plugin (Contact Form 7, WPForms)
- Or use a third-party service

## Styling Issues

### Colors or fonts not showing correctly:
- Clear browser cache
- Check that theme is activated
- Verify CSS files are loading (check browser developer tools)

### Layout looks broken:
- Make sure all CSS files are present in `assets/css/`
- Check browser console for errors
- Verify WordPress and PHP versions meet requirements

## Still Having Issues?

1. **Check WordPress version**: Should be 5.8 or higher
2. **Check PHP version**: Should be 7.4 or higher
3. **Deactivate other plugins**: Test with plugins deactivated to rule out conflicts
4. **Check browser console**: Press F12 and look for JavaScript errors
5. **Verify file permissions**: Theme files should be readable
