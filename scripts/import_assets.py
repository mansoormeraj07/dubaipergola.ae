#!/usr/bin/env python3
"""
Download the company's genuine photographs listed in app/content/image-manifest.json,
re-encode them as WebP (1600px and 800px wide, metadata stripped) and save them under
public/assets/img/<dir>/<key>-<width>.webp. Already-imported images are skipped.

Run where ecopergola.ae / ecosmartline.com are reachable (GitHub Actions does this
via the "Import genuine images" workflow):

    pip install pillow requests
    python3 scripts/import_assets.py [--force]
"""
import io, json, sys, pathlib
import requests
from PIL import Image, ImageOps

ROOT = pathlib.Path(__file__).resolve().parent.parent
MANIFEST = ROOT / "app/content/image-manifest.json"
OUT = ROOT / "public/assets/img"
WIDTHS = (1600, 800)
HEADERS = {"User-Agent": "DubaiPergola-asset-import/1.0"}


def fetch(urls):
    for url in urls:
        try:
            r = requests.get(url, headers=HEADERS, timeout=30)
            if r.ok and r.headers.get("content-type", "").startswith("image/"):
                return url, r.content
            print(f"   {r.status_code} {url}")
        except requests.RequestException as e:
            print(f"   error {url}: {e}")
    return None, None


def main():
    force = "--force" in sys.argv
    images = json.loads(MANIFEST.read_text())["images"]
    ok = skipped = failed = 0
    for key, item in images.items():
        target_dir = OUT / item["dir"]
        target_dir.mkdir(parents=True, exist_ok=True)
        if not force and all((target_dir / f"{key}-{w}.webp").exists() for w in WIDTHS):
            skipped += 1
            continue
        url, data = fetch(item["src"])
        if not data:
            print(f"✗ {key}: no source could be downloaded")
            failed += 1
            continue
        img = ImageOps.exif_transpose(Image.open(io.BytesIO(data))).convert("RGB")
        for w in WIDTHS:
            out = img if img.width <= w else img.resize((w, round(img.height * w / img.width)), Image.LANCZOS)
            out.save(target_dir / f"{key}-{w}.webp", "WEBP", quality=80, method=6)
        print(f"✓ {key} ({img.width}x{img.height}) from {url}")
        ok += 1
    print(f"\nImported {ok}, skipped {skipped}, failed {failed}")
    return 0 if failed == 0 else 1


if __name__ == "__main__":
    sys.exit(main())
