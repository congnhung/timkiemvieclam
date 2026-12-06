# -*- coding: utf-8 -*-
"""
High-readability UML 2.5 Sequence Diagrams for A4 Word Thesis (Section 2.5).
Mapped 1-to-1 to Section 2.3 Use Case Specifications (Hinh 2.9 - 2.12).
- Large print-readable fonts (~8.0 - 9.2pt when embedded at 15.92cm A4 width)
- Standard UML 2.5 notation: Actor stickman, Lifelines, Activation Bars,
  Synchronous Calls, Dashed Returns, Self-calls, Combined Fragments (opt / alt)
- Multi-line message support with automatic zero-overflow checking
- Zero brand names (no TopWork)
"""
import os
import xml.etree.ElementTree as ET
from PIL import Image, ImageDraw, ImageFont

OUT_DIR = r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM\diagrams"
os.makedirs(OUT_DIR, exist_ok=True)

SCALE = 2  # 2x supersampling -> razor-sharp anti-aliased print output


def load_font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    candidates = (
        [r"C:\Windows\Fonts\segoeuib.ttf", r"C:\Windows\Fonts\arialbd.ttf"]
        if bold
        else [r"C:\Windows\Fonts\segoeui.ttf", r"C:\Windows\Fonts\arial.ttf"]
    )
    for path in candidates:
        if os.path.exists(path):
            return ImageFont.truetype(path, size * SCALE)
    return ImageFont.load_default()


