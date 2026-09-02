# 🚀 VJN CMS Publishing System - Quick Start

**Professional news/blog publishing system is ready to use!**

---

## ⚡ 30-Second Setup

### 1. Apply Database Migration (Required!)
```bash
# Navigate to project root and run:
mysql -u your_username -p your_database < database/migrations/001_upgrade_news_schema.sql
```

**This creates tables for:**
- Article categories
- Article tags
- Media library
- Article revisions
- And more!

### 2. Done! Start Publishing

Go to: **`/admin/blog`** → Click **"Create Article"** → Start writing!

---

## 📝 Create Your First Article (5 Minutes)

### Step 1: Go to Article Editor
- Admin Dashboard → News & Articles → **Create Article** button
- OR direct URL: `/admin/blog/editor`

### Step 2: Write Your Article
1. **Title** (required) - Will auto-generate URL slug
2. **Excerpt** - 1-2 sentence summary for cards & social
3. **Featured Image** - Upload or paste URL
4. **Content** - Full article (use rich text toolbar)
5. **Category** - Select one category
6. **Tags** - Check 3-5 relevant tags

### Step 3: Publish
Click **"Publish"** button → Done!

Article now appears on:
- `/news` - News listing page
- `/news/your-article-slug` - Full article page

---

## 🎯 Key Features at a Glance

| Feature | Where | How |
|---------|-------|-----|
| **Rich Text Editor** | Content field | Use toolbar for formatting |
| **Featured Image** | Editor sidebar | Upload or paste image URL |
| **Categories** | Editor sidebar | Dropdown selector |
| **Tags** | Editor sidebar | Checkboxes for selection |
| **Schedule** | Publication panel | "Schedule for Later" button |
| **Draft** | Publication panel | "Save Draft" button |
| **Preview** | Content area | "Preview" button |
| **SEO Settings** | Sidebar (collapsed) | Click to expand |
| **Social Settings** | Sidebar (collapsed) | Click to expand |

---

## 📋 Article Field Guide

### Title
- **What:** Article headline
- **Length:** 50-70 characters (auto-generates URL)
- **Example:** "Youth Entrepreneurship Program Launches in Gisenyi"

### Slug
- **What:** URL-safe identifier
- **Appears in:** `/news/your-slug`
- **Auto-generated:** From title, but editable
- **Example:** `youth-entrepreneurship-program-launches-gisenyi`

### Excerpt
- **What:** 1-2 sentence summary
- **Used in:** News listing cards, social media, search results
- **NOT:** Just first paragraph - write a unique summary
- **Example:** "VJN launches new entrepreneurship training program in Gisenyi with seed capital grants for young business owners."

### Featured Image
- **What:** Large hero image at top of article
- **Used in:** Article page, news listings, social sharing
- **Size:** Recommended 1200x630px (or similar ratio)
- **Required:** No, but highly recommended

### Content
- **What:** Full article body
- **Tools:** Rich text editor with formatting, images, lists, etc.
- **Formatting:** Use H2/H3 for sections, keep paragraphs short
- **Images:** Can insert inline with captions
- **Required:** Yes

### Category
- **What:** Primary category for article
- **Options:** 11 predefined categories
- **Required:** No, but recommended
- **Example:** Education, Sports, Economic Empowerment, etc.

### Tags
- **What:** Additional topic labels
- **Use:** 3-5 tags per article
- **Example:** Youth, Rwanda, Skills Development, Entrepreneurship

### SEO Title
- **What:** Custom search result title
- **Length:** Under 60 characters
- **Leave blank:** Uses article title
- **Example:** "Youth Entrepreneurship Programs in Rwanda - VJN"

### SEO Description
- **What:** Search result snippet
- **Length:** 150-160 characters
- **Leave blank:** Uses excerpt
- **Example:** "Launch your business with VJN's entrepreneurship training, mentoring, and seed capital support..."

### Social Title
- **What:** Title for social media posts
- **Different from:** SEO title (more casual tone)
- **Leave blank:** Uses article title
- **Example:** "These young entrepreneurs are changing Rwanda's economy 🚀"

### Social Description
- **What:** Text for social media posts
- **Leave blank:** Uses excerpt
- **Example:** "Meet the VJN alumni building thriving businesses in their communities"

---

## 🎬 Publishing Options

### Publish Immediately
1. Fill in article
2. Click **"Publish"** button
3. Article goes LIVE right now!

### Save as Draft
1. Fill in article (can be incomplete)
2. Click **"Save Draft"** button
3. Article stays private - only you can see it
4. Finish writing later

### Schedule for Later
1. Fill in article
2. Click **"Schedule for Later"** button
3. Pick date and time
4. Article auto-publishes at that exact time!
5. You can edit scheduled articles

### Archive Published Article
1. Go to `/admin/blog`
2. Find article
3. Click actions menu → **Archive**
4. Article hidden from public (not deleted)

---

## 🔍 SEO Checklist (Before Publishing)

- [ ] SEO Title is 50-60 characters (or auto)
- [ ] Meta Description is 150-160 characters (or auto)
- [ ] Title includes main keyword
- [ ] Excerpt is compelling & unique
- [ ] Featured image has alt text
- [ ] Content has H2/H3 headings
- [ ] Article has 300+ words
- [ ] Links are descriptive (not "click here")

