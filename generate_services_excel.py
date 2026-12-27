#!/usr/bin/env python3
"""
Generate services tracking Excel sheet for Window Advertising (windowadv.com)
Columns: Service ID | Service Name (AR) | Service URL (AR) | Alt Image Document | Status
"""

import openpyxl
from openpyxl.styles import PatternFill, Font, Alignment, Border, Side, GradientFill
from openpyxl.utils import get_column_letter
from openpyxl.worksheet.datavalidation import DataValidation

BASE_URL = "https://windowadv.com"

# Final state from migrations (excluding founding-day-prints which was deleted)
# Format: (sequential_id, slug, arabic_name, image_path)
SERVICES = [
    (1,  "display-stands",                   "ستاندات دعائية وستاندات عرض",                                    "services/display-stands.webp"),
    (2,  "promotional-gifts",                "هدايا دعائية وهدايا الشركات",                                    "services/promotional-gifts.webp"),
    (3,  "employee-gift-boxes",              "بوكسات هدايا الموظفين والشركات",                                 "services/employee-gift-boxes.webp"),
    (4,  "business-prints",                  "تصميم التقارير السنوية للشركات",                                  "services/business-prints.webp"),
    (5,  "car-stickers",                     "استيكرات سيارات وتغليف السيارات",                                 "services/car-stickers.webp"),
    (6,  "banner-printing-installation",     "طباعة وتركيب البنرات واللوحات الإعلانية",                        "services/banner-printing-installation.webp"),
    (7,  "backdrop",                         "باك دروب للفعاليات والمؤتمرات",                                   "services/backdrop.webp"),
    (8,  "flags",                            "أعلام دعائية وتصنيع الأعلام",                                    "services/flags.webp"),
    (9,  "cup-printing",                     "طباعة الأكواب والمجات الدعائية",                                  "services/cup-printing.webp"),
    (10, "pop-up",                           "بوب أب ستاندات عرض",                                             "services/pop-up.webp"),
    (11, "uniforms",                         "يونيفورم وزي موحد للشركات",                                      "services/uniforms.webp"),
    (12, "honor-shields",                    "دروع شركات ومؤسسات",                                             "services/honor-shields.webp"),
    (13, "roll-up",                          "رول أب ستاند وطباعة رول أب",                                     "services/roll-up.webp"),
    (14, "lama-stand",                       "ستاندات عرض ولاما ستاند",                                        "services/lama-stand.webp"),
    (15, "promotional-cubes",               "مكعبات دعائية وإعلانية",                                         "services/promotional-cubes.webp"),
    (16, "directional-signage",              "لافتات ولوحات إرشادية",                                          "services/directional-signage.webp"),
    (17, "digital-marketing",               "التسويق الرقمي",                                                  "services/digital-marketing.webp"),
    (18, "websites",                         "تصميم مواقع إلكترونية للشركات",                                   "services/websites.webp"),
    (19, "social-media",                     "تسويق السوشيال ميديا",                                           "services/social-media.webp"),
    (20, "wall-stickers",                    "استيكرات حوائط وملصقات جدارية",                                   "services/wall-stickers.webp"),
    (21, "event-festival",                   "تنظيم حفلات ومهرجانات وفعاليات",                                  "services/event-festival.webp"),
    (22, "assorted-stamps",                  "أختام شركات ومؤسسات",                                            "services/assorted-stamps.webp"),
    (23, "t-shirt-design-printing",          "تصميم وطباعة تيشيرتات",                                          "services/t-shirt-design-printing.webp"),
    (24, "profile-design-printing",          "تصميم وطباعة بروفايل الشركات",                                    "services/profile-design-printing.webp"),
    (25, "display-screens",                  "شاشات عرض للفعاليات والمعارض",                                    "services/display-screens.webp"),
    (26, "scarf-printing",                   "أوشحة بشعار الشركات",                                            "services/scarf-printing.webp"),
    (27, "business-cards",                   "طباعة كروت شخصية وبطاقات أعمال",                                  "services/business-cards.webp"),
    (28, "national-day-celebrations",        "عروض اليوم الوطني 96 | هدايا وتوزيعات",                           "services/national-day-celebrations.webp"),
    (29, "national-day-prints",              "هدايا اليوم الوطني 96 | عروض وتوزيعات",                           "services/national-day-prints.webp"),
    (30, "founding-day-celebrations",        "احتفالات يوم التأسيس",                                            "services/founding-day-celebrations.webp"),
    (31, "corporate-visual-identity-design", "تصميم الهوية البصرية للشركات",                                   "services/corporate-visual-identity-design.webp"),
    (32, "3d-fabrication",                   "تصنيع مجسمات دعائية وإعلانية",                                   "services/3d-fabrication.webp"),
    (33, "3d-designs",                       "طباعة لوحات كانفس",                                              "services/3d-designs.webp"),
    (34, "promotional-bags",                 "شنط دعائية وشنط الشركات",                                        "services/promotional-bags.webp"),
    (35, "promotional-dangler",              "دنجلر دعائي وإعلاني",                                             "services/promotional-dangler.webp"),
    (36, "thermal-delivery-box",             "صناديق توصيل حرارية مخصصة للشركات",                              "services/thermal-delivery-box.webp"),
    (37, "pvc-file-with-clip-manufacturing", "ملفات PVC",                                                      "services/pvc-file-with-clip-manufacturing.webp"),
    (38, "medical-files",                    "الملفات الطبية",                                                  "services/medical-files.webp"),
    (39, "smart-glass-smart-film",           "تركيب استيكر زجاج ثلجي ومرمل وتظليل الزجاج",                     "services/smart-glass-smart-film.webp"),
    (40, "events-conferences",               "تنظيم وإدارة الفعاليات والمؤتمرات",                               "services/events-conferences.webp"),
    (41, "embossed-letters",                 "أحرف بارزة ولوحات حروف مضيئة",                                   "services/embossed-letters.webp"),
    (42, "exhibition-booth-execution",       "تصميم وتنفيذ بوثات وأجنحة المعارض",                              "services/exhibition-booth-execution.webp"),
    (43, "event-management",                 "إدارة الفعاليات",                                                 "services/event-management.webp"),
    (44, "project-signboards-walls",         "تسوير المشاريع وتصنيع أسوار المشاريع واللوحات الإعلانية",         "services/project-signboards-walls.webp"),
    (45, "pylon-sign-landmark",              "لوحات بايلون ولاند مارك",                                         "services/pylon-sign-landmark.webp"),
    (46, "hoarding-partitions-for-shops",    "هوردنج وساتر للمحلات",                                            "services/hoarding-partitions-for-shops.webp"),
    (47, "annual-report",                    "تصميم التقارير السنوية للشركات",                                   "services/annual-report.webp"),
]

