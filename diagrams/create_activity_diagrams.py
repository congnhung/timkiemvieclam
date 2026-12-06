# -*- coding: utf-8 -*-
"""
High-readability UML 2.5 Swimlane Activity Diagrams for A4 Word Thesis (TopWork).
Designed specifically so text renders at ~8.2 - 9.5pt when embedded at full A4 width (15.9cm).
"""
import os
import math
import xml.etree.ElementTree as ET
from PIL import Image, ImageDraw, ImageFont

OUT_DIR = r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM\diagrams"
os.makedirs(OUT_DIR, exist_ok=True)

SCALE = 2  # 2x supersampling -> razor-sharp anti-aliased output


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


class ActivityCanvas:
    def __init__(
        self,
        width: int,
        height: int,
        title: str,
        lanes: list[dict],
        font_node_sz: int = 22,
        font_lane_sz: int = 20,
        font_diamond_sz: int = 19,
        font_guard_sz: int = 17,
        font_title_sz: int = 25,
    ):
        self.w = width
        self.h = height
        self.title = title
        self.lanes = lanes
        self.margin_x = 18
        self.top_y = 88
        self.bottom_y = height - 22
        self.header_h = 62

        self.img = Image.new("RGB", (width * SCALE, height * SCALE), "#ffffff")
        self.draw = ImageDraw.Draw(self.img)

        self.f_title = load_font(font_title_sz, bold=True)
        self.f_lane = load_font(font_lane_sz, bold=True)
        self.f_node_b = load_font(font_node_sz, bold=True)
        self.f_diamond = load_font(font_diamond_sz, bold=True)
        self.f_guard = load_font(font_guard_sz, bold=True)

        self.nodes = {}
        self.drawio_cells = []
        self._cell_id = 2

        self._draw_frame()

    def _next_id(self) -> str:
        cid = str(self._cell_id)
        self._cell_id += 1
        return cid

    def lane_x(self, idx: int) -> tuple[int, int, int]:
        total_w = self.w - 2 * self.margin_x
        lw = total_w / len(self.lanes)
        x1 = int(round(self.margin_x + idx * lw))
        x2 = int(round(self.margin_x + (idx + 1) * lw))
        cx = (x1 + x2) // 2
        return x1, x2, cx

    def _draw_frame(self):
        s = SCALE
        # Title Pill
        tw_bbox = self.draw.textbbox((0, 0), self.title, font=self.f_title)
        tw = tw_bbox[2] - tw_bbox[0]
        th = tw_bbox[3] - tw_bbox[1]
        tx1 = max(18 * s, (self.w * s - tw) // 2 - 24 * s)
        tx2 = min((self.w - 18) * s, (self.w * s + tw) // 2 + 24 * s)
        ty1 = 16 * s
        ty2 = 70 * s
        self.draw.rounded_rectangle([tx1, ty1, tx2, ty2], radius=8 * s, fill="#f8fafc", outline="#64748b", width=2 * s)
        self.draw.text(((self.w * s - tw) // 2, ty1 + (ty2 - ty1 - th) // 2 - 2 * s), self.title, fill="#0f172a", font=self.f_title)

        for i, lane in enumerate(self.lanes):
            x1, x2, cx = self.lane_x(i)
            body_bg = "#ffffff" if i % 2 == 0 else "#fafcff"
            self.draw.rectangle([x1 * s, (self.top_y + self.header_h) * s, x2 * s, self.bottom_y * s], fill=body_bg, outline="#cbd5e1", width=2 * s)
            self.draw.rectangle([x1 * s, self.top_y * s, x2 * s, (self.top_y + self.header_h) * s], fill=lane["bg"], outline="#64748b", width=2 * s)
            self.draw.rectangle([x1 * s + 2, self.top_y * s + 2, x2 * s - 2, (self.top_y + 6) * s], fill=lane["color"])

            lines = lane["title"].split("\n")
            lhs, lws = [], []
            for ln in lines:
                bb = self.draw.textbbox((0, 0), ln, font=self.f_lane)
                lws.append(bb[2] - bb[0])
                lhs.append(bb[3] - bb[1])
            gap = 4 * s
            total_h = sum(lhs) + gap * (len(lines) - 1)
            cur_y = (self.top_y + self.header_h // 2) * s - total_h // 2 - 2 * s
            for ln, lw_i, lh_i in zip(lines, lws, lhs):
                self.draw.text((cx * s - lw_i // 2, cur_y), ln, fill=lane["color"], font=self.f_lane)
                cur_y += lh_i + gap

            self.drawio_cells.append({
                "id": self._next_id(),
                "value": lane["title"].replace("\n", " "),
                "style": f"swimlane;startSize={self.header_h};fillColor={lane['bg']};strokeColor=#64748b;fontStyle=1;fontSize=14;fontColor={lane['color']};",
                "x": x1, "y": self.top_y, "w": x2 - x1, "h": self.bottom_y - self.top_y,
            })

        self.draw.rectangle([self.margin_x * s, self.top_y * s, (self.w - self.margin_x) * s, self.bottom_y * s], outline="#334155", width=3 * s)

    def add_start(self, key: str, lane_idx: int, y: int, dx: int = 0):
        _, _, cx = self.lane_x(lane_idx)
        cx += dx
        r = 16
        s = SCALE
        self.draw.ellipse([(cx - r) * s, (y - r) * s, (cx + r) * s, (y + r) * s], fill="#0f172a", outline="#0f172a")
        self.nodes[key] = {"type": "start", "cx": cx, "cy": y, "w": r * 2, "h": r * 2}
        self.drawio_cells.append({
            "id": self._next_id(), "key": key, "value": "",
            "style": "ellipse;fillColor=#0f172a;strokeColor=#0f172a;",
            "x": cx - r, "y": y - r, "w": r * 2, "h": r * 2,
        })

    def add_end(self, key: str, lane_idx: int, y: int, dx: int = 0):
        _, _, cx = self.lane_x(lane_idx)
        cx += dx
        r_out = 18
        r_in = 11
        s = SCALE
        self.draw.ellipse([(cx - r_out) * s, (y - r_out) * s, (cx + r_out) * s, (y + r_out) * s], fill="#ffffff", outline="#0f172a", width=3 * s)
        self.draw.ellipse([(cx - r_in) * s, (y - r_in) * s, (cx + r_in) * s, (y + r_in) * s], fill="#0f172a")
        self.nodes[key] = {"type": "end", "cx": cx, "cy": y, "w": r_out * 2, "h": r_out * 2}
        self.drawio_cells.append({
            "id": self._next_id(), "key": key, "value": "",
            "style": "ellipse;shape=doubleEllipse;fillColor=#0f172a;strokeColor=#0f172a;",
            "x": cx - r_out, "y": y - r_out, "w": r_out * 2, "h": r_out * 2,
        })

    def add_action(self, key: str, lane_idx: int, y: int, text: str, w: int = 310, h: int = 86, dx: int = 0):
        _, _, cx = self.lane_x(lane_idx)
        cx += dx
        lane = self.lanes[lane_idx]
        s = SCALE
        x1, y1 = cx - w // 2, y - h // 2
        x2, y2 = cx + w // 2, y + h // 2

        self.draw.rounded_rectangle([(x1 + 2) * s, (y1 + 3) * s, (x2 + 2) * s, (y2 + 3) * s], radius=18 * s, fill="#e2e8f0")
        self.draw.rounded_rectangle([x1 * s, y1 * s, x2 * s, y2 * s], radius=18 * s, fill="#ffffff", outline=lane["color"], width=2.5 * s if False else 3 * s)

        lines = text.split("\n")
        line_heights, line_widths = [], []
        for ln in lines:
            bb = self.draw.textbbox((0, 0), ln, font=self.f_node_b)
            line_widths.append(bb[2] - bb[0])
            line_heights.append(bb[3] - bb[1])
            if (bb[2] - bb[0]) > (w - 18) * s:
                print(f"  [WARN] Text overflow in {key}: '{ln}' ({(bb[2]-bb[0])/s:.0f}px > {w-18}px)")

        gap = 6 * s
        total_th = sum(line_heights) + gap * (len(lines) - 1)
        cur_y = y * s - total_th // 2 - 2 * s
        for ln, lw_i, lh_i in zip(lines, line_widths, line_heights):
            self.draw.text((cx * s - lw_i // 2, cur_y), ln, fill="#0f172a", font=self.f_node_b)
            cur_y += lh_i + gap

        self.nodes[key] = {"type": "action", "cx": cx, "cy": y, "w": w, "h": h}
        self.drawio_cells.append({
            "id": self._next_id(), "key": key, "value": text.replace("\n", "&#xa;"),
            "style": f"rounded=1;arcSize=28;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor={lane['color']};strokeWidth=2;fontSize=14;fontStyle=1;fontColor=#0f172a;",
            "x": x1, "y": y1, "w": w, "h": h,
        })

    def add_diamond(self, key: str, lane_idx: int, y: int, text: str, w: int = 210, h: int = 86, dx: int = 0):
        _, _, cx = self.lane_x(lane_idx)
        cx += dx
        s = SCALE
        pts = [
            (cx * s, (y - h // 2) * s),
            ((cx + w // 2) * s, y * s),
            (cx * s, (y + h // 2) * s),
            ((cx - w // 2) * s, y * s),
        ]
        self.draw.polygon(pts, fill="#fffbeb", outline="#d97706", width=3 * s)

        lines = text.split("\n")
        lhs, lws = [], []
        for ln in lines:
            bb = self.draw.textbbox((0, 0), ln, font=self.f_diamond)
            lws.append(bb[2] - bb[0])
            lhs.append(bb[3] - bb[1])
        gap = 4 * s
        total_h = sum(lhs) + gap * (len(lines) - 1)
        cy_t = y * s - total_h // 2 - 2 * s
        for ln, lw_i, lh_i in zip(lines, lws, lhs):
            self.draw.text((cx * s - lw_i // 2, cy_t), ln, fill="#92400e", font=self.f_diamond)
            cy_t += lh_i + gap

        self.nodes[key] = {"type": "diamond", "cx": cx, "cy": y, "w": w, "h": h}
        self.drawio_cells.append({
            "id": self._next_id(), "key": key, "value": text.replace("\n", "&#xa;"),
            "style": "rhombus;whiteSpace=wrap;html=1;fillColor=#fffbeb;strokeColor=#d97706;strokeWidth=2;fontSize=13;fontStyle=1;fontColor=#92400e;",
            "x": cx - w // 2, "y": y - h // 2, "w": w, "h": h,
        })

    def add_bar(self, key: str, x_center: int, y: int, w: int = 280):
        s = SCALE
        h = 9
        self.draw.rounded_rectangle(
            [(x_center - w // 2) * s, (y - h // 2) * s, (x_center + w // 2) * s, (y + h // 2) * s],
            radius=4 * s,
            fill="#1e293b",
        )
        self.nodes[key] = {"type": "bar", "cx": x_center, "cy": y, "w": w, "h": h}
        self.drawio_cells.append({
            "id": self._next_id(), "key": key, "value": "",
            "style": "shape=line;strokeWidth=6;strokeColor=#1e293b;",
            "x": x_center - w // 2, "y": y - 4, "w": w, "h": 8,
        })

    def port(self, key: str, side: str, offset: int = 0) -> tuple[int, int]:
        n = self.nodes[key]
        cx, cy, w, h = n["cx"], n["cy"], n["w"], n["h"]
        if side == "top":
            return (cx + offset, cy - h // 2)
        if side == "bottom":
            return (cx + offset, cy + h // 2)
        if side == "left":
            return (cx - w // 2, cy + offset)
        if side == "right":
            return (cx + w // 2, cy + offset)
        return (cx, cy)

    def connect(
        self,
        src: str,
        src_side: str,
        dst: str,
        dst_side: str,
        waypoints: list[tuple[int, int]] = None,
        label: str = None,
        label_pos: tuple[int, int] = None,
        color: str = "#334155",
        src_offset: int = 0,
        dst_offset: int = 0,
    ):
        p_start = self.port(src, src_side, src_offset)
        p_end = self.port(dst, dst_side, dst_offset)
        pts = [p_start] + (waypoints or []) + [p_end]

        s = SCALE
        scaled_pts = [(p[0] * s, p[1] * s) for p in pts]

        for i in range(len(scaled_pts) - 1):
            self.draw.line([scaled_pts[i], scaled_pts[i + 1]], fill=color, width=3 * s)

        # Bold crisp arrowhead
        x_prev, y_prev = scaled_pts[-2]
        xe, ye = scaled_pts[-1]
        ang = math.atan2(ye - y_prev, xe - x_prev)
        arr_len = 14 * s
        arr_w = 7 * s
        ax1 = xe - arr_len * math.cos(ang) + arr_w * math.sin(ang)
        ay1 = ye - arr_len * math.sin(ang) - arr_w * math.cos(ang)
        ax2 = xe - arr_len * math.cos(ang) - arr_w * math.sin(ang)
        ay2 = ye - arr_len * math.sin(ang) + arr_w * math.cos(ang)
        self.draw.polygon([(xe, ye), (ax1, ay1), (ax2, ay2)], fill=color)

        if label:
            if label_pos is None:
                label_pos = ((pts[0][0] + pts[1][0]) // 2, (pts[0][1] + pts[1][1]) // 2 - 16)
            lx, ly = label_pos[0] * s, label_pos[1] * s
            bb = self.draw.textbbox((0, 0), label, font=self.f_guard)
            tw, th = bb[2] - bb[0], bb[3] - bb[1]
            pad_x, pad_y = 8 * s, 4 * s
            self.draw.rounded_rectangle(
                [lx - tw // 2 - pad_x, ly - th // 2 - pad_y, lx + tw // 2 + pad_x, ly + th // 2 + pad_y],
                radius=6 * s,
                fill="#ffffff",
                outline="#94a3b8",
                width=1 * s,
            )
            self.draw.text((lx - tw // 2, ly - th // 2 - 2 * s), label, fill="#0f172a", font=self.f_guard)

        self.drawio_cells.append({
            "edge": True, "id": self._next_id(), "value": label or "", "pts": pts, "color": color,
        })

    def save(self, base_name: str):
        final_img = self.img.resize((self.w, self.h), Image.Resampling.LANCZOS)
        png_path = os.path.join(OUT_DIR, f"{base_name}.png")
        jpg_path = os.path.join(OUT_DIR, f"{base_name}.jpg")
        drawio_path = os.path.join(OUT_DIR, f"{base_name}.drawio")
        final_img.save(png_path, "PNG", optimize=True)
        final_img.save(jpg_path, "JPEG", quality=95)
        self._save_drawio(drawio_path)
        print(f"Saved: {png_path} ({self.w}x{self.h})")

    def _save_drawio(self, path: str):
        mxfile = ET.Element("mxfile", host="app.diagrams.net")
        diagram = ET.SubElement(mxfile, "diagram", name="Activity Diagram")
        model = ET.SubElement(
            diagram, "mxGraphModel", dx="1422", dy="794", grid="1", gridSize="10",
            guides="1", tooltips="1", connect="1", arrows="1", fold="1", page="1",
            pageScale="1", pageWidth=str(self.w), pageHeight=str(self.h),
        )
        root = ET.SubElement(model, "root")
        ET.SubElement(root, "mxCell", id="0")
        ET.SubElement(root, "mxCell", id="1", parent="0")
        for c in self.drawio_cells:
            if c.get("edge"):
                cell = ET.SubElement(
                    root, "mxCell", id=c["id"], value=c["value"],
                    style=f"edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor={c['color']};strokeWidth=2;fontSize=12;fontStyle=1;",
                    edge="1", parent="1",
                )
                geom = ET.SubElement(cell, "mxGeometry", relative="1")
                geom.set("as", "geometry")
                pts = c["pts"]
                s_pt = ET.SubElement(geom, "mxPoint", x=str(pts[0][0]), y=str(pts[0][1]))
                s_pt.set("as", "sourcePoint")
                t_pt = ET.SubElement(geom, "mxPoint", x=str(pts[-1][0]), y=str(pts[-1][1]))
                t_pt.set("as", "targetPoint")
                if len(pts) > 2:
                    arr = ET.SubElement(geom, "Array")
                    arr.set("as", "points")
                    for wp in pts[1:-1]:
                        ET.SubElement(arr, "mxPoint", x=str(wp[0]), y=str(wp[1]))
            else:
                cell = ET.SubElement(root, "mxCell", id=c["id"], value=c["value"], style=c["style"], vertex="1", parent="1")
                geom = ET.SubElement(cell, "mxGeometry", x=str(c["x"]), y=str(c["y"]), width=str(c["w"]), height=str(c["h"]))
                geom.set("as", "geometry")
        ET.ElementTree(mxfile).write(path, encoding="utf-8", xml_declaration=True)


# ==============================================================================
# 1. HÌNH 2.5 — SƠ ĐỒ HOẠT ĐỘNG TỔNG QUÁT (W=1440, H=1780 -> ~7.5-8.5pt on A4!)
# ==============================================================================
def build_overall_activity():
    lanes = [
        {"title": "NHÀ TUYỂN DỤNG\n(EMPLOYER)", "color": "#15803d", "bg": "#dcfce7"},
        {"title": "QUẢN TRỊ VIÊN\n(ADMIN)", "color": "#1d4ed8", "bg": "#dbeafe"},
        {"title": "HỆ THỐNG\n(AI & GMAIL)", "color": "#0369a1", "bg": "#e0f2fe"},
        {"title": "ỨNG VIÊN\n(CANDIDATE)", "color": "#7e22ce", "bg": "#f3e8ff"},
    ]
    c = ActivityCanvas(
        1440, 1780,
        "SƠ ĐỒ HOẠT ĐỘNG TỔNG QUÁT HỆ THỐNG TUYỂN DỤNG",
        lanes,
        font_node_sz=21, font_lane_sz=19, font_diamond_sz=19, font_guard_sz=17, font_title_sz=25,
    )
    _, _, cx0 = c.lane_x(0)  # ~194
    _, _, cx1 = c.lane_x(1)  # ~546
    _, _, cx2 = c.lane_x(2)  # ~898
    _, _, cx3 = c.lane_x(3)  # ~1250

    bw = 304  # fits cleanly inside 351px lane with room on left (x=42..346 -> left gutter x=32)

    c.add_start("start", 0, 186)
    c.add_action("emp_post", 0, 272, "Đăng ký doanh nghiệp\n(MST, GPKD) & Đăng tin", w=bw, h=82, dx=10)
    c.add_action("adm_check", 1, 272, "Kiểm duyệt pháp lý &\nNội dung tin tuyển dụng", w=bw, h=82)
    c.add_diamond("d_valid", 1, 405, "Hợp lệ?", w=190, h=80)
    c.add_action("emp_fix", 0, 405, "Nhận thông báo yêu cầu\nchỉnh sửa thông tin", w=280, h=78, dx=10)
    c.add_action("sys_pub", 2, 405, "Hiển thị tin công khai\n& Gợi ý việc làm AI", w=bw, h=82)

    c.add_action("cand_search", 3, 540, "Tìm việc, tạo CV Online\n& Xem điểm AI Match", w=bw, h=82)
    c.add_action("cand_apply", 3, 668, "Nộp hồ sơ ứng tuyển\n(CV Online / File PDF)", w=bw, h=82)
    c.add_action("sys_apply", 2, 668, "Lưu hồ sơ, chấm điểm AI\n& Gửi Gmail báo NTD", w=bw, h=82)

    c.add_action("emp_screen", 0, 795, "Sàng lọc hồ sơ (ATS) &\nĐánh giá độ phù hợp", w=bw, h=82, dx=10)
    c.add_diamond("d_screen", 0, 922, "Đạt sơ loại?", w=206, h=82, dx=10)
    c.add_action("sys_reject1", 2, 922, "Cập nhật Chưa phù hợp\n& Gửi Gmail cảm ơn", w=276, h=78, dx=-18)
    c.add_end("end_rej1", 2, 922, dx=152)

    c.add_action("emp_sched", 0, 1065, "Lên lịch phỏng vấn\nVòng n (Vòng 1, 2, 3)", w=bw, h=82, dx=10)
    c.add_action("sys_inv", 2, 1065, "Lưu lịch phỏng vấn &\nGửi Gmail mời UV", w=bw, h=82)
    c.add_action("cand_iv", 3, 1065, "Xác nhận / Đổi lịch &\nTham gia phỏng vấn", w=bw, h=82)

    c.add_action("emp_eval", 0, 1200, "Phỏng vấn & Ghi nhận\nđánh giá kết quả vòng", w=bw, h=82, dx=10)
    c.add_diamond("d_iv", 0, 1332, "Kết quả PV?", w=206, h=82, dx=10)
    c.add_action("sys_reject2", 2, 1332, "Đánh dấu Không đạt &\nGửi Gmail thông báo", w=276, h=78, dx=-18)
    c.add_end("end_rej2", 2, 1332, dx=152)

    c.add_action("emp_offer", 0, 1480, "Lập Thư mời nhận việc\n(Lương, ngày đi làm)", w=bw, h=82, dx=10)
    c.add_action("sys_offer", 2, 1480, "Lưu bảng job_offers &\nGửi Gmail Offer Letter", w=bw, h=82)
    c.add_action("cand_offer", 3, 1480, "Xem Offer Letter &\nXác nhận / Từ chối", w=bw, h=82)

    c.add_action("sys_final", 2, 1618, "Cập nhật phản hồi Offer\n& Báo Nhà tuyển dụng", w=bw, h=82)
    c.add_action("emp_done", 0, 1618, "Hoàn tất tuyển dụng &\nĐón nhân sự mới", w=bw, h=82, dx=10)
    c.add_end("end_main", 0, 1712, dx=10)

    # Connections
    c.connect("start", "bottom", "emp_post", "top", dst_offset=-10)
    c.connect("emp_post", "right", "adm_check", "left")
    c.connect("adm_check", "bottom", "d_valid", "top")
    c.connect("d_valid", "left", "emp_fix", "right", label="[Từ chối]", label_pos=(400, 382), color="#dc2626")
    c.connect("emp_fix", "left", "emp_post", "left", waypoints=[(34, 405), (34, 272)], color="#dc2626")
    c.connect("d_valid", "right", "sys_pub", "left", label="[Hợp lệ]", label_pos=(692, 382), color="#15803d")

    c.connect("sys_pub", "right", "cand_search", "top", waypoints=[(cx3, 405)])
    c.connect("cand_search", "bottom", "cand_apply", "top")
    c.connect("cand_apply", "left", "sys_apply", "right")
    c.connect("sys_apply", "bottom", "emp_screen", "right", waypoints=[(cx2, 795)])
    c.connect("emp_screen", "bottom", "d_screen", "top")

    c.connect("d_screen", "right", "sys_reject1", "left", label="[Chưa phù hợp]", label_pos=(cx1, 898), color="#dc2626")
    c.connect("sys_reject1", "right", "end_rej1", "left", color="#dc2626")

    c.connect("d_screen", "bottom", "emp_sched", "top", label="[Đạt sơ loại]", label_pos=(cx0 + 78, 994), color="#15803d")
    c.connect("emp_sched", "right", "sys_inv", "left")
    c.connect("sys_inv", "right", "cand_iv", "left")
    c.connect("cand_iv", "bottom", "emp_eval", "right", waypoints=[(cx3, 1200)])
    c.connect("emp_eval", "bottom", "d_iv", "top")

    c.connect("d_iv", "left", "emp_sched", "left", waypoints=[(34, 1332), (34, 1065)], label="[Đỗ -> Vòng tiếp]", label_pos=(118, 1292), color="#0284c7")
    c.connect("d_iv", "right", "sys_reject2", "left", label="[Không đạt]", label_pos=(cx1, 1308), color="#dc2626")
    c.connect("sys_reject2", "right", "end_rej2", "left", color="#dc2626")

    c.connect("d_iv", "bottom", "emp_offer", "top", label="[Trúng tuyển]", label_pos=(cx0 + 82, 1406), color="#15803d")
    c.connect("emp_offer", "right", "sys_offer", "left")
    c.connect("sys_offer", "right", "cand_offer", "left")
    c.connect("cand_offer", "bottom", "sys_final", "right", waypoints=[(cx3, 1618)])
    c.connect("sys_final", "left", "emp_done", "right")
    c.connect("emp_done", "bottom", "end_main", "top")

    c.save("Hinh_2_5_Activity_TongQuat")


# ==============================================================================
# 2. HÌNH 2.6 — ĐĂNG TIN & KIỂM DUYỆT (W=1260, H=1460 -> ~8.6pt on A4!)
# ==============================================================================
def build_job_posting_activity():
    lanes = [
        {"title": "NHÀ TUYỂN DỤNG\n(EMPLOYER)", "color": "#15803d", "bg": "#dcfce7"},
        {"title": "HỆ THỐNG\n& GEMINI AI", "color": "#0369a1", "bg": "#e0f2fe"},
        {"title": "QUẢN TRỊ VIÊN\n(ADMIN)", "color": "#1d4ed8", "bg": "#dbeafe"},
    ]
    c = ActivityCanvas(
        1260, 1500,
        "SƠ ĐỒ HOẠT ĐỘNG ĐĂNG TIN TUYỂN DỤNG VÀ KIỂM DUYỆT",
        lanes,
        font_node_sz=23, font_lane_sz=20, font_diamond_sz=20, font_guard_sz=18, font_title_sz=26,
    )
    _, _, cx0 = c.lane_x(0)
    _, _, cx1 = c.lane_x(1)
    _, _, cx2 = c.lane_x(2)

    bw = 344
    c.add_start("start", 0, 224, dx=12)
    c.add_action("login", 0, 314, "Đăng nhập tài khoản NTD\n& Mở trang Đăng tin mới", w=bw, h=86, dx=12)
    c.add_diamond("d_verified", 1, 314, "Đã xác thực\nMST & GPKD?", w=286, h=114)
    c.add_action("upd_legal", 0, 460, "Cập nhật Mã số thuế &\nTải lên Giấy phép KD", w=bw, h=86, dx=12)
    c.add_action("adm_emp", 2, 460, "Đối chiếu pháp lý &\nXác thực doanh nghiệp", w=bw, h=86)

    c.add_action("fill_title", 0, 616, "Nhập tiêu đề, ngành nghề,\nmức lương & hạn nộp", w=bw, h=86, dx=12)
    c.add_diamond("d_ai", 0, 750, "Dùng AI tạo JD?", w=236, h=88, dx=12)
    c.add_action("sys_ai", 1, 750, "Gọi Gemini AI sinh tự động\nMô tả, Yêu cầu & Quyền lợi", w=364, h=86)
    c.add_action("submit_job", 0, 900, "Rà soát nội dung JD &\nGửi yêu cầu đăng tin", w=bw, h=86, dx=12)

    c.add_action("sys_save", 1, 900, "Kiểm tra, lưu tin (status=0)\n& Báo cho Quản trị viên", w=364, h=86)
    c.add_action("adm_job", 2, 1042, "Kiểm tra nội dung tin &\nTiêu chuẩn cộng đồng", w=bw, h=86)
    c.add_diamond("d_approve", 2, 1180, "Phê duyệt?", w=214, h=86)

    c.add_action("sys_reject", 1, 1180, "Cập nhật Từ chối /\nYêu cầu chỉnh sửa tin", w=350, h=86)
    c.add_action("sys_live", 1, 1328, "Kích hoạt tin (status = 1)\n& Báo người theo dõi", w=364, h=86)
    c.add_end("end", 1, 1430)

    c.connect("start", "bottom", "login", "top")
    c.connect("login", "right", "d_verified", "left")
    c.connect("d_verified", "bottom", "upd_legal", "top", waypoints=[(cx1, 394), (cx0 + 12, 394)], label="[Chưa xác thực]", label_pos=(cx1 - 95, 381), color="#d97706")
    c.connect("upd_legal", "right", "adm_emp", "left")
    c.connect("adm_emp", "bottom", "fill_title", "top", waypoints=[(cx2, 538), (cx0 + 12, 538)], label="[Đã duyệt NTD]", label_pos=(cx1, 524), color="#15803d")
    c.connect("d_verified", "top", "fill_title", "left", waypoints=[(cx1, 182), (36, 182), (36, 616)], label="[Đã xác thực]", label_pos=(cx1 - 125, 168), color="#15803d")

    c.connect("fill_title", "bottom", "d_ai", "top")
    c.connect("d_ai", "right", "sys_ai", "left", label="[Có]", label_pos=((cx0 + 130 + cx1 - 182) // 2, 726), color="#0284c7")
    c.connect("sys_ai", "bottom", "submit_job", "top", waypoints=[(cx1, 826), (cx0 + 92, 826)], dst_offset=80, color="#0284c7")
    c.connect("d_ai", "bottom", "submit_job", "top", label="[Tự nhập]", label_pos=(cx0 - 44, 826))

    c.connect("submit_job", "right", "sys_save", "left")
    c.connect("sys_save", "right", "adm_job", "top", waypoints=[(cx2, 900)])
    c.connect("adm_job", "bottom", "d_approve", "top")

    c.connect("d_approve", "left", "sys_reject", "right", label="[Từ chối]", label_pos=((cx2 - 107 + cx1 + 175) // 2, 1156), color="#dc2626")
    c.connect("sys_reject", "left", "submit_job", "left", waypoints=[(36, 1180), (36, 900)], color="#dc2626")

    c.connect("d_approve", "bottom", "sys_live", "right", waypoints=[(cx2, 1328)], label="[Phê duyệt]", label_pos=(cx2 - 66, 1264), color="#15803d")
    c.connect("sys_live", "bottom", "end", "top")

    c.save("Hinh_2_6_Activity_DangTin_KiemDuyet")


# ==============================================================================
# 3. HÌNH 2.7 — TÌM VIỆC, AI MATCH & ỨNG TUYỂN (W=1080, H=1460 -> ~9.2pt on A4!)
# ==============================================================================
def build_apply_activity():
    lanes = [
        {"title": "ỨNG VIÊN (CANDIDATE)", "color": "#7e22ce", "bg": "#f3e8ff"},
        {"title": "HỆ THỐNG (AI & GMAIL)", "color": "#0369a1", "bg": "#e0f2fe"},
    ]
    c = ActivityCanvas(
        1080, 1460,
        "SƠ ĐỒ HOẠT ĐỘNG TÌM VIỆC LÀM, AI MATCH VÀ NỘP HỒ SƠ",
        lanes,
        font_node_sz=22, font_lane_sz=20, font_diamond_sz=19, font_guard_sz=17, font_title_sz=24,
    )
    _, _, cx0 = c.lane_x(0)
    _, _, cx1 = c.lane_x(1)

    bw = 432
    c.add_start("start", 0, 184)
    c.add_action("search", 0, 272, "Tìm kiếm & lọc việc làm theo\nngành, địa điểm hoặc gợi ý AI", w=bw, h=86)
    c.add_action("sys_list", 1, 272, "Truy vấn danh sách tin tuyển\ndụng đang mở & còn hạn nộp", w=bw, h=86)

    c.add_action("view_detail", 0, 418, "Xem chi tiết công việc &\nYêu cầu tuyển dụng", w=bw, h=86)
    c.add_action("sys_match", 1, 418, "Phân tích CV bằng Gemini AI &\nHiển thị điểm tương thích (%)", w=bw, h=86)

    c.add_action("click_apply", 0, 566, "Bấm 'Ứng tuyển ngay' &\nChọn hình thức nộp hồ sơ", w=bw, h=86)
    c.add_diamond("d_auth", 1, 566, "Đã đăng nhập?", w=220, h=86, dx=-30)
    c.add_action("login", 0, 704, "Đăng nhập tài khoản hoặc\nĐăng nhập nhanh bằng Google", w=bw, h=86)

    c.add_diamond("d_cv", 0, 840, "Chọn loại CV?", w=220, h=84)
    c.add_action("cv_online", 0, 984, "Chọn CV Online trên hệ thống\nhoặc tải lên file PDF / Word", w=bw, h=86)
    c.add_action("sys_validate", 1, 984, "Kiểm tra định dạng tệp, hạn tin\n& Ràng buộc chống nộp trùng", w=bw, h=86)
    c.add_diamond("d_ok", 1, 1118, "Hợp lệ?", w=196, h=82)

    c.add_bar("fork1", cx1, 1208, w=280)
    c.add_action("sys_save_app", 0, 1296, "Hiển thị nộp đơn thành công &\nMở trang theo dõi tiến trình", w=bw, h=84)
    c.add_action("sys_mail_emp", 1, 1296, "Lưu job_applications, báo chuông\n& Gửi Gmail tới Nhà tuyển dụng", w=bw, h=84)
    c.add_bar("join1", (cx0 + cx1) // 2, 1372, w=400)
    c.add_end("end", 0, 1412, dx=(cx1 - cx0) // 2)

    c.connect("start", "bottom", "search", "top")
    c.connect("search", "right", "sys_list", "left")
    c.connect("sys_list", "bottom", "view_detail", "top", waypoints=[(cx1, 346), (cx0, 346)])
    c.connect("view_detail", "right", "sys_match", "left")
    c.connect("sys_match", "bottom", "click_apply", "top", waypoints=[(cx1, 492), (cx0, 492)])
    c.connect("click_apply", "right", "d_auth", "left")

    c.connect("d_auth", "bottom", "login", "right", waypoints=[(cx1 - 30, 704)], label="[Chưa đăng nhập]", label_pos=(cx1 - 115, 646), color="#d97706")
    c.connect("login", "bottom", "d_cv", "top")
    c.connect("d_auth", "right", "d_cv", "right", waypoints=[(1024, 566), (1024, 840)], label="[Đã đăng nhập]", label_pos=(952, 704), color="#15803d")

    c.connect("d_cv", "bottom", "cv_online", "top", label="[Đính kèm CV & Thư]", label_pos=(cx0, 910))
    c.connect("cv_online", "right", "sys_validate", "left")
    c.connect("sys_validate", "bottom", "d_ok", "top")

    c.connect("d_ok", "left", "cv_online", "bottom", waypoints=[(cx0, 1118)], label="[Lỗi tệp / Đã nộp]", label_pos=((cx1 - 98 + cx0) // 2, 1094), color="#dc2626")
    c.connect("d_ok", "bottom", "fork1", "top", label="[Hợp lệ]", label_pos=(cx1 + 58, 1178), color="#15803d")

    c.connect("fork1", "bottom", "sys_save_app", "top", waypoints=[(cx1 - 90, 1232), (cx0, 1232)], src_offset=-90)
    c.connect("fork1", "bottom", "sys_mail_emp", "top", src_offset=40, dst_offset=40)
    c.connect("sys_save_app", "bottom", "join1", "top", waypoints=[(cx0, 1354), ((cx0 + cx1) // 2 - 120, 1354)], dst_offset=-120)
    c.connect("sys_mail_emp", "bottom", "join1", "top", waypoints=[(cx1, 1354), ((cx0 + cx1) // 2 + 120, 1354)], dst_offset=120)
    c.connect("join1", "bottom", "end", "top")

    c.save("Hinh_2_7_Activity_UngTuyen_AIMatch")


# ==============================================================================
# 4. HÌNH 2.8 — PHỎNG VẤN ĐA VÒNG & OFFER LETTER (W=1260, H=1580 -> ~8.6pt on A4!)
# ==============================================================================
def build_interview_offer_activity():
    lanes = [
        {"title": "NHÀ TUYỂN DỤNG\n(EMPLOYER)", "color": "#15803d", "bg": "#dcfce7"},
        {"title": "HỆ THỐNG & GMAIL SMTP\n(email_logs)", "color": "#0369a1", "bg": "#e0f2fe"},
        {"title": "ỨNG VIÊN\n(CANDIDATE)", "color": "#7e22ce", "bg": "#f3e8ff"},
    ]
    c = ActivityCanvas(
        1260, 1580,
        "SƠ ĐỒ HOẠT ĐỘNG PHỎNG VẤN ĐA VÒNG VÀ THƯ MỜI NHẬN VIỆC",
        lanes,
        font_node_sz=22, font_lane_sz=20, font_diamond_sz=19, font_guard_sz=17, font_title_sz=25,
    )
    _, _, cx0 = c.lane_x(0)
    _, _, cx1 = c.lane_x(1)
    _, _, cx2 = c.lane_x(2)

    bw = 340
    c.add_start("start", 0, 184, dx=12)
    c.add_action("set_round", 0, 274, "Lập / Đổi lịch PV Vòng n\n(Ngày giờ, Online/Offline)", w=bw, h=86, dx=12)
    c.add_action("sys_mail_iv", 1, 274, "Lưu interviews, ghi email_logs\n& Gửi Gmail mời PV Vòng n", w=364, h=86)
    c.add_action("cand_view_iv", 2, 274, "Nhận Gmail & Xem chi tiết\nlịch hẹn trên cổng Ứng viên", w=bw, h=86)

    c.add_diamond("d_resp_iv", 2, 418, "Phản hồi lịch?", w=216, h=86)
    c.add_action("sys_resched", 1, 418, "Lưu đề xuất đổi lịch & Gửi\nGmail báo NTD điều chỉnh", w=352, h=84)

    c.add_action("cand_join", 2, 566, "Xác nhận tham gia &\nDự phỏng vấn theo lịch hẹn", w=bw, h=86)
    c.add_action("emp_score", 0, 566, "Tổ chức phỏng vấn &\nGhi nhận xét đánh giá vòng n", w=bw, h=86, dx=12)

    c.add_diamond("d_round_res", 0, 716, "Kết quả Vòng n?", w=224, h=88, dx=12)
    c.add_action("sys_fail", 1, 716, "Đánh dấu Không đạt vòng &\nGửi Gmail cảm ơn ứng viên", w=324, h=84, dx=-24)
    c.add_end("end_fail", 1, 716, dx=174)

    c.add_action("emp_offer", 0, 890, "Chốt Trúng tuyển & Lập Offer\n(Ngày đi làm, lương, thử việc)", w=bw, h=86, dx=12)
    c.add_action("sys_offer", 1, 890, "Đạt tất cả vòng, lưu job_offers\n& Gửi Gmail Offer Letter", w=364, h=86)
    c.add_action("cand_offer", 2, 890, "Nhận Thư mời nhận việc\nqua Gmail & trên hệ thống", w=bw, h=86)

    c.add_diamond("d_offer", 2, 1044, "Quyết định Offer?", w=228, h=88)
    c.add_action("sys_decline", 1, 1044, "Lưu lý do từ chối Offer &\nGửi Gmail báo cho NTD", w=326, h=84, dx=22)
    c.add_end("end_decline", 1, 1044, dx=-176)

    c.add_action("cand_accept", 2, 1200, "Xác nhận Đồng ý nhận việc\n(candidate_response=accepted)", w=356, h=86)
    c.add_action("sys_notify_hire", 1, 1344, "Cập nhật Offer = accepted &\nGửi thông báo + Gmail tới NTD", w=364, h=86)
    c.add_action("emp_onboard", 0, 1344, "Tiếp nhận nhân sự mới theo\nlịch hẹn Onboarding", w=bw, h=86, dx=12)
    c.add_end("end_done", 0, 1468, dx=12)

    c.connect("start", "bottom", "set_round", "top")
    c.connect("set_round", "right", "sys_mail_iv", "left")
    c.connect("sys_mail_iv", "right", "cand_view_iv", "left")
    c.connect("cand_view_iv", "bottom", "d_resp_iv", "top")

    c.connect("d_resp_iv", "left", "sys_resched", "right", label="[Xin đổi lịch]", label_pos=((cx2 - 108 + cx1 + 176) // 2, 392), color="#d97706")
    c.connect("sys_resched", "left", "set_round", "bottom", waypoints=[(cx0 + 110, 418)], dst_offset=98, color="#d97706")

    c.connect("d_resp_iv", "bottom", "cand_join", "top", label="[Xác nhận]", label_pos=(cx2 + 64, 492), color="#15803d")
    c.connect("cand_join", "left", "emp_score", "right")
    c.connect("emp_score", "bottom", "d_round_res", "top")

    c.connect("d_round_res", "left", "set_round", "left", waypoints=[(34, 716), (34, 274)], label="[Đỗ -> Vòng n+1]", label_pos=(112, 682), color="#0284c7")
    c.connect("d_round_res", "right", "sys_fail", "left", label="[Chưa đạt]", label_pos=((cx0 + 124 + cx1 - 186) // 2, 692), color="#dc2626")
    c.connect("sys_fail", "right", "end_fail", "left", color="#dc2626")

    c.connect("d_round_res", "bottom", "emp_offer", "top", label="[Trúng tuyển]", label_pos=(cx0 + 86, 804), color="#15803d")
    c.connect("emp_offer", "right", "sys_offer", "left")
    c.connect("sys_offer", "right", "cand_offer", "left")
    c.connect("cand_offer", "bottom", "d_offer", "top")

    c.connect("d_offer", "left", "sys_decline", "right", label="[Từ chối]", label_pos=((cx2 - 114 + cx1 + 185) // 2, 1020), color="#dc2626")
    c.connect("sys_decline", "left", "end_decline", "right", color="#dc2626")

    c.connect("d_offer", "bottom", "cand_accept", "top", label="[Đồng ý]", label_pos=(cx2 + 58, 1122), color="#15803d")
    c.connect("cand_accept", "bottom", "sys_notify_hire", "right", waypoints=[(cx2, 1344)])
    c.connect("sys_notify_hire", "left", "emp_onboard", "right")
    c.connect("emp_onboard", "bottom", "end_done", "top")

    c.save("Hinh_2_8_Activity_PhongVan_Offer")


if __name__ == "__main__":
    build_overall_activity()
    build_job_posting_activity()
    build_apply_activity()
    build_interview_offer_activity()
    print("ALL 4 LARGE-FONT ACTIVITY DIAGRAMS GENERATED.")
