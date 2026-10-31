(() => {
  const portrait = document.querySelector('.portrait');
  const image = portrait?.querySelector('img');
  const canvas = portrait?.querySelector('canvas');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!portrait || !image || !canvas || motion.matches) return;

  const context = canvas.getContext('2d');
  if (!context) return;

  let particles = [];
  let width = 0;
  let height = 0;
  let radius = 0;
  let frameId = 0;
  let started = false;

  function prepare() {
    width = Math.round(portrait.clientWidth);
    height = Math.round(portrait.clientHeight);
    if (!width || !height || !image.naturalWidth) return false;

    const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(width * pixelRatio);
    canvas.height = Math.round(height * pixelRatio);
    context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

    const sampleCanvas = document.createElement('canvas');
    sampleCanvas.width = width;
    sampleCanvas.height = height;
    const sampleContext = sampleCanvas.getContext('2d', { willReadFrequently: true });
    if (!sampleContext) return false;
    sampleContext.drawImage(image, 0, 0, width, height);
    let pixels;
    try {
      pixels = sampleContext.getImageData(0, 0, width, height).data;
    } catch {
      return false;
    }
    const step = width < 180 ? 2 : 5;
    radius = step * 0.52;
    particles = [];

    for (let row = 0, y = step / 2; y < height; row++, y += step) {
      const xOffset = (row % 2) * (step / 2);
      for (let x = step / 2 + xOffset; x < width; x += step) {
        const offset = (Math.floor(y) * width + Math.floor(x)) * 4;
        const alpha = pixels[offset + 3] / 255;
        if (alpha < 0.125) continue;
        particles.push({
          x, y,
          alpha,
          startX: width / 2 + (Math.random() - 0.5) * width * 0.7,
          startY: height / 2 + (Math.random() - 0.5) * height * 0.7,
          delay: Math.random() * 0.25,
          color: `rgb(${pixels[offset]}, ${pixels[offset + 1]}, ${pixels[offset + 2]})`
        });
      }
    }
    return true;
  }

  function draw(progress) {
    context.clearRect(0, 0, width, height);
    for (const particle of particles) {
      const local = Math.max(0, Math.min(1, (progress - particle.delay) / (1 - particle.delay)));
      const eased = 1 - Math.pow(1 - local, 3);
      context.globalAlpha = (0.25 + local * 0.75) * particle.alpha;
      context.fillStyle = particle.color;
      context.beginPath();
      context.arc(
        particle.startX + (particle.x - particle.startX) * eased,
        particle.startY + (particle.y - particle.startY) * eased,
        radius, 0, Math.PI * 2
      );
      context.fill();
    }
    context.globalAlpha = 1;
  }

  function start() {
    if (started || motion.matches || !prepare()) return;
    started = true;
    draw(0);
    portrait.classList.add('is-particles');
    let startTime;
    function animate(time) {
      startTime ??= time;
      const progress = Math.min((time - startTime) / 1700, 1);
      draw(progress);
      if (progress < 1) frameId = requestAnimationFrame(animate);
      else portrait.classList.add('is-clear');
    }
    frameId = requestAnimationFrame(animate);
  }

  function watch() {
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
          observer.disconnect();
          start();
        }
      }, { threshold: 0.15 });
      observer.observe(portrait);
    } else {
      start();
    }
  }

  if (image.complete && image.naturalWidth) watch();
  else image.addEventListener('load', watch, { once: true });

  if ('ResizeObserver' in window) {
    new ResizeObserver(() => {
      if (!started || (Math.round(portrait.clientWidth) === width && Math.round(portrait.clientHeight) === height)) return;
      cancelAnimationFrame(frameId);
      if (prepare()) {
        draw(1);
        portrait.classList.add('is-clear');
      }
    }).observe(portrait);
  }

  motion.addEventListener?.('change', (event) => {
    if (!event.matches) return;
    cancelAnimationFrame(frameId);
    portrait.classList.remove('is-particles', 'is-clear');
  });
})();
