const container = document.querySelector('.container');
const sections = gsap.utils.toArray('.container section');
const texts = gsap.utils.toArray('.anim');
const mask = document.querySelector('.mask');


let scrollTween = gsap.to(sections, {
  xPercent: -100 * (sections.length - 1),
  ease: "none",
  scrollTrigger: {
    trigger: ".container",
    pin: true,
    scrub: 1,
    end: () => "+=" + container.offsetWidth,
    snap: 1 / (sections.length - 1),
    markers: false
  }
});


gsap.to(mask, {
  width: "100%",
  scrollTrigger: {
    trigger: ".wrapper",
    start: "top left",
    scrub: 1
  }
});


sections.forEach((section) => {
  const text = section.querySelectorAll(".anim");
  if (text.length === 0) return;

  gsap.from(text, {
    y: -100,
    opacity: 0,
    duration: 1.5,
    ease: "power2.out",
    stagger: 0.2,
    scrollTrigger: {
      trigger: section,
      containerAnimation: scrollTween,
      start: "left center",
      markers: false
    }
  });
});


ScrollTrigger.refresh();


gsap.registerPlugin(ScrollTrigger);

ScrollTrigger.create({
  trigger: "#Education",
  start: "top center",
  onEnter: () => document.querySelector(".floating-bar").classList.add("visible"),
  onLeaveBack: () => document.querySelector(".floating-bar").classList.remove("visible"),
});

