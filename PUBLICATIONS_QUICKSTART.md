# Publications Module - Quick Start

**Professional document library and publications system for VJN**

---

## ⚡ 60-Second Setup

### 1. Apply Database Migration (REQUIRED)
```bash
mysql -u root -p vjn_database < database/migrations/002_create_publications_module.sql
```

### 2. Create Upload Directory
```bash
mkdir -p public/uploads/publications
```

### 3. Done! Start Publishing

Go to: **`/admin/publications`** → Click **"New Publication"**

---

## 📝 Create Your First Publication (3 Minutes)

### Step 1: Open Editor
- Admin Dashboard → Publications → **New Publication**
- OR direct: `/admin/publications/editor`

### Step 2: Fill In Information
1. **Title** (required) - Will auto-generate URL slug
2. **Description** - Short 1-2 sentence summary
3. **Full Description** - Complete document details
4. **Publication Type** (required) - Choose from 21 types
5. **Publication Date** (required) - When document was published
6. **Document File** (required) - Upload PDF, Word, Excel, etc.
7. **Cover Image** (optional) - Thumbnail image
8. **Program** (optional) - Associated program
9. **Author** (optional) - Who wrote/published it
10. **Metadata** - Reference number, version, etc.

### Step 3: Publish
Click **"Publish"** → Publication goes live!

---

## 🎯 Publication Types (Choose One)

Annual Report • Project Report • Research • Policy • Strategy • Manual • Guideline • Training Material • Study • Assessment • Evaluation • Press Release • Announcement • Call for Applications • Call for Proposals • Procurement Notice • Newsletter • Brochure • Factsheet • Event Document • Other

---

## 🔑 Key Fields

### Title
- **What:** Publication name
- **Required:** Yes
- **Example:** "Annual Report 2025"

### Short Description
- **What:** 1-2 sentence summary
- **Used In:** Listings, previews, search
- **Example:** "VJN's annual report documenting 2025 achievements across all programs."

### Publication Date
- **What:** Date document was/will be published
- **Required:** Yes
- **Format:** YYYY-MM-DD

### Document Type
- **What:** Category of publication
- **Required:** Yes
- **Choose From:** 21 predefined types

### Document File
- **What:** The actual file (PDF, Word, etc.)
- **Required:** Yes (for publication)
- **Formats:** PDF, DOCX, XLSX, PPTX, ZIP, Images
- **Size Limit:** 50MB

### Publication Type
- **What:** Document classification
- **Required:** Yes
- **Used For:** Filtering and organization

### Program
- **What:** Related VJN program
- **Optional:** Yes
- **Examples:** Education, Health, Economic Empowerment

### Author/Organization
- **What:** Who created the document
- **Default:** Current user name
- **Example:** "VJN Education Team"

### Reference Number
- **What:** Official document ID
- **Optional:** Yes
- **Example:** "VJN-2026-001"

### Version
- **What:** Document version
- **Default:** 1.0
- **Example:** "1.0", "2.1", "Rev A"

---

## 📋 Publishing Options

### Save as Draft
- Publication stays private
- Only visible to admin
- Can edit anytime
- Perfect for work-in-progress

### Publish Immediately
- Goes live right now
- Appears on public site
- Searchable and downloadable

### Schedule (Future Enhancement)
- Publish at specific date/time
- Server auto-publishes at time
- Stays private until scheduled time

---

## 🔐 Security

✅ **Files are validated:**
- Virus scanning ready
- Executable files blocked (.php, .exe, etc.)
- Size limits enforced
- MIME type checked
- Stored safely outside web root

✅ **Downloads are tracked:**
- Counter increments
- IP recorded (for analytics)
- Access validated
- Path traversal prevented

---

## 📊 What Readers See

### On Publications Listing (`/publications`)
- Document type badge
- Title
- Short description
- Cover image
- Publication year
- File size
- "Access" button

### On Publication Detail (`/publications/your-slug`)
- Full title and metadata
- Cover image/placeholder
- Document type
- Publication date
- Author/organization
- Program association
- Version and reference
- File size and type
- Full description
- Download button
- Related documents
- Social share buttons
- Tags

---

## 🎨 Professional Features

