"use strict";

/* ==============================
   TITLE SLIDE (RIGHT → LEFT)
============================== */
gsap.to(".agntix-marquee span", {
  xPercent: -50,
  duration: 18,
  ease: "none",
  repeat: -1
});

/* ==============================
   CURSOR IMAGE TRAIL SYSTEM
============================== */

const layer = document.querySelector(".agntix-cursor-layer");

const images = [
  "https://picsum.photos/400/600?1",
  "https://picsum.photos/400/600?2",
  "https://picsum.photos/400/600?3",
  "https://picsum.photos/400/600?4",
  "https://picsum.photos/400/600?5",
  "https://picsum.photos/400/600?6"
];

let imgIndex = 0;
let lastTime = 0;
const spawnDelay = 120; // ms
const maxImages = 8;

document.addEventListener("mousemove", (e) => {
  const now = Date.now();
  if (now - lastTime < spawnDelay) return;
  lastTime = now;

  spawnImage(e.clientX, e.clientY);
});

function spawnImage(x, y) {
  const wrapper = document.createElement("div");
  wrapper.className = "agntix-float-img";

  const img = document.createElement("img");
  img.src = images[imgIndex % images.length];
  imgIndex++;

  wrapper.appendChild(img);
  layer.appendChild(wrapper);

  // Initial state
  gsap.set(wrapper, {
    x: x - 140,
    y: y - 190,
    scale: 0.85,
    opacity: 0,
    rotationX: gsap.utils.random(-12, 12),
    rotationY: gsap.utils.random(-18, 18)
  });

  // Animate in
  gsap.to(wrapper, {
    opacity: 1,
    scale: 1,
    duration: 0.4,
    ease: "power3.out"
  });

  // Drift + fade
  gsap.to(wrapper, {
    y: "+=60",
    opacity: 0,
    scale: 0.9,
    rotationZ: gsap.utils.random(-8, 8),
    duration: 1.6,
    ease: "power2.out",
    onComplete: () => wrapper.remove()
  });

  // Cleanup old images
  if (layer.children.length > maxImages) {
    layer.removeChild(layer.firstChild);
  }
}