class SequenceCanvas:
    def __init__(
        self,
        width: int,
        height: int,
        title: str,
        participants: list[dict],
        font_msg_sz: int = 19,
        font_head_sz: int = 19,
        font_frag_sz: int = 17,
        font_title_sz: int = 24,
    ):
        self.w = width
        self.h = height
        self.title = title
        self.participants = participants
        self.header_top = 84
        self.header_bottom = 176
        self.lifeline_bottom = height - 34

        self.img = Image.new("RGB", (width * SCALE, height * SCALE), "#ffffff")
        self.draw = ImageDraw.Draw(self.img)

        self.f_title = load_font(font_title_sz, bold=True)
        self.f_head = load_font(font_head_sz, bold=True)
        self.f_msg = load_font(font_msg_sz, bold=True)
        self.f_msg_reg = load_font(font_msg_sz, bold=False)
        self.f_frag = load_font(font_frag_sz, bold=True)

        # Evenly spaced lifeline X centers
        n = len(participants)
        left_pad = 112 if participants[0].get("kind") == "actor" else 142
        right_pad = 148
        usable = width - left_pad - right_pad
        step = usable / (n - 1) if n > 1 else 0
        self.px = {}
        self.pmeta = {}
        for i, p in enumerate(participants):
            cx = int(round(left_pad + i * step))
            self.px[p["id"]] = cx
            self.pmeta[p["id"]] = p

        self._fragments = []
        self._activations = []
        self._messages = []
        self._cell_id = 2

    def _next_id(self) -> str:
        cid = str(self._cell_id)
        self._cell_id += 1
        return cid

    def add_fragment(
        self,
        kind: str,
        x_left: int,
        x_right: int,
        y_top: int,
        y_bottom: int,
        guard_top: str,
        dividers: list[tuple[int, str]] | None = None,
        border_color: str = "#475569",
        fill_color: str = "#f8fafc",
        tag_bg: str = "#e2e8f0",
    ):
        self._fragments.append({
            "kind": kind,
            "x1": x_left,
            "x2": x_right,
            "y1": y_top,
            "y2": y_bottom,
            "guard_top": guard_top,
            "dividers": dividers or [],
            "border": border_color,
            "fill": fill_color,
            "tag_bg": tag_bg,
        })

    def add_activation(self, pid: str, y1: int, y2: int, color: str | None = None, fill: str | None = None):
        meta = self.pmeta[pid]
        self._activations.append({
            "pid": pid,
            "y1": y1,
            "y2": y2,
            "color": color or meta["color"],
            "fill": fill or meta["bg"],
        })

    def add_msg(
        self,
        src: str,
        dst: str,
        y: int,
        label: str,
        dashed: bool = False,
        color: str = "#1e293b",
        label_dx: int = 0,
        label_dy: int = 0,
    ):
        self._messages.append({
            "type": "self" if src == dst else "arrow",
            "src": src,
            "dst": dst,
            "y": y,
            "label": label,
            "dashed": dashed,
            "color": color,
            "label_dx": label_dx,
            "label_dy": label_dy,
        })

    def _draw_dashed_line(self, x1, y1, x2, y2, color, width, dash=10, gap=7):
        s = SCALE
        dx, dy = x2 - x1, y2 - y1
        dist = (dx * dx + dy * dy) ** 0.5
        if dist == 0:
            return
        ux, uy = dx / dist, dy / dist
        pos = 0.0
        while pos < dist:
            end = min(pos + dash, dist)
            self.draw.line(
                [(x1 + ux * pos) * s, (y1 + uy * pos) * s, (x1 + ux * end) * s, (y1 + uy * end) * s],
                fill=color,
                width=width * s,
            )
            pos += dash + gap

    def _draw_actor(self, cx: int, label: str, color: str):
        s = SCALE
        head_r = 14
        head_cy = self.header_top + 16
        self.draw.ellipse(
            [(cx - head_r) * s, (head_cy - head_r) * s, (cx + head_r) * s, (head_cy + head_r) * s],
            fill="#ffffff",
            outline=color,
            width=3 * s,
        )
        neck_y = head_cy + head_r
        hip_y = neck_y + 24
        arm_y = neck_y + 10
        foot_y = hip_y + 18
        self.draw.line([cx * s, neck_y * s, cx * s, hip_y * s], fill=color, width=3 * s)
        self.draw.line([(cx - 18) * s, arm_y * s, (cx + 18) * s, arm_y * s], fill=color, width=3 * s)
        self.draw.line([cx * s, hip_y * s, (cx - 14) * s, foot_y * s], fill=color, width=3 * s)
        self.draw.line([cx * s, hip_y * s, (cx + 14) * s, foot_y * s], fill=color, width=3 * s)

        lines = label.split("\n")
        cur_y = (foot_y + 6) * s
        for ln in lines:
            bb = self.draw.textbbox((0, 0), ln, font=self.f_head)
            lw, lh = bb[2] - bb[0], bb[3] - bb[1]
            self.draw.text((cx * s - lw // 2, cur_y), ln, fill=color, font=self.f_head)
            cur_y += lh + 4 * s

    def _draw_box_header(self, cx: int, label: str, color: str, bg: str, box_w: int = 248, box_h: int = 76):
        s = SCALE
        x1, x2 = cx - box_w // 2, cx + box_w // 2
        y1, y2 = self.header_top + 6, self.header_top + 6 + box_h
        self.draw.rounded_rectangle([(x1 + 2) * s, (y1 + 3) * s, (x2 + 2) * s, (y2 + 3) * s], radius=10 * s, fill="#e2e8f0")
        self.draw.rounded_rectangle([x1 * s, y1 * s, x2 * s, y2 * s], radius=10 * s, fill=bg, outline=color, width=3 * s)
        self.draw.rounded_rectangle([x1 * s + 2, y1 * s + 2, x2 * s - 2, (y1 + 9) * s], radius=4 * s, fill=color)

        lines = label.split("\n")
        lws, lhs = [], []
        for ln in lines:
            bb = self.draw.textbbox((0, 0), ln, font=self.f_head)
            lws.append(bb[2] - bb[0])
            lhs.append(bb[3] - bb[1])
        gap = 5 * s
        total_h = sum(lhs) + gap * (len(lines) - 1)
        cur_y = ((y1 + 6 + y2) // 2) * s - total_h // 2 - 2 * s
        for ln, lw, lh in zip(lines, lws, lhs):
            if lw > (box_w - 14) * s:
                print(f"[WARN] Header overflow '{ln}': {lw/s:.0f} > {box_w-14}")
            self.draw.text((cx * s - lw // 2, cur_y), ln, fill="#0f172a", font=self.f_head)
            cur_y += lh + gap

    def _draw_arrow_head(self, x: int, y: int, direction: int, color: str, open_head: bool = False):
        s = SCALE
        sz = 12
        tip = (x * s, y * s)
        p1 = ((x - direction * sz) * s, (y - 6) * s)
        p2 = ((x - direction * sz) * s, (y + 6) * s)
        if open_head:
            self.draw.line([p1, tip, p2], fill=color, width=3 * s)
        else:
            self.draw.polygon([tip, p1, p2], fill=color)

    def _render_all(self):
        s = SCALE
        self.draw.rectangle([10 * s, 10 * s, (self.w - 10) * s, (self.h - 10) * s], fill="#ffffff", outline="#cbd5e1", width=2 * s)

        # Title pill
        tw_bb = self.draw.textbbox((0, 0), self.title, font=self.f_title)
        tw, th = tw_bb[2] - tw_bb[0], tw_bb[3] - tw_bb[1]
        tx1 = max(24 * s, (self.w * s - tw) // 2 - 26 * s)
        tx2 = min((self.w - 24) * s, (self.w * s + tw) // 2 + 26 * s)
        ty1, ty2 = 20 * s, 70 * s
        self.draw.rounded_rectangle([tx1, ty1, tx2, ty2], radius=8 * s, fill="#f8fafc", outline="#64748b", width=2 * s)
        self.draw.text(((self.w * s - tw) // 2, ty1 + (ty2 - ty1 - th) // 2 - 2 * s), self.title, fill="#0f172a", font=self.f_title)

        # 1. Fragment background fills
        for f in self._fragments:
            self.draw.rectangle([f["x1"] * s, f["y1"] * s, f["x2"] * s, f["y2"] * s], fill=f["fill"])

        # 2. Vertical dashed lifelines
        for p in self.participants:
            cx = self.px[p["id"]]
            start_y = self.header_bottom + 18 if p.get("kind") == "actor" else self.header_top + 82
            self._draw_dashed_line(cx, start_y, cx, self.lifeline_bottom, "#94a3b8", 2, dash=10, gap=7)
            self.draw.line([(cx - 12) * s, self.lifeline_bottom * s, (cx + 12) * s, self.lifeline_bottom * s], fill="#94a3b8", width=3 * s)

        # 3. Participant headers
        n = len(self.participants)
        box_w = 258 if n <= 4 else 248
        for p in self.participants:
            cx = self.px[p["id"]]
            if p.get("kind") == "actor":
                self._draw_actor(cx, p["label"], p["color"])
            else:
                self._draw_box_header(cx, p["label"], p["color"], p["bg"], box_w=p.get("w", box_w), box_h=76)

        # 4. Fragment borders & dashed dividers (no 'alt'/'opt' pentagon tag — clean Vietnamese condition pills only)
        for f in self._fragments:
            x1, y1, x2, y2 = f["x1"], f["y1"], f["x2"], f["y2"]
            self.draw.rectangle([x1 * s, y1 * s, x2 * s, y2 * s], outline=f["border"], width=2 * s)
            for div_y, _ in f["dividers"]:
                self._draw_dashed_line(x1, div_y, x2, div_y, f["border"], 2, dash=12, gap=8)

        # 5. Activation bars
        bar_hw = 7
        for a in self._activations:
            cx = self.px[a["pid"]]
            self.draw.rectangle(
                [(cx - bar_hw) * s, a["y1"] * s, (cx + bar_hw) * s, a["y2"] * s],
                fill=a["fill"],
                outline=a["color"],
                width=2 * s,
            )

        # 6. Fragment condition pills (cleanly to the right of actor lifeline AND on top of any bar)
        actor_clear_x = self.px[self.participants[0]["id"]] + bar_hw + 14
        for f in self._fragments:
            x1, y1 = f["x1"], f["y1"]
            guard_x = max(x1 + 16, actor_clear_x)
            if f["guard_top"]:
                gb = self.draw.textbbox((0, 0), f["guard_top"], font=self.f_frag)
                gw, gh = gb[2] - gb[0], gb[3] - gb[1]
                gx, gy = guard_x * s, (y1 + 6) * s
                self.draw.rounded_rectangle([gx - 6 * s, gy - 2 * s, gx + gw + 6 * s, gy + gh + 4 * s], radius=4 * s, fill="#ffffff")
                self.draw.text((gx, gy), f["guard_top"], fill=f["border"], font=self.f_frag)

            for div_y, div_guard in f["dividers"]:
                if div_guard:
                    gb = self.draw.textbbox((0, 0), div_guard, font=self.f_frag)
                    gw, gh = gb[2] - gb[0], gb[3] - gb[1]
                    gx, gy = guard_x * s, (div_y + 6) * s
                    self.draw.rounded_rectangle([gx - 6 * s, gy - 2 * s, gx + gw + 6 * s, gy + gh + 4 * s], radius=4 * s, fill="#ffffff")
                    self.draw.text((gx, gy), div_guard, fill=f["border"], font=self.f_frag)

        # 7. Messages
        for m in self._messages:
            y = m["y"]
            color = m["color"]
            font = self.f_msg_reg if m["dashed"] else self.f_msg
            lines = m["label"].split("\n")
            lws, lhs = [], []
            for ln in lines:
                bb = self.draw.textbbox((0, 0), ln, font=font)
                lws.append(bb[2] - bb[0])
                lhs.append(bb[3] - bb[1])
            line_gap = 4 * s
            max_w = max(lws)
            total_h = sum(lhs) + line_gap * (len(lines) - 1)

            if m["type"] == "self":
                cx = self.px[m["src"]]
                loop_w = 52
                loop_h = 34
                x_start = cx + bar_hw
                self.draw.line([x_start * s, y * s, (x_start + loop_w) * s, y * s], fill=color, width=3 * s)
                self.draw.line([(x_start + loop_w) * s, y * s, (x_start + loop_w) * s, (y + loop_h) * s], fill=color, width=3 * s)
                self.draw.line([(x_start + loop_w) * s, (y + loop_h) * s, x_start * s, (y + loop_h) * s], fill=color, width=3 * s)
                self._draw_arrow_head(x_start, y + loop_h, -1, color, open_head=False)

                tx = (x_start + loop_w + 10) * s + m["label_dx"] * s
                ty = (y + loop_h // 2) * s - total_h // 2 + m["label_dy"] * s
                self.draw.rounded_rectangle([tx - 6 * s, ty - 4 * s, tx + max_w + 6 * s, ty + total_h + 4 * s], radius=5 * s, fill="#ffffff")
                cur_y = ty
                for ln, lh in zip(lines, lhs):
                    self.draw.text((tx, cur_y), ln, fill=color, font=font)
                    cur_y += lh + line_gap
            else:
                sx = self.px[m["src"]]
                dx = self.px[m["dst"]]
                direction = 1 if dx > sx else -1
                x_from = sx + direction * bar_hw
                x_to = dx - direction * bar_hw

                if m["dashed"]:
                    self._draw_dashed_line(x_from, y, x_to - direction * 6, y, color, 3, dash=10, gap=6)
                else:
                    self.draw.line([x_from * s, y * s, (x_to - direction * 8) * s, y * s], fill=color, width=3 * s)
                self._draw_arrow_head(x_to, y, direction, color, open_head=m["dashed"])

                span = abs(x_to - x_from)
                if max_w / s > span - 10:
                    print(f"[WARN] Msg wider than span '{m['label'].replace(chr(10),' / ')}': {max_w/s:.0f} > {span-10}")

                mid_x = ((x_from + x_to) // 2 + m["label_dx"]) * s
                bottom_text_y = (y - 9 + m["label_dy"]) * s
                top_text_y = bottom_text_y - total_h
                pad_x, pad_y = 6 * s, 3 * s
                self.draw.rounded_rectangle(
                    [mid_x - max_w // 2 - pad_x, top_text_y - pad_y, mid_x + max_w // 2 + pad_x, bottom_text_y + pad_y],
                    radius=5 * s,
                    fill="#ffffff",
                )
                cur_y = top_text_y
                for ln, lw, lh in zip(lines, lws, lhs):
                    self.draw.text((mid_x - lw // 2, cur_y), ln, fill=color, font=font)
                    cur_y += lh + line_gap

    def save(self, basename: str):
        self._render_all()
        png_path = os.path.join(OUT_DIR, f"{basename}.png")
        jpg_path = os.path.join(OUT_DIR, f"{basename}.jpg")
        drawio_path = os.path.join(OUT_DIR, f"{basename}.drawio")

        self.img.save(png_path, "PNG", dpi=(300, 300))
        self.img.save(jpg_path, "JPEG", quality=96, dpi=(300, 300))
        self._save_drawio(drawio_path)
        print(f"Saved: {png_path} ({self.w}x{self.h})")

    def _save_drawio(self, path: str):
        mxfile = ET.Element("mxfile", host="app.diagrams.net")
        diagram = ET.SubElement(mxfile, "diagram", name="SequenceDiagram")
        model = ET.SubElement(diagram, "mxGraphModel", dx="1422", dy="900", grid="1", gridSize="10", pageWidth=str(self.w), pageHeight=str(self.h))
        root = ET.SubElement(model, "root")
        ET.SubElement(root, "mxCell", id="0")
        ET.SubElement(root, "mxCell", id="1", parent="0")
        for p in self.participants:
            cx = self.px[p["id"]]
            cell = ET.SubElement(
                root, "mxCell", id=self._next_id(), value=p["label"].replace("\n", " "),
                style=f"shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;fillColor={p['bg']};strokeColor={p['color']};fontStyle=1;",
                vertex="1", parent="1",
            )
            geom = ET.SubElement(cell, "mxGeometry", x=str(cx - 80), y=str(self.header_top), width="160", height=str(self.lifeline_bottom - self.header_top))
            geom.set("as", "geometry")
        for m in self._messages:
            sx = self.px[m["src"]]
            dx = self.px[m["dst"]]
            dashed = "1" if m["dashed"] else "0"
            cell = ET.SubElement(
                root, "mxCell", id=self._next_id(), value=m["label"].replace("\n", " "),
                style=f"html=1;verticalAlign=bottom;dashed={dashed};strokeColor={m['color']};fontStyle=1;",
                edge="1", parent="1",
            )
            geom = ET.SubElement(cell, "mxGeometry", relative="1")
            geom.set("as", "geometry")
            sp = ET.SubElement(geom, "mxPoint", x=str(sx), y=str(m["y"]))
            sp.set("as", "sourcePoint")
            tp = ET.SubElement(geom, "mxPoint", x=str(dx), y=str(m["y"]))
            tp.set("as", "targetPoint")
        ET.ElementTree(mxfile).write(path, encoding="utf-8", xml_declaration=True)


# ==============================================================================
# 1. HÌNH 2.9 — BIỂU ĐỒ TUẦN TỰ: ĐĂNG TIN TUYỂN DỤNG (TÍCH HỢP AI SINH JD)
# Maps directly to Section 2.3.1
# ==============================================================================
def build_seq_job_posting():
    participants = [
        {"id": "emp", "label": "Nhà tuyển dụng", "kind": "actor", "color": "#15803d", "bg": "#dcfce7"},
        {"id": "ui", "label": "Giao diện\nĐăng tin mới", "kind": "box", "color": "#0f766e", "bg": "#ccfbf1"},
        {"id": "ctrl", "label": "AccountController\n& AiAssistant", "kind": "box", "color": "#1d4ed8", "bg": "#dbeafe"},
        {"id": "ai", "label": "Dịch vụ\nGemini AI", "kind": "box", "color": "#7e22ce", "bg": "#f3e8ff"},
        {"id": "db", "label": "Cơ sở dữ liệu\n(jobs)", "kind": "box", "color": "#0369a1", "bg": "#e0f2fe"},
    ]
    c = SequenceCanvas(
        1560, 1620,
        "BIỂU ĐỒ TUẦN TỰ CHỨC NĂNG ĐĂNG TIN TUYỂN DỤNG (TÍCH HỢP AI SINH JD)",
        participants,
        font_msg_sz=19, font_head_sz=19, font_frag_sz=17, font_title_sz=24,
    )

    c.add_fragment(
        "opt", x_left=44, x_right=1218, y_top=464, y_bottom=838,
        guard_top="[Tùy chọn: Sinh JD bằng AI]",
        border_color="#7e22ce", fill_color="#faf5ff", tag_bg="#f3e8ff",
    )
    c.add_fragment(
        "alt", x_left=44, x_right=1512, y_top=1076, y_bottom=1544,
        guard_top="[Thiếu trường / Hạn nộp < hiện tại]",
        dividers=[(1244, "[Dữ liệu hợp lệ]")],
        border_color="#1d4ed8", fill_color="#f8fafc", tag_bg="#dbeafe",
    )

    c.add_activation("emp", 232, 1510)
    c.add_activation("ui", 236, 338)
    c.add_activation("ui", 392, 444)
    c.add_activation("ui", 530, 814)
    c.add_activation("ctrl", 582, 764)
    c.add_activation("ai", 628, 714)
    c.add_activation("ui", 884, 1510)
    c.add_activation("ctrl", 960, 1466)
    c.add_activation("db", 1322, 1396)

    c.add_msg("emp", "ui", 252, "1. Truy cập trang Đăng tin mới")
    c.add_msg("ui", "emp", 328, "2. Hiển thị biểu mẫu\ntạo tin tuyển dụng", dashed=True, color="#475569")
    c.add_msg("emp", "ui", 424, "3. Nhập Chức danh, Cấp bậc,\nNgành nghề & Địa điểm")

    # opt [AI JD]
    c.add_msg("emp", "ui", 542, "4. Nhấn 'Sinh JD bằng AI'", color="#7e22ce")
    c.add_msg("ui", "ctrl", 592, "5. Gửi POST /ai/generate-jd", color="#7e22ce")
    c.add_msg("ctrl", "ai", 638, "6. Gửi prompt sinh JD", color="#7e22ce")
    c.add_msg("ai", "ctrl", 708, "7. Trả Mô tả, Yêu cầu,\nQuyền lợi (JSON)", dashed=True, color="#7e22ce")
    c.add_msg("ctrl", "ui", 758, "8. Trả nội dung JD chuẩn hóa", dashed=True, color="#7e22ce")
    c.add_msg("ui", "emp", 808, "9. Tự động điền vào biểu mẫu", dashed=True, color="#7e22ce")

    # Submit
    c.add_msg("emp", "ui", 906, "10. Chỉnh lương, hạn nộp &\nnhấn 'Đăng bài'")
    c.add_msg("ui", "ctrl", 972, "11. Gửi POST /save-job")
    c.add_msg("ctrl", "ctrl", 996, "12. Kiểm tra dữ liệu\n(Validation & Hạn nộp)", color="#1d4ed8")

    # alt invalid
    c.add_msg("ctrl", "ui", 1144, "13a. Trả lỗi kiểm tra dữ liệu", dashed=True, color="#dc2626")
    c.add_msg("ui", "emp", 1208, "14a. Báo lỗi cụ thể &\ngiữ lại dữ liệu đã nhập", dashed=True, color="#dc2626")

    # alt valid
    c.add_msg("ctrl", "db", 1330, "13b. INSERT bản ghi tin mới\nvào bảng jobs", color="#15803d")
    c.add_msg("db", "ctrl", 1392, "14b. Xác nhận lưu thành công (job_id)", dashed=True, color="#15803d")
    c.add_msg("ctrl", "ui", 1452, "15b. Trả kết quả thành công", dashed=True, color="#15803d")
    c.add_msg("ui", "emp", 1506, "16b. Hiển thị thông báo\nđăng tin thành công", dashed=True, color="#15803d")

    c.save("Hinh_2_9_Sequence_DangTin_AI")


# ==============================================================================
# 2. HÌNH 2.10 — BIỂU ĐỒ TUẦN TỰ: ỨNG TUYỂN VIỆC LÀM & AI CV MATCH SCORE
# Maps directly to Section 2.3.2
# ==============================================================================
def build_seq_apply_ai_match():
    participants = [
        {"id": "cand", "label": "Ứng viên", "kind": "actor", "color": "#7e22ce", "bg": "#f3e8ff"},
        {"id": "ui", "label": "Trang Chi tiết\nviệc làm", "kind": "box", "color": "#0f766e", "bg": "#ccfbf1"},
        {"id": "ctrl", "label": "JobsController\n& AI Match", "kind": "box", "color": "#1d4ed8", "bg": "#dbeafe"},
        {"id": "ai", "label": "Dịch vụ\nGemini AI", "kind": "box", "color": "#9333ea", "bg": "#f3e8ff"},
        {"id": "db", "label": "CSDL & Thông báo\n(job_applications)", "kind": "box", "color": "#0369a1", "bg": "#e0f2fe"},
    ]
    c = SequenceCanvas(
        1560, 1680,
        "BIỂU ĐỒ TUẦN TỰ ỨNG TUYỂN VIỆC LÀM VÀ CHẤM ĐIỂM AI CV MATCH SCORE",
        participants,
        font_msg_sz=19, font_head_sz=19, font_frag_sz=17, font_title_sz=23,
    )

    c.add_fragment(
        "alt", x_left=44, x_right=1512, y_top=1076, y_bottom=1608,
        guard_top="[Đã nộp hồ sơ tin này trước đó]",
        dividers=[(1244, "[Chưa ứng tuyển — Hợp lệ]")],
        border_color="#1d4ed8", fill_color="#f8fafc", tag_bg="#dbeafe",
    )

    c.add_activation("cand", 232, 1574)
    c.add_activation("ui", 236, 676)
    c.add_activation("ctrl", 292, 626)
    c.add_activation("db", 342, 412)
    c.add_activation("ai", 470, 550)
    c.add_activation("ui", 734, 824)
    c.add_activation("ui", 884, 1574)
    c.add_activation("ctrl", 936, 1528)
    c.add_activation("db", 988, 1044)
    c.add_activation("db", 1320, 1468)

    # Phase 1: View job & AI Match Score
    c.add_msg("cand", "ui", 252, "1. Mở trang chi tiết việc làm")
    c.add_msg("ui", "ctrl", 302, "2. Yêu cầu dữ liệu tin & AI")
    c.add_msg("ctrl", "db", 350, "3. Truy vấn thông tin tin đăng & CV mặc định")
    c.add_msg("db", "ctrl", 408, "4. Trả dữ liệu JD và nội dung CV", dashed=True, color="#475569")
    c.add_msg("ctrl", "ai", 478, "5. Gửi JD & CV tính độ phù hợp", color="#7e22ce")
    c.add_msg("ai", "ctrl", 548, "6. Trả % phù hợp, điểm mạnh\n& gợi ý trau dồi kỹ năng", dashed=True, color="#7e22ce")
    c.add_msg("ctrl", "ui", 614, "7. Trả dữ liệu trang &\nkết quả AI Match", dashed=True, color="#475569")
    c.add_msg("ui", "cand", 672, "8. Hiển thị khung AI CV\nMatch Score (%)", dashed=True, color="#475569")

    # Phase 2: Apply
    c.add_msg("cand", "ui", 748, "9. Nhấn 'Ứng tuyển ngay'")
    c.add_msg("ui", "cand", 818, "10. Mở Modal chọn CV Online\nhoặc tải file PDF", dashed=True, color="#475569")
    c.add_msg("cand", "ui", 894, "11. Chọn CV & nhấn 'Gửi hồ sơ'")
    c.add_msg("ui", "ctrl", 944, "12. Gửi POST /apply-job")
    c.add_msg("ctrl", "db", 994, "13. Kiểm tra trùng lặp (user_id, job_id)")
    c.add_msg("db", "ctrl", 1042, "14. Trả kết quả kiểm tra tồn tại", dashed=True, color="#475569")

    # alt duplicate
    c.add_msg("ctrl", "ui", 1152, "15a. Trả lỗi đã ứng tuyển", dashed=True, color="#dc2626")
    c.add_msg("ui", "cand", 1208, "16a. Thông báo 'Hồ sơ đã tồn tại'", dashed=True, color="#dc2626")

    # alt valid
    c.add_msg("ctrl", "db", 1326, "15b. INSERT job_applications (status = 0)", color="#15803d")
    c.add_msg("ctrl", "db", 1392, "16b. Lưu thông báo & gửi Gmail tới NTD", color="#15803d")
    c.add_msg("db", "ctrl", 1456, "17b. Xác nhận lưu hồ sơ thành công", dashed=True, color="#15803d")
    c.add_msg("ctrl", "ui", 1516, "18b. Trả kết quả nộp đơn", dashed=True, color="#15803d")
    c.add_msg("ui", "cand", 1570, "19b. Thông báo thành công &\ncập nhật trạng thái nút", dashed=True, color="#15803d")

    c.save("Hinh_2_10_Sequence_UngTuyen_AIMatch")


# ==============================================================================
# 3. HÌNH 2.11 — BIỂU ĐỒ TUẦN TỰ: QUẢN LÝ TÀI KHOẢN NGƯỜI DÙNG (ADMIN)
# Maps directly to Section 2.3.3
# ==============================================================================
def build_seq_admin_users():
    participants = [
        {"id": "adm", "label": "Quản trị viên\n(Admin)", "kind": "actor", "color": "#1d4ed8", "bg": "#dbeafe"},
        {"id": "ui", "label": "Giao diện\nQuản lý người dùng", "kind": "box", "color": "#0f766e", "bg": "#ccfbf1"},
        {"id": "ctrl", "label": "UserController\n(Admin)", "kind": "box", "color": "#7e22ce", "bg": "#f3e8ff"},
        {"id": "db", "label": "Cơ sở dữ liệu\n(users)", "kind": "box", "color": "#0369a1", "bg": "#e0f2fe"},
    ]
    c = SequenceCanvas(
        1360, 1540,
        "BIỂU ĐỒ TUẦN TỰ CHỨC NĂNG QUẢN LÝ TÀI KHOẢN NGƯỜI DÙNG",
        participants,
        font_msg_sz=19, font_head_sz=19, font_frag_sz=17, font_title_sz=24,
    )

    c.add_fragment(
        "alt", x_left=44, x_right=1314, y_top=680, y_bottom=972,
        guard_top="[Không tìm thấy tài khoản]",
        dividers=[(826, "[Tìm thấy danh sách tài khoản]")],
        border_color="#1d4ed8", fill_color="#f8fafc", tag_bg="#dbeafe",
    )

    c.add_activation("adm", 232, 1464)
    c.add_activation("ui", 236, 482)
    c.add_activation("ctrl", 282, 434)
    c.add_activation("db", 330, 400)

    c.add_activation("ui", 528, 952)
    c.add_activation("ctrl", 574, 906)
    c.add_activation("db", 616, 660)

    c.add_activation("ui", 1020, 1464)
    c.add_activation("ctrl", 1218, 1420)
    c.add_activation("db", 1280, 1358)

    # Phase 1: Load users list
    c.add_msg("adm", "ui", 246, "1. Chọn 'Quản lý người dùng'")
    c.add_msg("ui", "ctrl", 290, "2. Yêu cầu GET /admin/users")
    c.add_msg("ctrl", "db", 346, "3. SELECT ID, Tên, Email,\nVai trò, Trạng thái (users)")
    c.add_msg("db", "ctrl", 394, "4. Trả danh sách tài khoản", dashed=True, color="#475569")
    c.add_msg("ctrl", "ui", 430, "5. Truyền dữ liệu lên giao diện", dashed=True, color="#475569")
    c.add_msg("ui", "adm", 474, "6. Hiển thị danh sách người dùng", dashed=True, color="#475569")

    # Phase 2: Search
    c.add_msg("adm", "ui", 538, "7. Nhập từ khóa (Email / Tên)")
    c.add_msg("ui", "ctrl", 580, "8. Gửi yêu cầu tìm kiếm")
    c.add_msg("ctrl", "db", 622, "9. SELECT users WHERE email/name")
    c.add_msg("db", "ctrl", 658, "10. Trả kết quả truy vấn", dashed=True, color="#475569")

    # alt search result
    c.add_msg("ctrl", "ui", 748, "11a. Trả danh sách rỗng", dashed=True, color="#d97706")
    c.add_msg("ui", "adm", 796, "12a. Báo 'Không có dữ liệu'", dashed=True, color="#d97706")

    c.add_msg("ctrl", "ui", 898, "11b. Trả bản ghi phù hợp", dashed=True, color="#15803d")
    c.add_msg("ui", "adm", 946, "12b. Hiển thị tài khoản tìm thấy", dashed=True, color="#15803d")

    # Phase 3: Lock / Delete
    c.add_msg("adm", "ui", 1054, "13. Chọn tài khoản &\nnhấn 'Khóa / Xóa'")
    c.add_msg("ui", "adm", 1106, "14. Hiển thị hộp thoại xác nhận", dashed=True, color="#475569")
    c.add_msg("adm", "ui", 1168, "15. Chọn 'Đồng ý' xác nhận", color="#dc2626")
    c.add_msg("ui", "ctrl", 1226, "16. Gửi yêu cầu khóa / xóa", color="#dc2626")
    c.add_msg("ctrl", "db", 1296, "17. UPDATE trạng thái /\nDELETE bản ghi bảng users", color="#dc2626")
    c.add_msg("db", "ctrl", 1354, "18. Xác nhận cập nhật thành công", dashed=True, color="#15803d")
    c.add_msg("ctrl", "ui", 1412, "19. Trả kết quả & tải lại DS", dashed=True, color="#15803d")
    c.add_msg("ui", "adm", 1460, "20. Cập nhật bảng & báo thành công", dashed=True, color="#15803d")

    c.save("Hinh_2_11_Sequence_QuanLyTaiKhoan")


# ==============================================================================
# 4. HÌNH 2.12 — BIỂU ĐỒ TUẦN TỰ: VISUAL ATS PIPELINE & LÊN LỊCH PHỎNG VẤN
# Maps directly to Section 2.3.4
# ==============================================================================
def build_seq_ats_interview():
    participants = [
        {"id": "emp", "label": "Nhà tuyển dụng", "kind": "actor", "color": "#15803d", "bg": "#dcfce7"},
        {"id": "ui", "label": "Giao diện\nATS & Hẹn lịch", "kind": "box", "color": "#0f766e", "bg": "#ccfbf1"},
        {"id": "ctrl", "label": "Recruitment\nController", "kind": "box", "color": "#1d4ed8", "bg": "#dbeafe"},
        {"id": "db", "label": "CSDL (applications,\ninterviews)", "kind": "box", "color": "#0369a1", "bg": "#e0f2fe"},
        {"id": "mail", "label": "Thông báo &\nGmail SMTP", "kind": "box", "color": "#b45309", "bg": "#fef3c7"},
    ]
    c = SequenceCanvas(
        1560, 1740,
        "BIỂU ĐỒ TUẦN TỰ QUẢN LÝ TIẾN TRÌNH ỨNG VIÊN (ATS) VÀ LÊN LỊCH PHỎNG VẤN",
        participants,
        font_msg_sz=19, font_head_sz=19, font_frag_sz=17, font_title_sz=23,
    )

    c.add_fragment(
        "opt", x_left=44, x_right=556, y_top=688, y_bottom=838,
        guard_top="[Tùy chọn: Mời phỏng vấn]",
        border_color="#7e22ce", fill_color="#faf5ff", tag_bg="#f3e8ff",
    )
    c.add_fragment(
        "alt", x_left=44, x_right=1512, y_top=1064, y_bottom=1664,
        guard_top="[Thiếu thời gian / link họp]",
        dividers=[(1244, "[Thông tin xử lý & lịch hẹn hợp lệ]")],
        border_color="#1d4ed8", fill_color="#f8fafc", tag_bg="#dbeafe",
    )

    c.add_activation("emp", 232, 1630)
    c.add_activation("ui", 236, 526)
    c.add_activation("ctrl", 296, 476)
    c.add_activation("db", 350, 424)

    c.add_activation("ui", 588, 1630)
    c.add_activation("ctrl", 956, 1586)
    c.add_activation("db", 1326, 1408)
    c.add_activation("mail", 1456, 1532)

    # Phase 1: View CV -> auto mark viewed
    c.add_msg("emp", "ui", 252, "1. Mở DS ứng viên & xem CV")
    c.add_msg("ui", "ctrl", 308, "2. Yêu cầu xem CV Online\nhoặc tệp đính kèm")
    c.add_msg("ctrl", "db", 362, "3. Truy xuất CV &\nUPDATE is_viewed = 1")
    c.add_msg("db", "ctrl", 422, "4. Trả nội dung CV (Đã xem)", dashed=True, color="#475569")
    c.add_msg("ctrl", "ui", 470, "5. Trả dữ liệu hồ sơ CV", dashed=True, color="#475569")
    c.add_msg("ui", "emp", 520, "6. Hiển thị CV & nhãn 'Đã xem'", dashed=True, color="#475569")

    # Phase 2: Process & Schedule modal
    c.add_msg("emp", "ui", 614, "7. Nhấn 'Xử lý & Hẹn lịch'\n-> Chọn trạng thái mới")
    c.add_msg("emp", "ui", 794, "8. Nhập thời gian, hình thức,\nđịa điểm & người liên hệ", color="#7e22ce")
    c.add_msg("emp", "ui", 894, "9. Nhấn 'Lưu & Gửi thông báo'")
    c.add_msg("ui", "ctrl", 964, "10. Gửi POST cập nhật\ntrạng thái & lịch PV")
    c.add_msg("ctrl", "ctrl", 988, "11. Kiểm tra dữ liệu lịch hẹn\n(Thời gian, Link / Địa điểm)", color="#1d4ed8")

    # alt missing info
    c.add_msg("ctrl", "ui", 1152, "12a. Trả lỗi thiếu thời gian /\nlink phòng họp", dashed=True, color="#dc2626")
    c.add_msg("ui", "emp", 1216, "13a. Cảnh báo yêu cầu\nbổ sung thông tin", dashed=True, color="#dc2626")

    # alt valid
    c.add_msg("ctrl", "db", 1340, "12b. UPDATE job_applications\n& INSERT interviews", color="#15803d")
    c.add_msg("db", "ctrl", 1404, "13b. Xác nhận lưu thành công", dashed=True, color="#15803d")
    c.add_msg("ctrl", "mail", 1464, "14b. Tạo thông báo & gửi Gmail mời UV (ghi email_logs)", color="#b45309")
    c.add_msg("mail", "ctrl", 1524, "15b. Xác nhận gửi thông báo & Gmail thành công", dashed=True, color="#b45309")
    c.add_msg("ctrl", "ui", 1578, "16b. Phản hồi cập nhật hoàn tất", dashed=True, color="#15803d")
    c.add_msg("ui", "emp", 1628, "17b. Cập nhật bảng ATS &\nbáo thành công", dashed=True, color="#15803d")

    c.save("Hinh_2_12_Sequence_ATS_PhongVan")


if __name__ == "__main__":
    build_seq_job_posting()
    build_seq_apply_ai_match()
    build_seq_admin_users()
    build_seq_ats_interview()
    print("ALL 4 SEQUENCE DIAGRAMS GENERATED.")
