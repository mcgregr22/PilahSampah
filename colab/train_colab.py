"""
Latih model KLASIFIKASI sampah (YOLO) di Google Colab (Runtime > GPU T4).
Klasifikasi cocok untuk kasus "satu sampah di tangan pengguna" dan lebih mudah daripada deteksi.
(Jika ingin mendeteksi banyak objek sekaligus dalam satu foto, gunakan model deteksi yolov8n.pt.)

Struktur dataset yang dibutuhkan:
  dataset/train/<nama_kelas>/*.jpg
  dataset/val/<nama_kelas>/*.jpg
Nama folder kelas HARUS sama persis dengan kolom `yolo_class` di WasteItemSeeder:
  organic_food, organic_waste, plastic_bottle, plastic_cup, plastic_bag,
  sachet, cardboard, paper, glass_bottle, can, battery

Sumber gambar: foto sendiri (paling relevan untuk Indonesia, min. 50-100 per kelas),
ditambah dataset publik (mis. TACO / Roboflow Universe). Cek lisensi tiap dataset.

Lisensi: paket ultralytics berlisensi AGPL-3.0. Aman untuk tugas kuliah; untuk dijual,
buka kode sumber atau beli lisensi komersial (cek ketentuan terbaru).
"""

# --- Sel 1: instal ---
# !pip install -q ultralytics

# --- Sel 2 (opsional): bagi folder datar menjadi train/val (80/20) ---
import random
import shutil
from pathlib import Path


def split_dataset(src="raw", dst="dataset", val_ratio=0.2, seed=42):
    """src/<kelas>/*.jpg  ->  dst/train/<kelas>, dst/val/<kelas>"""
    random.seed(seed)
    for cls_dir in Path(src).iterdir():
        if not cls_dir.is_dir():
            continue
        files = [p for p in cls_dir.iterdir() if p.suffix.lower() in {".jpg", ".jpeg", ".png"}]
        random.shuffle(files)
        n_val = max(1, int(len(files) * val_ratio))
        for i, f in enumerate(files):
            part = "val" if i < n_val else "train"
            out = Path(dst) / part / cls_dir.name
            out.mkdir(parents=True, exist_ok=True)
            shutil.copy(f, out / f.name)


# split_dataset("raw", "dataset")

# --- Sel 3: latih ---
from ultralytics import YOLO

model = YOLO("yolov8n-cls.pt")  # varian kecil, cepat
model.train(data="dataset", epochs=50, imgsz=224, batch=32)

# --- Sel 4: evaluasi (catat angka ini untuk presentasi) ---
metrics = model.val()
print("Top-1 accuracy:", metrics.top1, "| Top-5:", metrics.top5)

# --- Sel 5: uji pada foto sampah NYATA dari sekitar Anda (bukan dari dataset latih) ---
# for r in model.predict(source="foto_uji/", save=True): print(r.path, r.names[r.probs.top1], float(r.probs.top1conf))

# --- Sel 6: unduh bobot, taruh di yolo_service/models/best.pt ---
# from google.colab import files; files.download("runs/classify/train/weights/best.pt")
