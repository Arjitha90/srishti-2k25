
window.onload = () => {
  const tl = gsap.timeline({ defaults: { duration: 0.8, ease: "power2.out" } });

  tl.from(".header", { opacity: 0, y: -50 })
    .from("#mainlogo", { opacity: 0, y: -40 }, "-=0.4")
    .from(".subtitle", { opacity: 0, y: -30 }, "-=0.4")

    .from(".footer", { opacity: 0, y: 50 }, "-=0.2");
};
        // Register ScrollTrigger plugin

