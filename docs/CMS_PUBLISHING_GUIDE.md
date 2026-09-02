# VJN Professional CMS Publishing Guide

## Overview

The VJN News & Articles system has been upgraded to a professional, enterprise-grade content management system for publishing articles, news, and blog posts.

## ✨ NEW FEATURES

### 1. **Professional Two-Column Editor**
- **Desktop layout**: Main editor on left, publishing controls on right (sticky)
- **Responsive design**: Adapts to tablets and mobile
- **Fast and intuitive**: One-click publishing and scheduling
- **No page reloads**: Quick-save and autosave capabilities

### 2. **Rich Text WYSIWYG Editor**
- **Powered by TinyMCE 6**
- **Support for:**
  - Headings (H2, H3)
  - Text formatting (bold, italic, underline, strikethrough)
  - Lists (ordered, unordered)
  - Links and images
  - Blockquotes
  - Horizontal separators
  - Code blocks
  - Embeds (YouTube, Vimeo, etc.)
  - Tables
  - Alignment and indentation

### 3. **Featured Image Management**
- Upload or link featured image
- Set alt text for accessibility
- Add image caption
- Preview in editor
- Used in listings, homepage, and social sharing

### 4. **Article Metadata**
- **URL Slug**: Auto-generated from title, editable
- **Word Count**: Calculated automatically
- **Reading Time**: Auto-calculated (200 words/minute)
- **View Count**: Tracked for popular content

### 5. **Publication Control**
- **Save Draft**: Keep article private while writing
- **Publish Immediately**: Go live to public
- **Schedule for Later**: Publish automatically at specific date/time
- **Archive**: Hide published articles (not deleted)
- **Status Indicators**: Clear visual feedback

### 6. **Categories & Tags**
- **11 Default Categories:**
  - Youth
  - Education
  - Sports
  - Culture & Arts
  - Economic Empowerment
  - Peacebuilding
  - Health
  - VTC
  - Community
  - Events
  - Organizational News

- **Tagging System:**
  - Create/manage tags
  - Multiple tags per article
  - Tag-based filtering and navigation
  - Searchable tag suggestions

### 7. **SEO & Social Settings**
- **SEO Title**: Customize search result title
- **Meta Description**: Control search snippets (150-160 chars)
- **Canonical URL**: Prevent duplicate content
- **Open Graph Tags**: Control social sharing appearance
- **Twitter Card**: Optimize for Twitter sharing
- **SEO Preview**: See how article appears in Google search

### 8. **Social Sharing Optimization**
- **Custom Social Title**: Override title for social
- **Social Description**: Customize sharing text
- **Social Image**: Different image for social posts
- **Auto-defaults**: Uses title, excerpt, featured image
- **Pre-filled OG tags**: Generated automatically

