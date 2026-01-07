console.log('twibbon.js LOADED');

/* =====================================
    DATA FRAME (DEFAULT / FALLBACK)
===================================== */
let layouts = [
  { id: 1, thumb: '/img/frames/1.png', frame: '/img/frames/1.png' },
  { id: 2, thumb: '/img/frames/2.png', frame: '/img/frames/2.png' },
  { id: 3, thumb: '/img/frames/3.png', frame: '/img/frames/3.png' },
  { id: 4, thumb: '/img/frames/4.png', frame: '/img/frames/4.png' },
  { id: 5, thumb: '/img/frames/5.png', frame: '/img/frames/5.png' },
  { id: 6, thumb: '/img/frames/6.png', frame: '/img/frames/6.png' }
];

let selectedFrameUrl = '';
let video, canvas, ctx, countdownEl;

/* =====================================
    VARIABEL UNTUK ZOOM & PAN
===================================== */
let capturedImage = null; // Menyimpan raw foto dari webcam
let zoomScale = 1;
let offsetX = 0;
let offsetY = 0;
let isDragging = false;
let startX, startY;

/* =====================================
    NAVIGASI HALAMAN (GLOBAL)
===================================== */
window.navigateTo = function (target) {
  document.querySelectorAll('.page').forEach(page => {
    page.classList.add('hidden');
    page.style.display = 'none';
  });

  const activePage = document.getElementById(`${target}-page`);
  if (activePage) {
    activePage.classList.remove('hidden');
    activePage.style.display = 'block';
  }

  document.querySelectorAll('.nav-item').forEach(nav => {
    nav.classList.remove('active');
    if (nav.id === `nav-${target}`) {
      nav.classList.add('active');
    }
  });

  if (target === 'processing') startWebcam();
  else stopWebcam();
};

/* =====================================
    WEBCAM
===================================== */
async function startWebcam() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({
      video: { width: 600, height: 600 }
    });

    video.srcObject = stream;
    await video.play();

    // Reset transformasi saat buka webcam baru
    zoomScale = 1;
    offsetX = 0;
    offsetY = 0;
    capturedImage = null;

    video.classList.remove('hidden');
    canvas.classList.add('hidden');
    
    // Sembunyikan slider zoom saat kamera aktif
    if(document.getElementById('zoom-controls')) {
        document.getElementById('zoom-controls').classList.add('hidden');
    }

    document.getElementById('capture-btn').classList.remove('hidden');
    document.getElementById('after-capture-btns').classList.add('hidden');

  } catch (err) {
    alert('Camera access is required!');
    console.error(err);
  }
}

function stopWebcam() {
  if (video && video.srcObject) {
    video.srcObject.getTracks().forEach(track => track.stop());
    video.srcObject = null;
  }
}

/* =====================================
    RENDER PILIHAN FRAME
===================================== */
function renderLayouts() {
  const list = document.getElementById('layout-list');
  if (!list) return;

  list.innerHTML = '';

  layouts.forEach((layout, index) => {
    const item = document.createElement('div');
    item.className = 'layout-item';

    item.innerHTML = `
      <img src="${layout.thumb}" alt="Frame ${layout.id}">
      <div class="layout-number">${index + 1}</div>
    `;

    item.addEventListener('click', () => {
      selectedFrameUrl = layout.frame;

      document.querySelectorAll('.layout-item')
        .forEach(el => el.classList.remove('selected'));

      item.classList.add('selected');
      navigateTo('processing');
    });

    list.appendChild(item);
  });
}

/* =====================================
    COUNTDOWN TIMER (3–2–1)
===================================== */
function startCountdown(callback) {
  let count = 3;
  countdownEl.textContent = count;
  countdownEl.classList.remove('hidden');

  const timer = setInterval(() => {
    count--;

    if (count === 0) {
      clearInterval(timer);
      countdownEl.classList.add('hidden');
      callback();
    } else {
      countdownEl.textContent = count;
    }
  }, 1000);
}

/* =====================================
    FUNGSI DRAW (RE-RENDER CANVAS)
===================================== */
function drawTwibbon() {
    if (!capturedImage) return;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // 1. Gambar Foto (dengan Zoom dan Offset)
    ctx.save();
    ctx.translate(canvas.width / 2 + offsetX, canvas.height / 2 + offsetY);
    ctx.scale(zoomScale, zoomScale);
    // Gambar foto di tengah
    ctx.drawImage(capturedImage, -canvas.width / 2, -canvas.height / 2, canvas.width, canvas.height);
    ctx.restore();

    // 2. Gambar Frame (selalu di atas)
    const frameImg = new Image();
    frameImg.src = selectedFrameUrl;
    frameImg.onload = () => {
        ctx.drawImage(frameImg, 0, 0, canvas.width, canvas.height);
    };
}

