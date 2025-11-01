let currentTarget = null;

// Open the camera modal
function openCamera(targetField) {
    currentTarget = targetField;

            //    height: 100vh;z
            // background: rgba(0,0,0,0.7);

    // Create modal only if it doesn't already exist
    if (!document.getElementById("camera-modal")) {
        const modalHTML = `
        <div id="camera-modal" style="
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        ">
            <video id="camera-video" autoplay playsinline style="max-width: 100%; max-height: 70vh; border: 5px solid white;"></video>
            <canvas id="camera-canvas" style="display:none;"></canvas>
            <div style="margin-top:10px;">
                <button onclick="takePhoto()" class="btn btn-sm btn-success">Capture</button>
                <button onclick="closeCamera()" class="btn btn-sm btn-secondary">Cancel</button>
            </div>
        </div>
        `;
        document.body.insertAdjacentHTML("beforeend", modalHTML);
    }

    const video = document.getElementById("camera-video");

    // Prefer back camera on mobile
    const constraints = {
        video: {
            // facingMode: "environment",
            facingMode: "user", // front camera
        },
        audio: false,
    };

    navigator.mediaDevices
        .getUserMedia(constraints)
        .then((stream) => {
            video.srcObject = stream;
            document.getElementById("camera-modal").style.display = "flex";
        })
        .catch((err) => {
            console.error("Camera access error:", err);

            let message = "Camera access was denied or not available.";

            if (err.name === "NotAllowedError") {
                message = "Permission to access the camera was denied.";
            } else if (err.name === "NotFoundError") {
                message = "No camera device was found.";
            } else if (err.name === "NotReadableError") {
                message = "Camera is already in use by another application.";
            }

            alert(message);
        });
}

// Capture the photo from video
function takePhoto() {
    const video = document.getElementById("camera-video");
    const canvas = document.getElementById("camera-canvas");
    const context = canvas.getContext("2d");

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const dataUrl = canvas.toDataURL("image/png");

    // Store to hidden input
    const input = document.getElementById(currentTarget);
    if (input) input.value = dataUrl;

    // Preview image
    const preview = document.getElementById(currentTarget + "-preview");
    const previewContainer = document.getElementById(
        currentTarget + "-preview-container"
    );
    if (preview && previewContainer) {
        preview.src = dataUrl;
        previewContainer.style.display = "block";
    }

    // Hide capture button
    const captureBtn = document.getElementById(currentTarget + "-capture-btn");
    if (captureBtn) captureBtn.style.display = "none";

    closeCamera();
}

// Close the camera modal and stop the video stream
function closeCamera() {
    const modal = document.getElementById("camera-modal");
    const video = document.getElementById("camera-video");
    if (video && video.srcObject) {
        video.srcObject.getTracks().forEach((track) => track.stop());
        video.srcObject = null;
    }
    if (modal) modal.style.display = "none";
}

// Remove captured image and show capture button again
function removeCaptured(target) {
    const input = document.getElementById(target);
    const preview = document.getElementById(target + "-preview");
    const previewContainer = document.getElementById(
        target + "-preview-container"
    );
    const captureBtn = document.getElementById(target + "-capture-btn");

    if (input) input.value = "";
    if (preview) preview.src = "";
    if (previewContainer) previewContainer.style.display = "none";
    if (captureBtn) captureBtn.style.display = "block";
}
