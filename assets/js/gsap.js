// NOTE: Make sure you have included the GSAP library in your HTML:
// <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

/* ==========================
   HERO-SCOPED CURSOR IMAGE TRAIL
========================== */

const hero = document.querySelector(".agntix-hero");
const layer = document.querySelector(".agntix-cursor-layer");

/* DIGITAL MARKETING IMAGES */
const images = [
    "https://images.unsplash.com/photo-1557804506-669a67965ba0?w=600&q=80", // Digital Marketing
    "https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&q=80", // Teamwork / Strategy
    "https://images.unsplash.com/photo-1545239351-1141bd82e8a6?w=600&q=80", // Social Media
    "https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&q=80", // Code / Development
    "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80", // Data Analysis
    "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&q=80" // SEO / Growth
];

let index = 0;
let lastSpawn = 0;
const spawnGap = 120; // Reduced gap for a smoother, denser trail
const maxImages = 8; // Max images visible at once
const imageSize = 250; // New size for the images

let cursorActive = false;

/* Activate on HERO ONLY */
hero.addEventListener("mouseenter", () => {
    cursorActive = true;
});

hero.addEventListener("mouseleave", () => {
    cursorActive = false;

    // Clean up existing images smoothly
    gsap.to(layer.children, {
        opacity: 0,
        scale: 0.8,
        duration: 0.4,
        stagger: 0.05,
        onComplete: () => {
            layer.innerHTML = "";
        }
    });
});

/* Mouse move ONLY when inside hero */
hero.addEventListener("mousemove", (e) => {
    if (!cursorActive) return;

    const now = Date.now();
    if (now - lastSpawn < spawnGap) return;
    lastSpawn = now;

    spawnImage(e.clientX, e.clientY);
});

function spawnImage(x, y) {
    const el = document.createElement("div");
    el.className = "agntix-float-img";

    const img = document.createElement("img");
    // Use the full URL with embedded w & q parameters from the array
    img.src = images[index % images.length]; 
    index++;

    el.appendChild(img);
    layer.appendChild(el);

    // Initial position set with an offset for the image size and 3D rotation
    gsap.set(el, {
        width: imageSize,
        height: imageSize,
        x: x - (imageSize / 2),
        y: y - (imageSize / 2),
        scale: 0.5, // Start smaller
        opacity: 0,
        rotationX: gsap.utils.random(-15, 15),
        rotationY: gsap.utils.random(-25, 25)
    });

    // Animate in
    gsap.to(el, {
        opacity: 1,
        scale: 1,
        duration: 0.6,
        ease: "power3.out"
    });
    
    // Animate out (Follows the smooth curve of the reference video)
    gsap.to(el, {
        y: "-=60", // Moves up
        x: "+=" + gsap.utils.random(-30, 30), // Drifts slightly left/right
        rotationZ: gsap.utils.random(-15, 15),
        opacity: 0,
        scale: 0.8,
        duration: 2.2, // Longer duration for smoother fade/move
        delay: 0.2, // Wait a moment before fading out
        ease: "power2.out",
        onComplete: () => el.remove()
    });

    // Cleanup to maintain max images
    if (layer.children.length > maxImages) {
        layer.children[0].remove(); // Remove the oldest image immediately
    }
}

// map section
gsap.registerPlugin();

/* Floating map subtle movement */
gsap.to(".map-bg", {
  scale: 1.05,
  duration: 20,
  ease: "none",
  yoyo: true,
  repeat: -1
});

/* Blinking city lights */
gsap.to(".pin", {
  opacity: 0.6,
  duration: 1.5,
  yoyo: true,
  repeat: -1,
  stagger: 0.3
});

/* Comets */
gsap.to(".comet-1", {
  x: "140vw",
  duration: 6,
  repeat: -1,
  ease: "power2.inOut"
});

gsap.to(".comet-2", {
  x: "160vw",
  duration: 8,
  delay: 2,
  repeat: -1,
  ease: "power2.inOut"
});

/* Rocket launch */
gsap.to(".rocket", {
  y: "-140vh",
  duration: 4,
  repeat: -1,
  delay: 5,
  ease: "power4.out"
});
