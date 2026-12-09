r"""
Layanan prediksi YOLO untuk PilahSampah.

Menjalankan di Windows PowerShell:
  .\venv\Scripts\Activate.ps1
  uvicorn app:app --host 127.0.0.1 --port 8001

Mode demo sementara di PowerShell (tanpa model sampah terlatih):
  $env:USE_COCO_FALLBACK="1"; uvicorn app:app --host 127.0.0.1 --port 8001

Laravel memanggil:
  GET  /health
  POST /predict (multipart/form-data, field "file")
"""
import io
import os
from pathlib import Path

from fastapi import FastAPI, File, HTTPException, Request, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
from PIL import Image, ImageOps, UnidentifiedImageError
from ultralytics import YOLO

try:
    from dotenv import load_dotenv

    load_dotenv()
except ImportError:
    pass

MODEL_PATH = os.getenv("MODEL_PATH", "models/best.pt")
USE_COCO_FALLBACK = os.getenv("USE_COCO_FALLBACK", "0") == "1"
MAX_FILE_SIZE_MB = float(os.getenv("MAX_FILE_SIZE_MB", "10"))
MAX_FILE_SIZE_BYTES = int(MAX_FILE_SIZE_MB * 1024 * 1024)
PREDICT_CONF = float(os.getenv("YOLO_PREDICT_CONF", "0.15"))
MAX_PREDICTIONS = int(os.getenv("YOLO_MAX_PREDICTIONS", "10"))

ALLOWED_CONTENT_TYPES = {
    "image/jpeg",
    "image/jpg",
    "image/png",
    "image/webp",
    "image/bmp",
}
ALLOWED_EXTENSIONS = {".jpg", ".jpeg", ".png", ".webp", ".bmp"}

# Pemetaan kelas COCO -> kolom `yolo_class` di WasteItemSeeder (khusus mode demo).
COCO_MAP = {
    "bottle": "plastic_bottle",
    "cup": "plastic_cup",
}

if not os.path.exists(MODEL_PATH):
    if USE_COCO_FALLBACK:
        MODEL_PATH = "yolov8n.pt"  # diunduh otomatis oleh ultralytics saat pertama kali jalan
    else:
        raise SystemExit(
            f"Bobot model tidak ditemukan di '{MODEL_PATH}'. Latih dulu (lihat colab/train_colab.py) "
            "atau jalankan di PowerShell dengan: $env:USE_COCO_FALLBACK='1'; uvicorn app:app --host 127.0.0.1 --port 8001"
        )

model = YOLO(MODEL_PATH)

app = FastAPI(
    title="PilahSampah YOLO Service",
    version="1.1.0",
)

cors_origins = [
    origin.strip()
    for origin in os.getenv("YOLO_CORS_ORIGINS", "http://127.0.0.1:8000,http://localhost:8000").split(",")
    if origin.strip()
]

app.add_middleware(
    CORSMiddleware,
    allow_origins=cors_origins,
    allow_credentials=False,
    allow_methods=["GET", "POST"],
    allow_headers=["*"],
)


@app.exception_handler(HTTPException)
async def http_exception_handler(_: Request, exc: HTTPException) -> JSONResponse:
    return JSONResponse(
        status_code=exc.status_code,
        content={
            "ok": False,
            "detail": str(exc.detail),
            "error_code": f"http_{exc.status_code}",
        },
    )


@app.exception_handler(Exception)
async def unhandled_exception_handler(_: Request, exc: Exception) -> JSONResponse:
    return JSONResponse(
        status_code=500,
        content={
            "ok": False,
            "detail": "Terjadi kesalahan internal saat memproses gambar di layanan YOLO.",
            "error_code": "internal_error",
        },
    )


def _validate_upload_metadata(file: UploadFile) -> None:
    ext = Path(file.filename or "").suffix.lower()
    content_type = (file.content_type or "").lower()

    if content_type in ALLOWED_CONTENT_TYPES:
        return
    if content_type in ("", "application/octet-stream") and ext in ALLOWED_EXTENSIONS:
        return

    raise HTTPException(
        status_code=400,
        detail="Tipe file tidak didukung. Unggah gambar berformat JPG, PNG, WEBP, atau BMP.",
    )


async def _read_validated_image(file: UploadFile) -> Image.Image:
    _validate_upload_metadata(file)

    raw_bytes = await file.read()
    if not raw_bytes:
        raise HTTPException(status_code=400, detail="File gambar kosong.")

    if len(raw_bytes) > MAX_FILE_SIZE_BYTES:
        raise HTTPException(
            status_code=413,
            detail=f"Ukuran gambar terlalu besar. Maksimal {int(MAX_FILE_SIZE_MB)} MB.",
        )

    try:
        with Image.open(io.BytesIO(raw_bytes)) as opened:
            opened.load()
            img = ImageOps.exif_transpose(opened).convert("RGB")
    except (UnidentifiedImageError, OSError, ValueError):
        raise HTTPException(status_code=400, detail="File bukan gambar yang valid atau file rusak.")

    return img


@app.get("/health")
def health() -> dict:
    raw_names = getattr(model, "names", {}) or {}
    if isinstance(raw_names, dict):
        model_classes = [str(raw_names[k]) for k in sorted(raw_names.keys())]
    else:
        model_classes = [str(n) for n in raw_names]

    active_classes = sorted(set(COCO_MAP.values())) if USE_COCO_FALLBACK else model_classes

    return {
        "ok": True,
        "model": MODEL_PATH,
        "task": getattr(model, "task", "unknown"),
        "fallback": USE_COCO_FALLBACK,
        "classes": active_classes,
        "max_file_size_mb": MAX_FILE_SIZE_MB,
    }


@app.post("/predict")
async def predict(file: UploadFile = File(...)) -> dict:
    img = await _read_validated_image(file)
    width, height = img.size

    try:
        res = model.predict(img, verbose=False, conf=PREDICT_CONF)[0]
    except Exception as exc:
        raise HTTPException(
            status_code=500,
            detail=f"Gagal menjalankan inferensi model YOLO: {exc}",
        )

    predictions = []

    if res.probs is not None:
        # Model klasifikasi (satu objek utama per gambar; top-5 sebagai kandidat)
        for idx, conf in zip(res.probs.top5, res.probs.top5conf.tolist()):
            predictions.append({
                "class": str(res.names[int(idx)]),
                "confidence": round(float(conf), 4),
                "bbox": None,
            })
    elif res.boxes is not None and len(res.boxes):
        # Model deteksi objek (mendukung beberapa objek dalam satu foto)
        for box in res.boxes:
            xyxy = [round(float(v), 2) for v in box.xyxy[0].tolist()]
            predictions.append({
                "class": str(res.names[int(box.cls)]),
                "confidence": round(float(box.conf), 4),
                "bbox": xyxy,
            })
        predictions.sort(key=lambda item: item["confidence"], reverse=True)

    if USE_COCO_FALLBACK:
        predictions = [
            {
                "class": COCO_MAP[item["class"]],
                "confidence": item["confidence"],
                "bbox": item["bbox"],
            }
            for item in predictions
            if item["class"] in COCO_MAP
        ]

    return {
        "ok": True,
        "model_task": getattr(model, "task", "unknown"),
        "fallback": USE_COCO_FALLBACK,
        "image_size": {"width": width, "height": height},
        "predictions": predictions[:MAX_PREDICTIONS],
    }