✅ **Search:** Find publications by title, description, author
✅ **Filtering:** By type, year, program
✅ **Featured:** Mark important documents as featured
✅ **SEO:** Optimize title and description for search
✅ **Metadata:** Track reference number, version, author
✅ **Statistics:** Monitor downloads
✅ **Tags:** Organize with flexible tagging
✅ **Mobile:** Fully responsive design

---

## 🖼️ Document Types

| Type | Use For |
|------|---------|
| Annual Report | Yearly organizational reports |
| Project Report | Project-specific findings |
| Research | Studies and data analysis |
| Policy | Organizational policies |
| Strategy | Strategic plans |
| Manual | How-to guides |
| Guideline | Best practices |
| Training Material | Educational content |
| Study | Research studies |
| Assessment | Program evaluations |
| Evaluation | Impact assessment |
| Press Release | News and announcements |
| Announcement | Official notices |
| Call for Applications | Recruitment announcements |
| Call for Proposals | Partner opportunities |
| Procurement Notice | Vendor notices |
| Newsletter | Regular updates |
| Brochure | Marketing materials |
| Factsheet | Quick facts |
| Event Document | Event-related files |
| Other | Miscellaneous |

---

## 📁 File Types Accepted

✅ **PDF** - Portable Document Format (preferred)
✅ **DOCX** - Microsoft Word
✅ **XLSX** - Microsoft Excel
✅ **PPTX** - Microsoft PowerPoint
✅ **ZIP** - Compressed archives
✅ **Images** - JPEG, PNG, GIF, WebP

❌ **NOT Allowed:** PHP, EXE, SH, BAT, COM, ASP, etc. (security)

---

## 🔍 Admin Dashboard Features

**View All Publications:**
- All statuses at a glance
- Search by title or reference
- Filter by publication status
- Quick statistics

**Quick Actions:**
- Edit publication
- View on website
- Change status
- Download
- Archive
- Delete

**Statistics:**
- Published count
- Draft count
- Total downloads

---

## 📱 Mobile Experience

✅ Fully responsive design
✅ Touch-friendly buttons
✅ Single-column layout
✅ Easy download on phone
✅ Fast load times

---

## ⚙️ Metadata You Can Add

- **Publication Type** - Choose from 21 types
- **Program** - Associated VJN program
- **Project** - Specific project
- **Author** - Document creator
- **Version** - Document version
- **Reference Number** - Official ID
- **Publication Date** - Release date
- **Language** - English or French
- **Tags** - Custom labels

---

## 🎯 Best Practices

### Naming
- ✅ Clear, descriptive titles
- ✅ Include year for reports
- ✅ Use proper capitalization
- ❌ Avoid generic names like "Document.pdf"

### Descriptions
- ✅ Write unique summaries
- ✅ Include key findings
- ✅ Mention target audience
- ❌ Don't just repeat title

### Organization
- ✅ Choose correct type
- ✅ Assign to program if applicable
- ✅ Tag consistently
- ✅ Use reference numbers
- ❌ Don't mix multiple documents into one

### Files
- ✅ Use PDF for final documents
- ✅ Ensure proper formatting
- ✅ Check file size before upload
- ✅ Use clean filenames
- ❌ Don't upload untested files

---

## 🔗 Important URLs

- **Admin Dashboard:** `/admin/publications`
- **Create Publication:** `/admin/publications/editor`
- **Public Listing:** `/publications`
- **Download Handler:** `/download-publication/{id}`

---

## 🐛 Troubleshooting

### File Won't Upload
- Check file size (max 50MB)
- Verify file type is allowed
- Ensure upload directory exists
- Try different file format

### Publication Not Appearing
- Check status is "Published"
- Verify visibility is "Public"
- Check publication date isn't in future
- Clear browser cache

### Download Not Working
- Verify file still exists
- Check publication is public
- Try different browser
- Check browser download settings

### Search Not Finding
- Try fewer keywords
- Check for typos
- Verify publication is published
- Try searching by author instead

---

## 📞 Support

For issues or questions:
1. Check `/admin/publications` dashboard
2. Verify publication status (Published)
3. Test in different browser
4. Check server error logs

---

## 🎉 You're Ready!

1. ✅ Database migration complete
2. ✅ Upload directory created
3. ✅ Ready to publish

**Go to `/admin/publications` and create your first publication!**

---

**Last Updated:** August 26, 2026
**Status:** Production Ready
**Module Version:** 1.0
