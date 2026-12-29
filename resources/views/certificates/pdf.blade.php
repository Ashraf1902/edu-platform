<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 0; }
    html, body { margin: 0; padding: 0; background-color: #0f1729; font-family: 'DejaVu Sans', sans-serif; }

    .page {
        width: 297mm;
        height: 210mm;
        background-color: #0f1729;
        color: #f4f6fb;
        box-sizing: border-box;
        border: 1.5px solid #2c3a5c;
        border-radius: 6mm;
        padding: 10mm 16mm;
        text-align: center;
    }

    /* ---- Badge (nested block-level circles, no inline-block/absolute) ---- */
    .badge-outer {
        display: block;
        width: 26mm;
        height: 26mm;
        border-radius: 50%;
        background-color: #1a2440;
        border: 1.5px solid #3b82f6;
        margin: 0 auto 3mm;
        padding: 2mm;
        box-sizing: border-box;
    }
    .badge-inner {
        width: 19mm;
        height: 19mm;
        border-radius: 50%;
        background-color: #142038;
        border: 1px solid #f59e0b;
        margin: 0 auto;
        padding-top: 6mm;
        box-sizing: border-box;
    }
    .badge-letter {
        font-size: 15pt;
        font-weight: 900;
        color: #f59e0b;
    }

    .brand { font-size: 12.5pt; font-weight: bold; color: #cbd5e1; margin-bottom: 5mm; }

    .title { font-size: 25pt; font-weight: 900; color: #f59e0b; margin: 0 0 6mm; }

    /* ---- Student name box ---- */
    .name-box {
        border: 1px solid #3b82f6;
        border-radius: 4mm;
        background-color: #131e36;
        padding: 5mm 10mm;
        width: 200mm;
        margin: 0 auto 6mm;
        box-sizing: border-box;
    }
    .name-label { font-size: 10.5pt; color: #94a3b8; margin-bottom: 2mm; }
    .name-value { font-size: 20pt; font-weight: 900; color: #ffffff; margin-bottom: 2mm; }
    .name-grade { font-size: 10.5pt; color: #93c5fd; font-weight: bold; }

    .description {
        font-size: 10.5pt;
        color: #cbd5e1;
        width: 210mm;
        margin: 0 auto 6mm;
        line-height: 1.8;
    }

    /* ---- Three info cards (table = reliable multi-column layout) ---- */
    .info-grid { width: 230mm; margin: 0 auto 6mm; border-collapse: separate; border-spacing: 3mm 0; }
    .info-cell {
        border: 1px solid #3b82f6;
        border-radius: 3mm;
        background-color: #131e36;
        padding: 4mm 5mm;
        width: 33%;
        vertical-align: middle;
        box-sizing: border-box;
    }
    .info-icon-wrap {
        width: 9mm; height: 9mm;
        border-radius: 50%;
        background-color: #1a2440;
        border: 1px solid #3b82f6;
        margin: 0 auto 2mm;
        padding-top: 1.7mm;
        box-sizing: border-box;
        text-align: center;
        color: #3b82f6;
        font-size: 9pt;
    }
    .info-cell-label { font-size: 9pt; color: #94a3b8; margin-bottom: 1.5mm; }
    .info-cell-value { font-size: 10.5pt; color: #ffffff; font-weight: bold; }
    .info-cell-value.grade { color: #22c55e; }

    /* ---- Footer: signature + date/cert number ---- */
    .footer-table { width: 230mm; margin: 4mm auto 0; border-collapse: collapse; }
    .footer-table td { width: 50%; vertical-align: top; font-size: 9pt; color: #94a3b8; }
    .sig-label { margin-bottom: 3mm; }
    .sig-name {
        display: inline-block;
        font-style: italic;
        color: #cbd5e1;
        border-bottom: 1px solid #334155;
        padding: 0 8mm 2mm;
    }
    .cert-number {
        font-family: 'DejaVu Sans Mono', monospace;
        background-color: #131e36;
        border: 1px solid #263049;
        padding: 1mm 3mm;
        color: #94a3b8;
        display: inline-block;
        margin-top: 2mm;
    }
</style>
</head>
<body>
<div class="page">

    <div class="badge-outer">
        <div class="badge-inner">
            <span class="badge-letter">م</span>
        </div>
    </div>

    <div class="brand">منصتي التعليمية</div>

    <div class="title">شهادة إتمام الدورة</div>

    <div class="name-box">
        <div class="name-label">الطالب / الطالبة:</div>
        <div class="name-value">{{ $certificate->user->name }}</div>
        <div class="name-grade">{{ $certificate->user->grade_label }}</div>
    </div>

    <div class="description">
        نشهد بإتمام جميع المتطلبات لهذا الطالب بنجاح للدورة التعليمية المذكورة أدناه، وفقاً للمعايير الأكاديمية لمنصتي التعليمية.
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-cell">
                <div class="info-icon-wrap">■</div>
                <div class="info-cell-label">اسم المادة:</div>
                <div class="info-cell-value">{{ $certificate->course->title }}</div>
            </td>
            <td class="info-cell">
                <div class="info-icon-wrap">●</div>
                <div class="info-cell-label">اسم المعلم:</div>
                <div class="info-cell-value">{{ $certificate->course->teacher->name }}</div>
            </td>
            <td class="info-cell">
                <div class="info-icon-wrap">★</div>
                <div class="info-cell-label">النتيجة والتقدير:</div>
                <div class="info-cell-value grade">
                    {{ $certificate->gradeLabel() }}{{ $certificate->score !== null ? ' — ' . $certificate->score . '%' : '' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="footer-table">
        <tr>
            <td style="text-align:right;">
                <div class="sig-label">توقيع المعلم</div>
                <span class="sig-name">{{ $certificate->course->teacher->name }}</span>
            </td>
            <td style="text-align:left;">
                صُدرت بتاريخ: <strong style="color:#cbd5e1;">{{ $certificate->issued_at->translatedFormat('Y/m/d') }}</strong><br>
                <span class="cert-number">{{ $certificate->certificate_number }}</span>
            </td>
        </tr>
    </table>

</div>
</body>
</html>