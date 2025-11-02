const buttons = document.querySelectorAll(".interests-menu button");
const image = document.getElementById("interest-image");

const images = {
  sports: "images/sports.jpg",
  food: "images/food.jpg",
  music: "images/music.jpg"
};

buttons.forEach(btn => {
  btn.addEventListener("click", () => {
    buttons.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    image.classList.add("fade-out");

    setTimeout(() => {
      const interest = btn.getAttribute("data-interest");
      image.src = images[interest];
      image.alt = interest;

      image.classList.remove("fade-out");
    }, 100);
  });
});