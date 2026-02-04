# PDF Merge Demo (Ghostscript vs qpdf)

## Purpose of This Demo

This demo is created to **visually and technically explain** why the current PDF processing flow based on **Ghostscript** causes unpredictable PDF size growth, version downgrade, and regeneration issues — and why **qpdf** is a safer, future‑proof alternative.

It is intended for:
- Tech Leads
- Architects
- Product / Platform Owners
- CEO / Leadership (high‑level understanding)

---

## High-Level Comparison

| Aspect | Ghostscript | qpdf |
|------|------------|------|
| PDF handling | Full regeneration | Incremental append |
| PDF version | Forced (e.g. 1.4) | Preserved (1.0 → 2.0+) |
| Image handling | Re-encoded | Untouched |
| Font handling | Re-embedded | Untouched |
| File size | Can increase 2x–4x | Grows only by appended pages |
| Reliability | Sensitive to flags & versions | Very stable |
| Best use case | Rendering / printing | Merging / appending |

---

## Folder Structure

```
pdf-demo/
│
├── index.php
├── ghostscript_merge.php
├── qpdf_merge.php
├── uploads/
│   └── (generated PDFs)
```

---

## Prerequisites

### 1. PHP
- PHP 7.4+
- `exec()` must be enabled

Check using:
```php
var_dump(function_exists('exec'));
```

---

## Installing Ghostscript (Windows)

### Download
- https://www.ghostscript.com/releases/gsdnld.html

Install version:
```
Ghostscript 10.x (64-bit)
```

### Default Path
```
C:\Program Files\gs\gs10.06.0\bin\gswin64c.exe
```

⚠️ Always use **full path** in PHP.

---

## Installing qpdf (Windows)

### Download
- https://github.com/qpdf/qpdf/releases

Download:
```
qpdf-<version>-bin-msvc64.zip
```

### Extract To
```
C:\qpdf\bin\qpdf.exe
```

Verify in CMD:
```bat
"C:\qpdf\bin\qpdf.exe" --version
```

---

## index.php (Demo Entry Point)

- Provides UI for uploading two PDFs
- Lets user choose Ghostscript or qpdf flow
- Confirms `exec()` availability

Purpose: **Side-by-side behavioral comparison**

---

## Ghostscript Flow (ghostscript_merge.php)

### What This Flow Does

- Takes 2 PDFs
- Regenerates a brand-new PDF using `pdfwrite`
- Flattens annotations
- Re-embeds fonts
- Forces PDF version

This simulates the **current production behavior**.

---

## Ghostscript – Two Behaviors Explained

### Case 1: Moderate Size Increase (18 MB → ~25 MB)

```bash
-dCompatibilityLevel=1.4
-dFlattenAnnotations=true
-dEmbedAllFonts=true
-dCompressFonts=true
```

**Why size stays reasonable:**
- No explicit image preservation
- Ghostscript allowed to recompress
- Fewer high-quality constraints

---

### Case 2: Massive Size Increase (18 MB → ~64 MB)

```bash
-dPDFSETTINGS=/prepress
-dDownsampleColorImages=false
-dDownsampleGrayImages=false
-dDownsampleMonoImages=false
-dDetectDuplicateImages=true
```

**Why size explodes:**
- `/prepress` enforces print-quality output
- Images are stored at original or higher resolution
- Duplicate image detection increases memory footprint
- Fonts are fully embedded (often multiple times)

📌 **This is expected Ghostscript behavior**, not a bug.

---

## Key Ghostscript Risks (Important)

1. **PDF version downgrade** (e.g., 1.7 → 1.4)
2. **Silent failures** without `-dNOSAFER`
3. **Unpredictable file size growth**
4. **Full PDF rewrite on every approval**
5. **Version-specific behavior changes**

---

## qpdf Flow (qpdf_merge.php)

### What This Flow Does

- Opens original PDF
- Appends pages from second PDF
- Writes minimal incremental changes

No regeneration.

---

## Why qpdf Is the Recommended Solution

- Works with **PDF 1.0 → 2.0+**
- No dependency on PDF internals
- No font/image re-encoding
- Predictable output size
- Safe for future PDF versions

### qpdf Command Used

```bash
qpdf --empty --pages original.pdf append.pdf -- output.pdf
```

---

## Execution Flow (Step-by-Step)

1. Open `index.php`
2. Upload Original PDF
3. Upload PDF to Append
4. Choose:
   - Ghostscript → observe size increase
   - qpdf → observe minimal size change
5. Download output PDF

---

## Key Demo Takeaway (For Leadership)

> Ghostscript is a rendering engine, not a safe merge tool.
>
> qpdf performs structural PDF operations without altering content.

---

## Final Recommendation

✅ **Use qpdf** for:
- Approval flows
- Appending / prepending pages
- Long-term maintainability

⚠️ **Restrict Ghostscript** to:
- Rendering
- Print pipelines
- Image rasterization

---

## Future Considerations

- Support for PDF 2.0 and beyond
- Reduced storage & bandwidth costs
- Fewer production incidents
- Predictable behavior across environments

---

## Conclusion

This demo clearly proves:
- Why file sizes increased in production
- Why the issue reoccurs
- How to fix it permanently

**Architectural change is justified and low risk.**

---

_End of document_