# ── Styles ───────────────────────────────────────────────────────────────────

HEADER_FILL   = PatternFill("solid", fgColor="1F3864")   # Dark navy
HEADER_FONT   = Font(bold=True, color="FFFFFF", size=12, name="Calibri")
HEADER_ALIGN  = Alignment(horizontal="center", vertical="center", wrap_text=True)

ROW_EVEN_FILL = PatternFill("solid", fgColor="EEF2F7")   # Light blue-grey
ROW_ODD_FILL  = PatternFill("solid", fgColor="FFFFFF")   # White

CELL_ALIGN_CENTER = Alignment(horizontal="center", vertical="center", wrap_text=True)
CELL_ALIGN_RIGHT  = Alignment(horizontal="right",  vertical="center", wrap_text=True, readingOrder=2)
CELL_ALIGN_LEFT   = Alignment(horizontal="left",   vertical="center", wrap_text=True)

STATUS_FILLS = {
    "To Do":       PatternFill("solid", fgColor="FFCCCC"),  # Light red
    "In Progress": PatternFill("solid", fgColor="FFF2CC"),  # Light yellow
    "Done":        PatternFill("solid", fgColor="CCFFCC"),  # Light green
}
STATUS_FONTS = {
    "To Do":       Font(bold=True, color="CC0000", name="Calibri"),   # Red text
    "In Progress": Font(bold=True, color="CC8800", name="Calibri"),   # Orange text
    "Done":        Font(bold=True, color="006600", name="Calibri"),   # Green text
}

THIN_BORDER = Border(
    left=Side(style="thin",   color="CCCCCC"),
    right=Side(style="thin",  color="CCCCCC"),
    top=Side(style="thin",    color="CCCCCC"),
    bottom=Side(style="thin", color="CCCCCC"),
)
HEADER_BORDER = Border(
    left=Side(style="medium",  color="FFFFFF"),
    right=Side(style="medium", color="FFFFFF"),
    top=Side(style="medium",   color="FFFFFF"),
    bottom=Side(style="thick", color="FFFFFF"),
)


