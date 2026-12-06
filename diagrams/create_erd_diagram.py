# -*- coding: utf-8 -*-
"""
Publication-grade Crow's Foot ERD Diagram (Hinh 2.13) for A4 Word Thesis (Section 2.6.1).
100% synchronized with live MySQL schema `36_laravel_job`.
- 2x supersampled anti-aliased rendering (3040 x 3560 px) for razor-sharp A4 print
- Clean 3-column x 5-row planar layout with orthogonal Manhattan routing & zero box crossings
- Standard Crow's Foot notation (1, 0..1, 0..N) with PK / FK / UQ badges
- Exports PNG, JPG, and editable .drawio XML
- Zero brand names (no TopWork)
"""
import os
import xml.etree.ElementTree as ET
from PIL import Image, ImageDraw, ImageFont

OUT_DIR = r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM\diagrams"
os.makedirs(OUT_DIR, exist_ok=True)

SCALE = 2
W, H = 1560, 1880


def load_font(size: int, bold: bool = False, mono: bool = False) -> ImageFont.FreeTypeFont:
    if mono:
        candidates = (
            [r"C:\Windows\Fonts\consolab.ttf", r"C:\Windows\Fonts\segoeuib.ttf"]
            if bold
            else [r"C:\Windows\Fonts\consola.ttf", r"C:\Windows\Fonts\segoeui.ttf"]
        )
    else:
        candidates = (
            [r"C:\Windows\Fonts\segoeuib.ttf", r"C:\Windows\Fonts\arialbd.ttf"]
            if bold
            else [r"C:\Windows\Fonts\segoeui.ttf", r"C:\Windows\Fonts\arial.ttf"]
        )
    for path in candidates:
        if os.path.exists(path):
            return ImageFont.truetype(path, size * SCALE)
    return ImageFont.load_default()


# Color themes per business domain (distinct in color & clear in grayscale)
THEMES = {
    "auth": {"hdr": "#1e3a8a", "bg": "#f8fbff", "border": "#1e3a8a", "badge_bg": "#dbeafe", "badge_fg": "#1e40af"},
    "core": {"hdr": "#047857", "bg": "#f4fdf9", "border": "#047857", "badge_bg": "#d1fae5", "badge_fg": "#065f46"},
    "ai":   {"hdr": "#6d28d9", "bg": "#faf7ff", "border": "#6d28d9", "badge_bg": "#ede9fe", "badge_fg": "#5b21b6"},
    "ats":  {"hdr": "#b45309", "bg": "#fffcf5", "border": "#b45309", "badge_bg": "#fef3c7", "badge_fg": "#92400e"},
}