### 9. **Article Preview**
- Secure preview (unpublished articles don't go public)
- View exactly as visitors will see it
- Test formatting before publishing
- Preview on all devices

### 10. **Scheduled Publishing**
- **Date & Time Selection**
- **Timezone Support**
- **Automatic Publication**
- **Server-side Enforcement** (not just JavaScript)
- **Scheduled articles stay private** until publish time

### 11. **Author Management**
- Select author from registered CMS users
- Default to current user
- Display author name on article
- Author bio/profile support

### 12. **Featured Articles**
- Mark articles for homepage featured section
- Only one featured article at a time
- Automatic conflict handling
- Visual badge in admin

### 13. **Article Statistics**
- View count tracking
- Word count display
- Reading time calculation
- Creation/update dates
- Publication history

### 14. **Professional Admin Dashboard**
- **KPI Summary Cards:**
  - Published articles count
  - Draft articles count
  - Scheduled articles count
  - Total views across all articles

- **Quick Filters:**
  - Filter by status (All, Published, Drafts, Scheduled)
  - Filter by category
  - Search by title, author, excerpt
  - Pagination

- **Article Management:**
  - Quick status changes
  - Inline preview
  - Bulk actions coming soon
  - Export functionality available

## 🚀 GETTING STARTED

### Create Your First Article

1. **Go to Admin → News & Articles**
2. **Click "Create Article"** button
3. **Fill in the fields:**
   - Title (required)
   - Excerpt (recommended)
   - Featured image (recommended)
   - Content (required)
   - Category (optional)
   - Tags (optional)

4. **Configure:**
   - Author (auto-filled)
   - SEO settings
   - Social sharing settings

5. **Publish:**
   - Click "Publish" to go live immediately
   - Click "Save Draft" to keep private
   - Click "Schedule" to publish later

### Edit an Article

1. **Go to Admin → News & Articles**
2. **Find article and click "Edit"**
3. **Make changes**
4. **Click "Save Draft" to save changes (stays same status)**
5. **Click "Publish" to make changes live**
6. **Click "Schedule" to schedule for future**

### Best Practices for Article Creation

#### **Title**
- ✅ Specific and compelling (50-70 chars)
- ✅ Include key topics
- ✅ Natural wording
- ❌ Avoid all caps
- ❌ Avoid misleading headlines

**Example:**
```
Youth Entrepreneurship Program Launches in Gisenyi
```

#### **URL Slug**
- ✅ Auto-generated from title
- ✅ Edit for better URLs
- ✅ Lowercase, hyphenated
- ❌ Avoid changing slugs after publishing (use redirects)

**Example:**
```
youth-entrepreneurship-program-launches-gisenyi
```

#### **Excerpt**
- ✅ 1-2 sentences max
- ✅ Standalone summary (doesn't reference article text)
- ✅ Used in listings and social sharing
- ❌ Not just first paragraph

**Example:**
```
VJN launches new entrepreneurship training program in Gisenyi with seed capital grants for young business owners.
```

#### **Featured Image**
- ✅ 1200x630px or similar aspect ratio
- ✅ High quality, clear image
- ✅ Relevant to article topic
- ✅ Add alt text for accessibility

**Example Alt Text:**
```
Group of young entrepreneurs at VJN business training workshop in Gisenyi
```

#### **Content**
- ✅ Use H2/H3 for sections
- ✅ Break into short paragraphs
- ✅ Bold important concepts
- ✅ Use lists for steps/points
- ✅ Use blockquotes for testimonials
- ✅ Add images to break up text
- ❌ Avoid long paragraphs (max 100 words each)
- ❌ Avoid link spam

**Good Structure:**
```
H2: Introduction
   - Brief overview
   - Why it matters

H2: Program Details
   - What's included
   - Who can apply
   - Timeline

H2: Success Stories
   - Student testimonials
   - Impact numbers

H2: How to Apply
   - Step-by-step guide
   - Important dates
   - Contact info
```

#### **SEO Title & Description**
- ✅ SEO Title: 50-60 chars, include keywords
- ✅ Meta Description: 150-160 chars, benefit-focused
- ✅ Each unique per article
- ❌ Keyword stuffing
- ❌ Duplicate descriptions

**Example:**
```
Title: Youth Entrepreneurship Programs in Rwanda - VJN
Description: Launch your business with VJN's entrepreneurship training, mentoring, and seed capital support for young entrepreneurs in Gisenyi.
```

#### **Social Sharing**
- ✅ Custom social title (more casual than SEO title)
- ✅ Compelling social description
- ✅ Same featured image
- ✅ Different image for different platforms if needed

**Example:**
```
Social Title: These young entrepreneurs are changing Rwanda's economy
Social Description: Meet the VJN alumni building thriving businesses in their communities 🚀
```

#### **Categories & Tags**
- ✅ One primary category only
- ✅ 3-5 relevant tags
- ✅ Use existing tags when possible
- ✅ Create tags for new topics only

**Example:**
```
Category: Economic Empowerment
Tags: Youth, Rwanda, Skills Development, Entrepreneurship, Business
```

#### **Featured Article**
- ✅ Reserve for top news/impact stories
- ✅ Check before marking (only one at a time)
- ✅ Rotate monthly for freshness
- ❌ Don't mark every article as featured

## 📅 Publishing Calendar

### Best Times to Publish
- **Tuesday-Thursday**: 9:00 AM - 2:00 PM
- **Avoid**: Weekends, late evenings
- **Plan ahead**: Use scheduling feature

### Content Calendar Example
```
Week 1: Program update
Week 2: Student success story
Week 3: Event announcement
Week 4: Impact numbers/report
```

## 🔍 Checking Your Published Article

1. **Click "View" button in article actions**
2. **Verify appearance:**
   - Title displays correctly
   - Featured image appears
   - Content formatting intact
   - Links work
   - No spelling/grammar errors

3. **Test on mobile** (responsive design)
4. **Share on social media** using share buttons
5. **Monitor views** in admin dashboard

## 📊 Understanding Article Statistics

- **Published**: Article is live and visible
- **Draft**: Article saved but not public
- **Scheduled**: Article will auto-publish at set time
- **Archived**: Article removed from public view but not deleted
- **Views**: Total times article was visited
- **Word Count**: Automatic calculation
- **Reading Time**: Minutes (based on 200 words/min)

## ⚠️ Important Notes

### Database Schema Updates
If you're upgrading from an older version, run the migration:
```bash
mysql -u root -p vjn_database < database/migrations/001_upgrade_news_schema.sql
```

### Backing Up Articles
- Regular database backups recommended
- Export articles before major updates
- Keep revision history (automatic)

### Article Redirects
If changing a published article's slug, implement 301 redirects:
```
Old: /news/old-slug → New: /news/new-slug
```

### Security Considerations
- Only editors can create/modify articles
- HTML sanitization prevents XSS
- SQL prepared statements prevent injection
- File uploads validated (images only)

## 🛠️ Troubleshooting

### TinyMCE Not Loading
- Check browser console for errors
- Clear browser cache
- Disable ad blockers (may block CDN)
- Check internet connectivity

### Article Not Appearing
- Check publication status (must be "Published")
- Check visibility setting (must be "public")
- Check publish date (not in future)
- Clear page cache if using caching

### Featured Image Not Showing
- Verify image URL is correct
- Check image file exists and is accessible
- Ensure alt text is filled
- Try re-uploading image

### Slug Conflicts
- System auto-appends timestamp if slug exists
- Edit slug to make unique
- No duplicate slugs allowed

## 📞 Support

For issues or questions:
1. Check this guide
2. Review database schema
3. Check browser console for JS errors
4. Review server error logs
5. Contact development team

---

**Last Updated:** August 2026
**Version:** 2.0 - Professional CMS Edition