def make_sheet(wb: openpyxl.Workbook) -> None:
    ws = wb.active
    ws.title = "Services AR URLs"

    # ── Sheet direction (RTL feel via column order; Excel RTL is set per sheet) ──
    # We write columns left-to-right for Excel compatibility but keep Arabic text RTL
    ws.sheet_view.rightToLeft = False

    # ── Column headers ───────────────────────────────────────────────────────────
    headers = [
        "Service ID",
        "Service Name (AR)",
        "Service URL (AR)",
        "Alt Image Document",
        "Status",
    ]

    # ── Column widths ────────────────────────────────────────────────────────────
    col_widths = [12, 42, 58, 52, 16]

    for col_idx, (header, width) in enumerate(zip(headers, col_widths), start=1):
        col_letter = get_column_letter(col_idx)
        ws.column_dimensions[col_letter].width = width
        cell = ws.cell(row=1, column=col_idx, value=header)
        cell.fill   = HEADER_FILL
        cell.font   = HEADER_FONT
        cell.alignment = HEADER_ALIGN
        cell.border = HEADER_BORDER

    ws.row_dimensions[1].height = 36

    # ── Data validation for Status column (col 5) ────────────────────────────────
    dv = DataValidation(
        type="list",
        formula1='"To Do,In Progress,Done"',
        allow_blank=False,
        showDropDown=False,
        showErrorMessage=True,
        errorTitle="Invalid Status",
        error="Please choose: To Do, In Progress, or Done",
    )
    ws.add_data_validation(dv)

    # ── Rows ─────────────────────────────────────────────────────────────────────
    for row_offset, (svc_id, slug, ar_name, image_path) in enumerate(SERVICES, start=1):
        row = row_offset + 1  # row 1 is header
        fill = ROW_EVEN_FILL if row_offset % 2 == 0 else ROW_ODD_FILL

        ar_url   = f"{BASE_URL}/ar/services/{slug}"
        alt_text = ar_name  # Alt text mirrors the Arabic service name

        # Col 1 — Service ID
        c1 = ws.cell(row=row, column=1, value=svc_id)
        c1.fill = fill; c1.alignment = CELL_ALIGN_CENTER; c1.border = THIN_BORDER
        c1.font = Font(name="Calibri", size=11)

        # Col 2 — Service Name (AR)
        c2 = ws.cell(row=row, column=2, value=ar_name)
        c2.fill = fill; c2.alignment = CELL_ALIGN_RIGHT; c2.border = THIN_BORDER
        c2.font = Font(name="Calibri", size=11)

        # Col 3 — Service URL (AR)
        c3 = ws.cell(row=row, column=3, value=ar_url)
        c3.fill = fill; c3.alignment = CELL_ALIGN_LEFT; c3.border = THIN_BORDER
        c3.font = Font(name="Calibri", size=10, color="1155CC", underline="single")
        c3.hyperlink = ar_url

        # Col 4 — Alt Image Document
        c4 = ws.cell(row=row, column=4, value=alt_text)
        c4.fill = fill; c4.alignment = CELL_ALIGN_RIGHT; c4.border = THIN_BORDER
        c4.font = Font(name="Calibri", size=11)

        # Col 5 — Status (default: To Do)
        status = "To Do"
        c5 = ws.cell(row=row, column=5, value=status)
        c5.fill   = STATUS_FILLS[status]
        c5.font   = STATUS_FONTS[status]
        c5.alignment = CELL_ALIGN_CENTER
        c5.border = THIN_BORDER
        dv.sqref  = dv.sqref  # keep existing; we add range after loop

        ws.row_dimensions[row].height = 24

    # Add data validation range for all data rows
    dv.add(f"E2:E{len(SERVICES) + 1}")

    # ── Conditional formatting for Status column ──────────────────────────────────
    from openpyxl.formatting.rule import CellIsRule

    status_range = f"E2:E{len(SERVICES) + 1}"

    ws.conditional_formatting.add(
        status_range,
        CellIsRule(
            operator="equal",
            formula=['"To Do"'],
            fill=STATUS_FILLS["To Do"],
            font=STATUS_FONTS["To Do"],
        ),
    )
    ws.conditional_formatting.add(
        status_range,
        CellIsRule(
            operator="equal",
            formula=['"In Progress"'],
            fill=STATUS_FILLS["In Progress"],
            font=STATUS_FONTS["In Progress"],
        ),
    )
    ws.conditional_formatting.add(
        status_range,
        CellIsRule(
            operator="equal",
            formula=['"Done"'],
            fill=STATUS_FILLS["Done"],
            font=STATUS_FONTS["Done"],
        ),
    )

    # ── Freeze header row ────────────────────────────────────────────────────────
    ws.freeze_panes = "A2"

    # ── Auto-filter ──────────────────────────────────────────────────────────────
    ws.auto_filter.ref = f"A1:E{len(SERVICES) + 1}"

    # ── Summary row ──────────────────────────────────────────────────────────────
    summary_row = len(SERVICES) + 3
    ws.cell(row=summary_row, column=1, value="Total Services:").font = Font(bold=True, name="Calibri")
    ws.cell(row=summary_row, column=2, value=len(SERVICES)).font = Font(bold=True, name="Calibri")


def main():
    wb = openpyxl.Workbook()
    make_sheet(wb)
    out_path = "services_ar_urls.xlsx"
    wb.save(out_path)
    print(f"✓ Excel file saved: {out_path}")
    print(f"  {len(SERVICES)} services | columns: Service ID, Service Name (AR), Service URL (AR), Alt Image Document, Status")


if __name__ == "__main__":
    main()
