window.addEventListener("beforeunload", () => {
  localStorage.setItem("scrollY", window.scrollY);
});

window.addEventListener("load", () => {
  const scrollY = localStorage.getItem("scrollY");
  if (scrollY) {
    window.scrollTo(0, parseInt(scrollY));
  }
});

window.addEventListener("load", () => {
  setTimeout(() => {
    const scrollY = localStorage.getItem("scrollY");
    if (scrollY) {
      window.scrollTo(0, parseInt(scrollY));
    }
  }, 500);
});