# ITNW Woodbine — User Manual

A short guide for editing the **Our Work — Case Study** page. No coding required — everything below is done from the WordPress admin dashboard.

> **Tip:** after making any change, click the blue **Update** button (top right) to save, then open the page in a new tab to see your changes.

---

## 1. How to open the page for editing

1. Log in to WordPress admin (`your-site.com/wp-admin`).
2. In the left menu, click **Pages**.
3. Click the **Our Work** page (the one using the "Our Work — Case Study" template).
4. Scroll down past the title to the **"Our Work — Case Study"** fields box. This is where all the page content lives.

---

## 2. Editing the page content (ACF fields)

The page content is split into clearly labelled fields. Here is what each one controls.

### Hero section (top of the page)

| Field | What it controls |
|-------|------------------|
| **Hero Logo** | The brand logo shown inside the white card (e.g. the Woodbine logo). |
| **Hero Title** | The large headline (e.g. "A Legacy Reinvented"). |
| **Hero Image** | The main background artwork (the horse/jockey image). |
| **Quote Text** | The testimonial paragraph. |
| **Quote Author** | The name of the person quoted (e.g. "Andrew Fuss"). |
| **Quote Role** | Their job title (e.g. "Senior Marketing Manager"). |
| **Quote Avatar** | The small round photo of the person quoted. |

### The Challenge section (lower part of the page)

| Field | What it controls |
|-------|------------------|
| **Challenge Heading** | The section title. The **last word turns red automatically** (e.g. "The **Challenge**"). |
| **Challenge Body** | The paragraph(s) of body text in this section. |
| **Mockup 1–4** | The four website screenshots shown in the grey panel. |

---

## 3. How to change text

1. Click into the text field (e.g. **Hero Title**).
2. Delete the old text, type the new text.
3. Click **Update** (top right).

**Note on the Challenge Heading:** the page automatically colours the **last word** red. So "The Challenge" shows "Challenge" in red. If you type "Our Big Goal", then "Goal" will be red. Keep this in mind when wording the heading.

---

## 4. How to change an image

1. Find the image field (e.g. **Hero Image** or **Mockup 1**).
2. If an image is already there, click **Remove** (or the small ✕), then click **Add Image**.
3. Either:
   - **Upload** a new image from your computer, or
   - Pick one from the **Media Library**.
4. Click **Select**, then **Update**.

**Image tips:**
- Use the same shape/proportion as the existing image so the layout stays neat.
- For the hero artwork, keep using a **WebP** (or PNG with transparency) file so the background stripes show correctly.
- Large photo files slow the page down — keep images reasonably sized (ideally under ~300 KB each).

---

## 5. How to edit the navigation menu

The top menu (Work, Capabilities, Insights, Contact) is editable separately:

1. In the left admin menu, go to **Appearance → Menus**.
2. Select the **Primary** menu (top of the page) if it isn't already showing.
3. To **change a link's text or address**: click the small arrow on the right of a menu item to expand it, edit the **Navigation Label** (the text shown) and the **URL**.
4. To **add an item**: use the **Custom Links** box on the left — enter a URL and link text, click **Add to Menu**, then drag it into position.
5. To make an item a **dropdown sub-item** (like the items under "Capabilities"): drag it slightly to the **right** underneath its parent so it becomes indented.
6. Click **Save Menu**.

> The red **Contact** button is styled that way because it has the CSS class `cta`. Don't remove that class, or it will look like a normal link. (To set it: expand the Contact item → "CSS Classes" field → `cta`. If you don't see that field, enable it under **Screen Options** at the top of the Menus page.)

---

## 6. Frequently asked

**The page looks broken / unstyled after moving the site.**
The stylesheet may not be compiled. Ask your developer to run the theme build step (`npm run build`).

**I changed a field but nothing changed on the page.**
Make sure you clicked **Update**, then refresh the page (hold Shift and click reload to bypass the cache).

**The fields box ("Our Work — Case Study") isn't showing.**
Make sure the page is using the **"Our Work — Case Study"** template (right-hand sidebar → **Page Attributes → Template**), and that the **Advanced Custom Fields** plugin is active.

---

*For technical/deployment details, see README.md.*