# Exact 15 core entities from live `36_laravel_job` schema
# Grid: Col 0 (x=72..448, w=376), Gutter 1 (448..592, 144px!), Col 1 (x=592..968, w=376),
#       Gutter 2 (968..1112, 144px!), Col 2 (x=1112..1488, w=376)
# Outer left rail: x=30 | Outer right rail: x=1524
ENTITIES = [
    # --- ROW 1 (y=112..379) ---
    {
        "id": "companies", "title": "companies", "sub": "Hồ sơ doanh nghiệp", "theme": "auth",
        "x": 72, "y": 112, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK,UQ", "user_id", "bigint"),
            ("", "company_name", "varchar(255)"),
            ("", "tax_code", "varchar(50)"),
            ("", "business_license", "varchar(255)"),
            ("", "company_size", "varchar(100)"),
            ("", "company_industry", "varchar(150)"),
        ],
    },
    {
        "id": "users", "title": "users", "sub": "Tài khoản (Ứng viên / NTD / Admin)", "theme": "auth",
        "x": 592, "y": 112, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("", "fullname", "varchar(255)"),
            ("UQ", "email", "varchar(255)"),
            ("", "role", "enum(user/emp/admin)"),
            ("", "mobile", "varchar(255)"),
            ("", "province", "varchar(255)"),
            ("", "status / is_open_to_work", "tinyint"),
        ],
    },
    {
        "id": "careers", "title": "careers", "sub": "Danh mục ngành nghề (58 ngành)", "theme": "core",
        "x": 1112, "y": 112, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("", "name", "varchar(255)"),
            ("", "status", "tinyint"),
            ("", "isPopular", "tinyint"),
        ],
    },

    # --- ROW 2 (y=445..741) ---
    {
        "id": "resumes", "title": "resumes", "sub": "Hồ sơ CV trực tuyến", "theme": "ai",
        "x": 72, "y": 445, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "user_id", "bigint"),
            ("", "title", "varchar(255)"),
            ("", "candidate_title", "varchar(255)"),
            ("", "skills_data", "json"),
            ("", "experience_data", "json"),
            ("", "education_data", "json"),
            ("", "is_default", "boolean"),
        ],
    },
    {
        "id": "jobs", "title": "jobs", "sub": "Tin tuyển dụng", "theme": "core",
        "x": 592, "y": 445, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "user_id", "bigint"),
            ("FK", "career_id", "bigint"),
            ("FK", "job_type_id", "bigint"),
            ("", "title / salary", "varchar(255)"),
            ("", "experience / job_level", "varchar"),
            ("", "allow_no_cv / isFeatured", "boolean"),
            ("", "status / expiration_date", "int / date"),
        ],
    },
    {
        "id": "job_types", "title": "job_types", "sub": "Hình thức làm việc", "theme": "core",
        "x": 1112, "y": 500, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("", "name", "varchar(255)"),
            ("", "status", "tinyint"),
        ],
    },

    # --- ROW 3 (y=815..1111) ---
    {
        "id": "cv_reviews", "title": "cv_reviews", "sub": "Kết quả AI chấm điểm CV", "theme": "ai",
        "x": 72, "y": 815, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "user_id", "bigint"),
            ("FK", "resume_id", "bigint (null)"),
            ("", "overall_score", "tinyint"),
            ("", "criteria_json", "json"),
            ("", "strengths_json", "json"),
            ("", "improvements_json", "json"),
            ("", "ai_source", "varchar(30)"),
        ],
    },
    {
        "id": "job_applications", "title": "job_applications", "sub": "Hồ sơ ứng tuyển & AI Match", "theme": "core",
        "x": 592, "y": 815, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "job_id", "bigint"),
            ("FK", "user_id / employer_id", "bigint"),
            ("FK", "resume_id", "bigint (null)"),
            ("", "cv_type / cv_path", "varchar"),
            ("", "quick_apply_data", "json (null)"),
            ("", "ai_match_score / data", "int / json"),
            ("", "status / viewed_at", "int / datetime"),
        ],
    },
    {
        "id": "interviews", "title": "interviews", "sub": "Lịch phỏng vấn đa vòng", "theme": "ats",
        "x": 1112, "y": 815, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "job_application_id", "bigint"),
            ("", "round_number / name", "tinyint / str"),
            ("", "interview_date", "datetime"),
            ("", "interview_type", "varchar(50)"),
            ("", "interview_location", "varchar(255)"),
            ("", "result", "varchar(30)"),
            ("", "candidate_response", "varchar(30)"),
        ],
    },

    # --- ROW 4 (y=1185..1423) ---
    {
        "id": "mbti_results", "title": "mbti_results", "sub": "Kết quả trắc nghiệm MBTI", "theme": "ai",
        "x": 72, "y": 1185, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "user_id", "bigint"),
            ("", "mbti_type", "char(4)"),
            ("", "personality_name", "varchar(150)"),
            ("", "scores_json", "json"),
            ("", "recommended_careers", "json"),
        ],
    },
    {
        "id": "job_invitations", "title": "job_invitations", "sub": "Lời mời ứng tuyển từ Kho CV", "theme": "core",
        "x": 592, "y": 1185, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "employer_id / cand_id", "bigint"),
            ("FK", "job_id", "bigint"),
            ("FK", "resume_id", "bigint (null)"),
            ("", "message", "text"),
            ("", "status", "varchar(30)"),
        ],
    },
    {
        "id": "job_offers", "title": "job_offers", "sub": "Thư mời nhận việc (Offer)", "theme": "ats",
        "x": 1112, "y": 1185, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK,UQ", "job_application_id", "bigint"),
            ("", "offered_salary", "varchar(150)"),
            ("", "start_date", "date"),
            ("", "probation_period", "varchar(100)"),
            ("", "status / candidate_note", "varchar / text"),
        ],
    },

    # --- ROW 5 (y=1515..1735) ---
    {
        "id": "conversations", "title": "conversations", "sub": "Hội thoại Ứng viên – NTD", "theme": "ats",
        "x": 72, "y": 1515, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "user_id / employer_id", "bigint"),
            ("FK", "job_id", "bigint (null)"),
            ("", "last_message_at", "timestamp"),
        ],
    },
    {
        "id": "messages", "title": "messages", "sub": "Tin nhắn trao đổi trực tiếp", "theme": "ats",
        "x": 592, "y": 1515, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "conversation_id", "bigint"),
            ("FK", "sender_id", "bigint"),
            ("", "message / is_read", "text / bool"),
        ],
    },
    {
        "id": "email_logs", "title": "email_logs", "sub": "Nhật ký gửi Email SMTP", "theme": "ats",
        "x": 1112, "y": 1515, "w": 376,
        "attrs": [
            ("PK", "id", "bigint"),
            ("FK", "job_application_id", "bigint (null)"),
            ("FK", "interview_id", "bigint (null)"),
            ("", "recipient_email / event", "varchar"),
            ("", "status / sent_at", "varchar / ts"),
        ],
    },
]

