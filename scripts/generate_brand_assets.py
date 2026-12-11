#!/usr/bin/env python3
"""Generate PNG brand assets (logo mark, default social image) from the vector logo geometry."""
import pathlib
from PIL import Image, ImageDraw, ImageFont

ROOT = pathlib.Path(__file__).resolve().parent.parent
OUT = ROOT / "public/assets/img/site"
INK, SAND, BRONZE, PAPER = (11, 26, 44), (226, 201, 143), (201, 162, 74), (247, 248, 250)


def mark(draw, x, y, s, color):
    u = s / 40
    for rx, ry, rw, rh in [(3, 7, 34, 3), (6, 13, 28, 1.6), (6, 17, 28, 1.6), (6, 21, 28, 1.6), (6, 10, 3, 25), (31, 10, 3, 25)]:
        draw.rectangle([x + rx * u, y + ry * u, x + (rx + rw) * u, y + (ry + rh) * u], fill=color)


OUT.mkdir(parents=True, exist_ok=True)
icon = Image.new("RGB", (512, 512), INK)
mark(ImageDraw.Draw(icon), 56, 56, 400, SAND)
icon.save(OUT / "logo-mark.png", optimize=True)

og = Image.new("RGB", (1200, 630), INK)
d = ImageDraw.Draw(og)
for y in range(0, 630, 28):
    d.line([(0, y), (1200, y)], fill=(19, 38, 61), width=2)
mark(d, 96, 150, 120, BRONZE)
font_path = ROOT / "scripts/assets/InstrumentSerif-Regular.ttf"
try:
    big = ImageFont.truetype(str(font_path), 110)
    small = ImageFont.truetype(str(font_path), 44)
except OSError:
    big = small = ImageFont.load_default()
d.text((96, 300), "Dubai Pergola", font=big, fill=PAPER)
d.text((100, 440), "Aluminium pergolas, engineered in Dubai", font=small, fill=SAND)
og.save(OUT / "og-default.png", optimize=True)
print("Generated logo-mark.png and og-default.png")