---

## 📱 What Readers See

### On News Listing (`/news`)
- Featured image
- Category badge
- Article title
- Excerpt (your 1-2 sentence summary)
- Author name
- Publish date
- "Read Article" button

### On Article Page (`/news/your-slug`)
- Breadcrumb navigation
- Category badge
- Title
- Author, date, reading time
- Featured image with caption
- Full article content
- Tags
- Social share buttons
- Related articles sidebar
- Newsletter signup

---

## ⚙️ Admin Dashboard

### Access
- Go to: `/admin/blog`
- Shows all articles by status

### Quick Stats
- Published articles count
- Draft articles count
- Scheduled articles count
- Total readership views

### Article List
- Search articles
- Filter by status (Published, Draft, Scheduled)
- View counts
- Quick actions (Edit, View, Change Status, Delete)

### Actions Menu
- **Edit** - Modify article
- **View** - See public article
- **Publish** - Make it live
- **Draft** - Unpublish it
- **Archive** - Hide from public
- **Delete** - Permanently remove (ask first!)

---

## 🎨 Content Tips

### Writing for Web
- ✅ Use short paragraphs (2-3 sentences max)
- ✅ Start with key info (inverted pyramid)
- ✅ Use headings to break up content
- ✅ Include quotes/testimonials
- ✅ Add images with captions
- ✅ Use bullet lists for steps/points
- ❌ Don't use all caps
- ❌ Don't write long dense paragraphs

### SEO Tips
- ✅ Put main keyword in title
- ✅ Use keywords naturally in text
- ✅ Link to relevant pages
- ✅ Use descriptive headings (H2, H3)
- ✅ Add image alt text
- ✅ Make meta description compelling
- ❌ Don't keyword stuff
- ❌ Don't use hidden text

### Social Media
- ✅ Make social title catchy
- ✅ Add emoji for personality
- ✅ Use interesting image
- ✅ Write benefit-focused description
- ✅ Include call-to-action
- ❌ Don't use clickbait
- ❌ Don't be spammy

---

## 🐛 Troubleshooting

### Rich Text Editor Not Showing
- **Fix:** Clear browser cache and refresh
- **Fix:** Disable ad blockers (may block CDN)
- **Check:** Browser console for errors (F12)

### Article Not Appearing on Site
- **Check:** Status is "Published" (not Draft)
- **Check:** Visibility is set to "Public"
- **Check:** Publish date is not in future
- **Check:** Clear page cache if using caching plugin

### Featured Image Not Showing
- **Verify:** Image URL is correct and accessible
- **Check:** Image file format (JPG, PNG, WebP, GIF)
- **Try:** Different image or re-upload
- **Add:** Alt text for accessibility

### Slug Conflict Error
- **Cause:** Article with same slug already exists
- **Fix:** Edit slug to make it unique
- **Example:** `article-title-2` instead of `article-title`

### Can't Find Article in Draft List
- **Check:** Status filter - select "Drafts" tab
- **Search:** Use search box to find by title
- **Check:** Are you logged in as same user?

---

## 📊 Checking Article Performance

### View Count
- Goes up each time someone views article
- Shown in admin dashboard
- Shows popularity

### Word Count & Reading Time
- Auto-calculated from content
- Shows in admin dashboard
- Helps readers know time commitment

### Comments/Engagement
- Planned for future feature
- Currently not implemented

---

## 🔗 Important Links

- **Admin Dashboard:** `/admin/blog`
- **Create Article:** `/admin/blog/editor`
- **Public News Listing:** `/news`
- **Documentation:** `/docs/CMS_PUBLISHING_GUIDE.md`
- **Database Backup:** Regular backups recommended

---

## 📞 Common Questions

**Q: Can I schedule articles?**
A: Yes! Click "Schedule for Later" and pick date/time.

**Q: Can I save without publishing?**
A: Yes! Click "Save Draft" to keep article private.

**Q: Can I edit after publishing?**
A: Yes! Changes save to published article immediately.

**Q: What if I want to hide an article?**
A: Click "Archive" - keeps it in database but hidden from public.

**Q: Can I delete an article?**
A: Yes, but it's permanent. Archive first if unsure.

**Q: How many images can I add?**
A: Unlimited! Add featured image + as many inline images as needed.

**Q: Can I have multiple authors?**
A: Yes! Select author from dropdown when creating article.

**Q: Does it auto-save?**
A: Yes! TinyMCE auto-saves content periodically to prevent data loss.

**Q: Can I change the URL after publishing?**
A: Yes, but old links will break. Best to finalize slug before publishing.

---

## 🎉 You're Ready!

1. ✅ Database migration complete
2. ✅ Files in place
3. ✅ Ready to publish articles

**Go to `/admin/blog` and create your first article!**

---

**Questions?** Check `/docs/CMS_PUBLISHING_GUIDE.md` for comprehensive documentation.

**Last Updated:** August 26, 2026
**Version:** 2.0 Professional CMS Edition