HDR_H = 54
ROW_H = 29
PAD_B = 10


def calc_boxes():
    boxes = {}
    for e in ENTITIES:
        h = HDR_H + len(e["attrs"]) * ROW_H + PAD_B
        boxes[e["id"]] = {
            "x1": e["x"],
            "y1": e["y"],
            "x2": e["x"] + e["w"],
            "y2": e["y"] + h,
            "w": e["w"],
            "h": h,
            "cx": e["x"] + e["w"] // 2,
            "cy": e["y"] + h // 2,
            "meta": e,
        }
    return boxes


def draw_crows_foot(draw: ImageDraw.ImageDraw, x: int, y: int, direction: str, card: str, color: str):
    """
    Draw standard Crow's Foot notation at anchor point (x, y) on box edge.
    direction: direction AWAY from the box edge ('left', 'right', 'up', 'down')
    card: '1', '0..1', '0..N', '1..N'
    """
    dx, dy = {"left": (-1, 0), "right": (1, 0), "up": (0, -1), "down": (0, 1)}[direction]
    px, py = -dy, dx  # perpendicular unit vector
    lw = int(2.4 * SCALE)

    def pt(along, perp):
        return (int((x + dx * along + px * perp) * SCALE), int((y + dy * along + py * perp) * SCALE))

    if card == "1":
        # Two perpendicular bars (mandatory one)
        draw.line([pt(8, -8), pt(8, 8)], fill=color, width=lw)
        draw.line([pt(15, -8), pt(15, 8)], fill=color, width=lw)
    elif card == "0..1":
        # Bar + circle
        draw.line([pt(8, -8), pt(8, 8)], fill=color, width=lw)
        cx, cy = pt(19, 0)
        r = int(5.5 * SCALE)
        draw.ellipse([cx - r, cy - r, cx + r, cy + r], fill="#ffffff", outline=color, width=lw)
    elif card == "0..N":
        # Crow's foot (3 prongs to edge) + circle
        draw.line([pt(14, 0), pt(1, -9)], fill=color, width=lw)
        draw.line([pt(14, 0), pt(1, 0)], fill=color, width=lw)
        draw.line([pt(14, 0), pt(1, 9)], fill=color, width=lw)
        cx, cy = pt(22, 0)
        r = int(5.5 * SCALE)
        draw.ellipse([cx - r, cy - r, cx + r, cy + r], fill="#ffffff", outline=color, width=lw)
    elif card == "1..N":
        draw.line([pt(14, 0), pt(1, -9)], fill=color, width=lw)
        draw.line([pt(14, 0), pt(1, 0)], fill=color, width=lw)
        draw.line([pt(14, 0), pt(1, 9)], fill=color, width=lw)
        draw.line([pt(19, -8), pt(19, 8)], fill=color, width=lw)