/* =====================================
    CAPTURE FOTO + FRAME (MODIFIED)
===================================== */
function capturePhoto() {
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;

  // Simpan raw foto dari video
  const tempCanvas = document.createElement('canvas');
  tempCanvas.width = canvas.width;
  tempCanvas.height = canvas.height;
  tempCanvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
  
  capturedImage = new Image();
  capturedImage.src = tempCanvas.toDataURL('image/png');

  capturedImage.onload = () => {
    video.classList.add('hidden');
    canvas.classList.remove('hidden');

    document.getElementById('capture-btn').classList.add('hidden');
    document.getElementById('after-capture-btns').classList.remove('hidden');
    
    // Tampilkan kontrol zoom 
    if(document.getElementById('zoom-controls')) {
        document.getElementById('zoom-controls').classList.remove('hidden');
    }

    drawTwibbon();
  };
}

/* =====================================
    LOAD FRAME DARI ADMIN (API)
===================================== */
function loadFramesFromAPI() {
  fetch('/api/frames')
    .then(res => {
      if (!res.ok) throw new Error('API error');
      return res.json();
    })
    .then(data => {
      if (Array.isArray(data) && data.length > 0) {
        layouts = data.map(frame => ({
          id: frame.id,
          thumb: '/img/frames/' + frame.image,
          frame: '/img/frames/' + frame.image
        }));
        console.log('Frames loaded from admin');
      } else {
        console.warn('API empty, using default frames');
      }
      renderLayouts();
    })
    .catch(err => {
      console.warn('Using default frames', err);
      renderLayouts();
    });
}

/* =====================================
    DOM READY
===================================== */
document.addEventListener('DOMContentLoaded', () => {

  video = document.getElementById('webcam');
  canvas = document.getElementById('twibbon-canvas');
  ctx = canvas.getContext('2d');
  countdownEl = document.getElementById('countdown-overlay');

  document.getElementById('capture-btn').addEventListener('click', () => {
    if (!selectedFrameUrl) {
      alert('Please choose a layout first!');
      return;
    }
    startCountdown(capturePhoto);
  });

  document.getElementById('retake-btn')
    .addEventListener('click', startWebcam);

  document.getElementById('done-btn')
    .addEventListener('click', () => {
      document.getElementById('final-twibbon-image').src =
        canvas.toDataURL('image/png');
      navigateTo('result');
    });

  document.getElementById('download-btn')
    .addEventListener('click', () => {
      const link = document.createElement('a');
      link.href = canvas.toDataURL('image/png');
      link.download = 'twibies-twibbon.png';
      link.click();
    });

  /* LOGIKA UPLOAD FRAME SENDIRI */
  const uploadInput = document.getElementById('user-frame-upload');
  if (uploadInput) {
      uploadInput.addEventListener('change', function(e) {
          const file = e.target.files[0];
          if (file) {
              const reader = new FileReader();
              reader.onload = function(event) {
                  selectedFrameUrl = event.target.result; 
                  navigateTo('processing');
              };
              reader.readAsDataURL(file);
          }
      });
  }

  /* EVENT UNTUK ZOOM (SLIDER) */
  const zoomSlider = document.getElementById('zoom-slider');
  if(zoomSlider) {
    zoomSlider.addEventListener('input', (e) => {
        zoomScale = parseFloat(e.target.value);
        drawTwibbon();
    });
  }

  /* EVENT UNTUK PAN (GESER MOUSE) */
  canvas.addEventListener('mousedown', (e) => {
    if (!capturedImage) return;
    isDragging = true;
    startX = e.offsetX - offsetX;
    startY = e.offsetY - offsetY;
    canvas.style.cursor = 'grabbing';
  });

  window.addEventListener('mousemove', (e) => {
    if (!isDragging) return;
    offsetX = e.offsetX - startX;
    offsetY = e.offsetY - startY;
    drawTwibbon();
  });

  window.addEventListener('mouseup', () => {
    isDragging = false;
    canvas.style.cursor = 'move';
  });

  document.getElementById('right-arrow').onclick = () => {
    document.getElementById('layout-list')
      .scrollBy({ left: 250, behavior: 'smooth' });
  };

  document.getElementById('left-arrow').onclick = () => {
    document.getElementById('layout-list')
      .scrollBy({ left: -250, behavior: 'smooth' });
  };

  loadFramesFromAPI();
  navigateTo('home');
});

/* =====================================
    LOG PEMAKAIAN TWIBBON (GUEST)
===================================== */
function logTwibbonUsage() {
  fetch('/api/twibbon-log', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content')
    },
    body: JSON.stringify({
      frame_url: selectedFrameUrl,
      image: canvas.toDataURL('image/png')
    })
  })
  .then(res => res.json())
  .then(data => {
    console.log('Twibbon usage logged');
  })
  .catch(err => {
    console.warn('Failed log twibbon', err);
  });
}