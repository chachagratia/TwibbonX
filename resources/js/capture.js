import axios from "axios";
import "./bootstrap";

/* ======================
   STATE
====================== */
let mode = "single"; // single | collage
let collageImages = [];

let rotation = 0;
let flipped = false;
let capturedImage = null;
let selectedTwibbon = null;

// text state
let isBold = false;
let isItalic = false;
let isUnderline = false;

// 🆕 state untuk hapus teks
let imageBeforeText = null;

/* ======================
   INIT
====================== */
document.addEventListener("DOMContentLoaded", () => {

    const video = document.getElementById("camera");
    const canvas = document.getElementById("preview");
    const ctx = canvas.getContext("2d");

    // buttons
    const rotateBtn = document.getElementById("rotateBtn");
    const flipBtn = document.getElementById("flipBtn");
    const takePhotoBtn = document.getElementById("takePhoto");
    const applyTwibbonBtn = document.getElementById("applyTwibbon");
    const savePhotoBtn = document.getElementById("savePhoto");
    const downloadPhotoBtn = document.getElementById("downloadPhoto");

    // mode
    const singleModeBtn = document.getElementById("singleMode");
    const collageModeBtn = document.getElementById("collageMode");

    // twibbon
    const twibbonOptions = document.querySelectorAll(".twibbon-option");

    // text
    const textInput = document.getElementById("textInput");
    const textColor = document.getElementById("textColor");
    const textSize = document.getElementById("textSize");
    const addTextBtn = document.getElementById("addTextBtn");
    const removeTextBtn = document.getElementById("removeTextBtn");

    const boldBtn = document.getElementById("boldBtn");
    const italicBtn = document.getElementById("italicBtn");
    const underlineBtn = document.getElementById("underlineBtn");

    /* ======================
       CAMERA
    ====================== */
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
            video.play();
        })
        .catch(() => alert("Kamera tidak bisa diakses ❌"));

    /* ======================
       CAMERA CONTROL
    ====================== */
    rotateBtn.onclick = () => {
        rotation += 90;
        video.style.transform = `rotate(${rotation}deg) scaleX(${flipped ? -1 : 1})`;
    };

    flipBtn.onclick = () => {
        flipped = !flipped;
        video.style.transform = `rotate(${rotation}deg) scaleX(${flipped ? -1 : 1})`;
    };

    /* ======================
       TAKE PHOTO
    ====================== */
    takePhotoBtn.onclick = () => {

        if (mode === "single") {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            capturedImage = ctx.getImageData(0, 0, canvas.width, canvas.height);
            return;
        }

        if (mode === "collage") {

            if (collageImages.length >= 2) {
                alert("Kolase sudah lengkap 🧩");
                return;
            }

            const tempCanvas = document.createElement("canvas");
            tempCanvas.width = canvas.width;
            tempCanvas.height = canvas.height;
            const tempCtx = tempCanvas.getContext("2d");

            tempCtx.drawImage(video, 0, 0, canvas.width, canvas.height);
            collageImages.push(tempCanvas);

            if (collageImages.length === 2) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(collageImages[0], 0, 0, canvas.width / 2, canvas.height);
                ctx.drawImage(collageImages[1], canvas.width / 2, 0, canvas.width / 2, canvas.height);

                capturedImage = ctx.getImageData(0, 0, canvas.width, canvas.height);
            }
        }
    };

    /* ======================
       MODE SWITCH
    ====================== */
    singleModeBtn.onclick = () => {
        mode = "single";
        collageImages = [];
        capturedImage = null;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        alert("Mode 1 Foto 📸");
    };

    collageModeBtn.onclick = () => {
        mode = "collage";
        collageImages = [];
        capturedImage = null;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        alert("Mode Kolase 🧩 — ambil 2 foto");
    };

    /* ======================
       TWIBBON
    ====================== */
    twibbonOptions.forEach(img => {
        img.onclick = () => {
            twibbonOptions.forEach(i => i.classList.remove("active"));
            img.classList.add("active");
            selectedTwibbon = img.dataset.src;
        };
    });

    applyTwibbonBtn.onclick = () => {
        if (!capturedImage || !selectedTwibbon) {
            alert("Ambil foto & pilih twibbon dulu ya 🥺");
            return;
        }

        ctx.putImageData(capturedImage, 0, 0);

        const twibbonImg = new Image();
        twibbonImg.src = selectedTwibbon;
        twibbonImg.onload = () => {
            ctx.drawImage(twibbonImg, 0, 0, canvas.width, canvas.height);
            capturedImage = ctx.getImageData(0, 0, canvas.width, canvas.height);
        };
    };

    /* ======================
       TEXT STYLE
    ====================== */
    boldBtn.onclick = () => isBold = !isBold;
    italicBtn.onclick = () => isItalic = !isItalic;
    underlineBtn.onclick = () => isUnderline = !isUnderline;

    addTextBtn.onclick = () => {
        if (!capturedImage) {
            alert("Ambil foto dulu 📸");
            return;
        }

        const text = textInput.value.trim();
        if (!text) {
            alert("Teks masih kosong 🥺");
            return;
        }

        // 🆕 simpan kondisi sebelum teks
        imageBeforeText = ctx.getImageData(0, 0, canvas.width, canvas.height);

        ctx.putImageData(capturedImage, 0, 0);

        let fontStyle = "";
        if (isItalic) fontStyle += "italic ";
        if (isBold) fontStyle += "bold ";

        ctx.font = `${fontStyle}${textSize.value}px Arial`;
        ctx.fillStyle = textColor.value;
        ctx.textAlign = "center";

        const x = canvas.width / 2;
        const y = canvas.height - 20;

        ctx.fillText(text, x, y);

        if (isUnderline) {
            const textWidth = ctx.measureText(text).width;
            ctx.beginPath();
            ctx.moveTo(x - textWidth / 2, y + 4);
            ctx.lineTo(x + textWidth / 2, y + 4);
            ctx.strokeStyle = textColor.value;
            ctx.lineWidth = 2;
            ctx.stroke();
        }

        capturedImage = ctx.getImageData(0, 0, canvas.width, canvas.height);
    };

    /* ======================
       REMOVE TEXT
    ====================== */
    removeTextBtn.onclick = () => {
        if (!imageBeforeText) {
            alert("Belum ada teks yang bisa dihapus 🥺");
            return;
        }

        ctx.putImageData(imageBeforeText, 0, 0);
        capturedImage = imageBeforeText;
    };

    /* ======================
       SAVE & DOWNLOAD
    ====================== */
    savePhotoBtn.onclick = async () => {
        const imageData = canvas.toDataURL("image/png");
        await axios.post("/save-photo", { image: imageData });
        alert("Foto disimpan 💖");
        window.location.href = "/photos";
    };

    downloadPhotoBtn.onclick = () => {
        const link = document.createElement("a");
        link.download = "twibbon.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    };

});