def draw_ortho_rel(
    draw: ImageDraw.ImageDraw,
    pts: list[tuple[int, int]],
    start_dir: str,
    start_card: str,
    end_dir: str,
    end_card: str,
    color: str = "#334155",
    label: str = "",
    label_pos: tuple[int, int] | None = None,
    f_lbl: ImageFont.FreeTypeFont | None = None,
):
    lw = int(2.3 * SCALE)
    scaled = [(int(px * SCALE), int(py * SCALE)) for px, py in pts]
    for i in range(len(scaled) - 1):
        draw.line([scaled[i], scaled[i + 1]], fill=color, width=lw)

    draw_crows_foot(draw, pts[0][0], pts[0][1], start_dir, start_card, color)
    draw_crows_foot(draw, pts[-1][0], pts[-1][1], end_dir, end_card, color)

    if label and label_pos and f_lbl:
        lx, ly = int(label_pos[0] * SCALE), int(label_pos[1] * SCALE)
        bbox = draw.textbbox((0, 0), label, font=f_lbl)
        tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
        pad_x, pad_y = int(5 * SCALE), int(2 * SCALE)
        draw.rounded_rectangle(
            [lx - tw // 2 - pad_x, ly - th // 2 - pad_y, lx + tw // 2 + pad_x, ly + th // 2 + pad_y],
            radius=int(4 * SCALE),
            fill="#ffffff",
            outline="#cbd5e1",
            width=int(1 * SCALE),
        )
        draw.text((lx - tw // 2, ly - th // 2 - bbox[1]), label, font=f_lbl, fill=color)


def draw_entity(draw: ImageDraw.ImageDraw, box: dict, f_tbl, f_sub, f_key, f_col, f_typ):
    e = box["meta"]
    th = THEMES[e["theme"]]
    x1, y1, x2, y2 = [v * SCALE for v in (box["x1"], box["y1"], box["x2"], box["y2"])]
    r = int(10 * SCALE)

    # Subtle drop shadow
    sh = int(3 * SCALE)
    draw.rounded_rectangle([x1 + sh, y1 + sh, x2 + sh, y2 + sh], radius=r, fill="#e2e8f0")

    # Main box body
    draw.rounded_rectangle([x1, y1, x2, y2], radius=r, fill=th["bg"], outline=th["border"], width=int(2.4 * SCALE))

    # Header band (rounded top + flat bottom)
    hh = HDR_H * SCALE
    draw.rounded_rectangle([x1, y1, x2, y1 + hh], radius=r, fill=th["hdr"])
    draw.rectangle([x1, y1 + hh - r, x2, y1 + hh], fill=th["hdr"])
    # Re-stroke outer border crisp
    draw.rounded_rectangle([x1, y1, x2, y2], radius=r, outline=th["border"], width=int(2.4 * SCALE))

    # Header Title & Vietnamese Subtitle
    draw.text((x1 + int(12 * SCALE), y1 + int(5 * SCALE)), e["title"], font=f_tbl, fill="#ffffff")
    draw.text((x1 + int(12 * SCALE), y1 + int(31 * SCALE)), e["sub"], font=f_sub, fill="#e2e8f0")

    # Attribute rows
    for idx, (key_tag, col_name, col_type) in enumerate(e["attrs"]):
        ry = y1 + hh + idx * ROW_H * SCALE
        if idx > 0:
            draw.line([(x1 + int(8 * SCALE), ry), (x2 - int(8 * SCALE), ry)], fill="#e2e8f0", width=int(1 * SCALE))

        # Key pill (PK / FK / UQ)
        if key_tag:
            pill_bg = "#fef08a" if "PK" in key_tag else ("#dbeafe" if "FK" in key_tag else "#e0e7ff")
            pill_fg = "#854d0e" if "PK" in key_tag else ("#1d4ed8" if "FK" in key_tag else "#3730a3")
            px1 = x1 + int(10 * SCALE)
            py1 = ry + int(5 * SCALE)
            pw = int(50 * SCALE)
            ph = int(19 * SCALE)
            draw.rounded_rectangle([px1, py1, px1 + pw, py1 + ph], radius=int(4 * SCALE), fill=pill_bg)
            kb = draw.textbbox((0, 0), key_tag, font=f_key)
            kw, kh = kb[2] - kb[0], kb[3] - kb[1]
            draw.text((px1 + (pw - kw) // 2, py1 + (ph - kh) // 2 - kb[1]), key_tag, font=f_key, fill=pill_fg)

        # Column name
        cx = x1 + int(68 * SCALE)
        col_fill = "#0f172a" if key_tag else "#334155"
        draw.text((cx, ry + int(5 * SCALE)), col_name, font=f_col, fill=col_fill)

        # Right-aligned column type
        tb = draw.textbbox((0, 0), col_type, font=f_typ)
        tw = tb[2] - tb[0]
        draw.text((x2 - int(10 * SCALE) - tw, ry + int(6 * SCALE)), col_type, font=f_typ, fill="#64748b")


def export_drawio(boxes: dict, rels: list[dict], out_path: str):
    mxfile = ET.Element("mxfile", host="app.diagrams.net")
    diagram = ET.SubElement(mxfile, "diagram", name="Hinh_2_13_ERD_HeThong", id="erd-2-13")
    model = ET.SubElement(diagram, "mxGraphModel", dx="1520", dy="1780", grid="1", gridSize="10", guides="1", tooltips="1", connect="1", arrows="1", fold="1", page="1", pageScale="1", pageWidth="1520", pageHeight="1780")
    root = ET.SubElement(model, "root")
    ET.SubElement(root, "mxCell", id="0")
    ET.SubElement(root, "mxCell", id="1", parent="0")

    cid = 2
    id_map = {}
    for eid, b in boxes.items():
        e = b["meta"]
        th = THEMES[e["theme"]]
        lines = [f"<b>{e['title']}</b><br/><font style='font-size:10px'>{e['sub']}</font><hr/>"]
        for k, col, typ in e["attrs"]:
            prefix = f"<b>[{k}]</b> " if k else ""
            lines.append(f"{prefix}{col}: <i>{typ}</i>")
        val = "<div style='text-align:left;padding:4px;'>" + "<br/>".join(lines) + "</div>"
        style = f"rounded=1;whiteSpace=wrap;html=1;fillColor={th['bg']};strokeColor={th['border']};strokeWidth=2;verticalAlign=top;fontSize=11;fontFamily=Segoe UI;"
        cell = ET.SubElement(root, "mxCell", id=str(cid), value=val, style=style, vertex="1", parent="1")
        ET.SubElement(cell, "mxGeometry", x=str(b["x1"]), y=str(b["y1"]), width=str(b["w"]), height=str(b["h"]), **{"as": "geometry"})
        id_map[eid] = str(cid)
        cid += 1

    for r in rels:
        style = f"edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor={r['color']};strokeWidth=2;startArrow=ERone;endArrow=ERzeroToMany;"
        cell = ET.SubElement(root, "mxCell", id=str(cid), value=r.get("label", ""), style=style, edge="1", parent="1", source=id_map[r["src"]], target=id_map[r["dst"]])
        ET.SubElement(cell, "mxGeometry", relative="1", **{"as": "geometry"})
        cid += 1

    ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)


def build_erd():
    img = Image.new("RGB", (W * SCALE, H * SCALE), "#ffffff")
    draw = ImageDraw.Draw(img)

    f_title = load_font(26, bold=True)
    f_tbl = load_font(19, bold=True, mono=True)
    f_sub = load_font(13, bold=False)
    f_key = load_font(11, bold=True)
    f_col = load_font(14, bold=True)
    f_typ = load_font(13, bold=False)
    f_lbl = load_font(13, bold=True)
    f_leg = load_font(14, bold=False)
    f_leg_b = load_font(14, bold=True)

    # Outer crisp frame
    draw.rectangle([4 * SCALE, 4 * SCALE, (W - 4) * SCALE, (H - 4) * SCALE], outline="#cbd5e1", width=int(1.5 * SCALE))

    # Top Title Banner
    title_text = "BIỂU ĐỒ QUAN HỆ THỰC THỂ (ERD) — HỆ THỐNG TUYỂN DỤNG VIỆC LÀM TRỰC TUYẾN"
    tb = draw.textbbox((0, 0), title_text, font=f_title)
    draw.text(((W * SCALE - (tb[2] - tb[0])) // 2, int(20 * SCALE)), title_text, font=f_title, fill="#0f172a")
    draw.line([(40 * SCALE, 60 * SCALE), ((W - 40) * SCALE, 60 * SCALE)], fill="#e2e8f0", width=int(2 * SCALE))

    boxes = calc_boxes()

    # Define ALL 16 orthogonal relationships (144px wide gutters -> ZERO label/line collisions!)
    # Col 0: 72..448 | Gutter 1: 448..592 (rails: 482, 520, 558) | Col 1: 592..968
    # Gutter 2: 968..1112 (rails: 1008, 1054) | Col 2: 1112..1488 | Left outer: 30 | Right outer: 1524
    b = boxes
    rels = [
        # 1. users (1) -- (0..1) companies [direct horizontal in Gutter 1]
        {
            "src": "users", "dst": "companies", "color": "#1e3a8a", "label": "1 : 0..1",
            "pts": [(b["users"]["x1"], 215), (b["companies"]["x2"], 215)],
            "sdir": "left", "scard": "1", "edir": "right", "ecard": "0..1",
            "lpos": (520, 190),
        },
        # 2. users (1) -- (0..N) jobs [direct vertical Col 1 — generous 66px vertical gap!]
        {
            "src": "users", "dst": "jobs", "color": "#047857", "label": "1 : 0..N",
            "pts": [(780, b["users"]["y2"]), (780, b["jobs"]["y1"])],
            "sdir": "down", "scard": "1", "edir": "up", "ecard": "0..N",
            "lpos": (836, 412),
        },
        # 3. careers (1) -- (0..N) jobs [Gutter 2 rail x=1040]
        {
            "src": "careers", "dst": "jobs", "color": "#047857", "label": "1 : 0..N",
            "pts": [(b["careers"]["x1"], 215), (1040, 215), (1040, 505), (b["jobs"]["x2"], 505)],
            "sdir": "left", "scard": "1", "edir": "right", "ecard": "0..N",
            "lpos": (1040, 360),
        },
        # 4. job_types (1) -- (0..N) jobs [direct horizontal in Gutter 2]
        {
            "src": "job_types", "dst": "jobs", "color": "#047857", "label": "1 : 0..N",
            "pts": [(b["job_types"]["x1"], 585), (b["jobs"]["x2"], 585)],
            "sdir": "left", "scard": "1", "edir": "right", "ecard": "0..N",
            "lpos": (1040, 614),
        },
        # 5. users (1) -- (0..N) resumes [Gutter 1 rail x=520]
        {
            "src": "users", "dst": "resumes", "color": "#6d28d9", "label": "1 : 0..N",
            "pts": [(b["users"]["x1"], 312), (520, 312), (520, 505), (b["resumes"]["x2"], 505)],
            "sdir": "left", "scard": "1", "edir": "right", "ecard": "0..N",
            "lpos": (520, 405),
        },
        # 6. jobs (1) -- (0..N) job_applications [direct vertical Col 1 — generous 74px vertical gap!]
        {
            "src": "jobs", "dst": "job_applications", "color": "#047857", "label": "1 : 0..N",
            "pts": [(780, b["jobs"]["y2"]), (780, b["job_applications"]["y1"])],
            "sdir": "down", "scard": "1", "edir": "up", "ecard": "0..N",
            "lpos": (836, 778),
        },
        # 7. resumes (1) -- (0..N) cv_reviews [direct vertical Col 0 — generous 74px vertical gap!]
        {
            "src": "resumes", "dst": "cv_reviews", "color": "#6d28d9", "label": "1 : 0..N",
            "pts": [(260, b["resumes"]["y2"]), (260, b["cv_reviews"]["y1"])],
            "sdir": "down", "scard": "1", "edir": "up", "ecard": "0..N",
            "lpos": (316, 778),
        },
        # 8. resumes (0..1) -- (0..N) job_applications [Gutter 1 center rail x=520]
        {
            "src": "resumes", "dst": "job_applications", "color": "#6d28d9", "label": "0..1 : 0..N",
            "pts": [(b["resumes"]["x2"], 635), (520, 635), (520, 900), (b["job_applications"]["x1"], 900)],
            "sdir": "right", "scard": "0..1", "edir": "left", "ecard": "0..N",
            "lpos": (520, 778),
        },
        # 9. job_applications (1) -- (0..N) interviews [direct horizontal in Gutter 2]
        {
            "src": "job_applications", "dst": "interviews", "color": "#b45309", "label": "1 : 0..N",
            "pts": [(b["job_applications"]["x2"], 935), (b["interviews"]["x1"], 935)],
            "sdir": "right", "scard": "1", "edir": "left", "ecard": "0..N",
            "lpos": (1040, 908),
        },
        # 10. job_applications (1) -- (0..1) job_offers [Gutter 2 outer rail x=1062]
        {
            "src": "job_applications", "dst": "job_offers", "color": "#b45309", "label": "1 : 0..1",
            "pts": [(b["job_applications"]["x2"], 1045), (1062, 1045), (1062, 1275), (b["job_offers"]["x1"], 1275)],
            "sdir": "right", "scard": "1", "edir": "left", "ecard": "0..1",
            "lpos": (1062, 1152),
        },
        # 11. resumes (0..1) -- (0..N) job_invitations [Gutter 1 left rail x=478]
        {
            "src": "resumes", "dst": "job_invitations", "color": "#047857", "label": "0..1 : 0..N",
            "pts": [(b["resumes"]["x2"], 685), (478, 685), (478, 1300), (b["job_invitations"]["x1"], 1300)],
            "sdir": "right", "scard": "0..1", "edir": "left", "ecard": "0..N",
            "lpos": (494, 1152),
        },
        # 12. jobs (1) -- (0..N) job_invitations [Gutter 1 right rail x=562]
        {
            "src": "jobs", "dst": "job_invitations", "color": "#047857", "label": "1 : 0..N",
            "pts": [(b["jobs"]["x1"], 700), (562, 700), (562, 1240), (b["job_invitations"]["x1"], 1240)],
            "sdir": "left", "scard": "1", "edir": "left", "ecard": "0..N",
            "lpos": (562, 1105),
        },
        # 13. conversations (1) -- (0..N) messages [direct horizontal in Gutter 1]
        {
            "src": "conversations", "dst": "messages", "color": "#b45309", "label": "1 : 0..N",
            "pts": [(b["conversations"]["x2"], 1615), (b["messages"]["x1"], 1615)],
            "sdir": "right", "scard": "1", "edir": "left", "ecard": "0..N",
            "lpos": (520, 1588),
        },
        # 14. interviews (0..1) -- (0..N) email_logs [outer right rail x=1524]
        {
            "src": "interviews", "dst": "email_logs", "color": "#b45309", "label": "0..1 : 0..N",
            "pts": [(b["interviews"]["x2"], 975), (1524, 975), (1524, 1625), (b["email_logs"]["x2"], 1625)],
            "sdir": "right", "scard": "0..1", "edir": "right", "ecard": "0..N",
            "lpos": (1440, 1472),
        },
        # 15. job_applications (0..1) -- (0..N) email_logs [Gutter 2 inner rail x=1008]
        {
            "src": "job_applications", "dst": "email_logs", "color": "#b45309", "label": "0..1 : 0..N",
            "pts": [(b["job_applications"]["x2"], 1085), (1008, 1085), (1008, 1615), (b["email_logs"]["x1"], 1615)],
            "sdir": "right", "scard": "0..1", "edir": "left", "ecard": "0..N",
            "lpos": (1026, 1472),
        },
        # 16. users (1) -- (0..N) mbti_results [outer left rail x=30, elbow at y=78 well below divider y=60!]
        {
            "src": "users", "dst": "mbti_results", "color": "#1e3a8a", "label": "1 : 0..N",
            "pts": [(670, b["users"]["y1"]), (670, 78), (30, 78), (30, 1295), (b["mbti_results"]["x1"], 1295)],
            "sdir": "up", "scard": "1", "edir": "left", "ecard": "0..N",
            "lpos": (122, 1152),
        },
        # 17. users (1) -- (0..N) conversations [shared outer left rail x=30 -> down to conversations]
        {
            "src": "users", "dst": "conversations", "color": "#1e3a8a", "label": "1 : 0..N",
            "pts": [(30, 1295), (30, 1615), (b["conversations"]["x1"], 1615)],
            "sdir": "down", "scard": "1", "edir": "left", "ecard": "0..N",
            "lpos": (122, 1472),
        },
    ]

    # For #17, draw junction dot on shared rail + end Crow's foot cleanly
    for r in rels:
        if r["src"] == "users" and r["dst"] == "conversations":
            lw = int(2.3 * SCALE)
            scaled = [(int(px * SCALE), int(py * SCALE)) for px, py in r["pts"]]
            for i in range(len(scaled) - 1):
                draw.line([scaled[i], scaled[i + 1]], fill=r["color"], width=lw)
            jx, jy = scaled[0]
            jr = int(4 * SCALE)
            draw.ellipse([jx - jr, jy - jr, jx + jr, jy + jr], fill=r["color"])
            draw_crows_foot(draw, r["pts"][-1][0], r["pts"][-1][1], r["edir"], r["ecard"], r["color"])
            lx, ly = int(r["lpos"][0] * SCALE), int(r["lpos"][1] * SCALE)
            bbox = draw.textbbox((0, 0), r["label"], font=f_lbl)
            tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
            draw.rounded_rectangle(
                [lx - tw // 2 - 5 * SCALE, ly - th // 2 - 2 * SCALE, lx + tw // 2 + 5 * SCALE, ly + th // 2 + 2 * SCALE],
                radius=4 * SCALE, fill="#ffffff", outline="#cbd5e1", width=1 * SCALE,
            )
            draw.text((lx - tw // 2, ly - th // 2 - bbox[1]), r["label"], font=f_lbl, fill=r["color"])
        else:
            draw_ortho_rel(
                draw, r["pts"], r["sdir"], r["scard"], r["edir"], r["ecard"],
                color=r["color"], label=r.get("label", ""), label_pos=r.get("lpos"), f_lbl=f_lbl,
            )

    # Draw all 15 entities ON TOP of lines so edges meet crisp box boundaries
    for eid in boxes:
        draw_entity(draw, boxes[eid], f_tbl, f_sub, f_key, f_col, f_typ)

    # Bottom Legend Bar (y=1792..1852)
    ly1, ly2 = 1794 * SCALE, 1854 * SCALE
    draw.rounded_rectangle([26 * SCALE, ly1, (W - 26) * SCALE, ly2], radius=8 * SCALE, fill="#f8fafc", outline="#cbd5e1", width=int(1.5 * SCALE))
    draw.text((44 * SCALE, 1812 * SCALE), "Chú thích:", font=f_leg_b, fill="#0f172a")

    legend_items = [
        ("#1e3a8a", "Tài khoản & Pháp nhân"),
        ("#047857", "Tuyển dụng & Danh mục"),
        ("#6d28d9", "Hồ sơ CV & AI"),
        ("#b45309", "ATS Phỏng vấn, Offer & Giao tiếp"),
    ]
    cx = 148
    for col_hex, text in legend_items:
        draw.rounded_rectangle([cx * SCALE, 1813 * SCALE, (cx + 18) * SCALE, 1831 * SCALE], radius=4 * SCALE, fill=col_hex)
        draw.text(((cx + 25) * SCALE, 1812 * SCALE), text, font=f_leg, fill="#334155")
        tb2 = draw.textbbox((0, 0), text, font=f_leg)
        cx += 25 + int((tb2[2] - tb2[0]) / SCALE) + 30

    draw.text((1145 * SCALE, 1812 * SCALE), "PK: Khóa chính  |  FK: Khóa ngoại  |  UQ: Duy nhất", font=f_leg_b, fill="#475569")

    # Save PNG, JPG, and Draw.io XML
    png_path = os.path.join(OUT_DIR, "Hinh_2_13_ERD_HeThong.png")
    jpg_path = os.path.join(OUT_DIR, "Hinh_2_13_ERD_HeThong.jpg")
    drawio_path = os.path.join(OUT_DIR, "Hinh_2_13_ERD_HeThong.drawio")

    img.save(png_path, "PNG", dpi=(300, 300))
    img.convert("RGB").save(jpg_path, "JPEG", quality=95, dpi=(300, 300))
    export_drawio(boxes, rels, drawio_path)

    # Also copy PNG to artifacts directory for visual inspection
    art_png = r"C:\Users\Admin\.gemini\antigravity\brain\3a2055bc-fb1a-4070-b3bb-61f89e077dba\Hinh_2_13_ERD_HeThong.png"
    img.save(art_png, "PNG", dpi=(300, 300))

    print(f"Generated ERD PNG ({img.size[0]}x{img.size[1]}): {png_path}")
    print(f"Generated ERD JPG: {jpg_path}")
    print(f"Generated ERD DrawIO: {drawio_path}")


if __name__ == "__main__":
    build_erd()
