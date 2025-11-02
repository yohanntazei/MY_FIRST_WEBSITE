const experiences = [
  {
    title: "Data inputter",
    info: ["Temp work", "Kelly Services", "Paris 19e", "July 2021"],
    desc: "Input Data for a Health Institution in a Team of 10.",
    skills: ["Platform Use", "Data Entry", "Attention to Detail"]
  },
  {
    title: "Order picker / Delivery person",
    info: ["Permanent Contract", "Chronodrive", "Cergy - Nov. 2022/Apr. 2023", "Herblay - Sep. 2023/Aug. 2024"],
    desc: "Prepare orders for customers in given time for the client to come pick them up. Following strict hygiene procedures. Delivering orders right to the customer vehicule boot and helping the customer to fill it. Take take of returns and any issues during the process. Team of 20/25 in different sectors.",
    skills: ["Logistics", "Teamwork", "Customer service"]
  },
  {
    title: "Retail employee",
    info: ["Permanent Contract", "ASWO International Services France", "Neuville-sur-Oise", "Jan. 2025/Jun. 2025"],
    desc: "Prepare part of orders for customers in given time fot the different delivery compagnies to come pick them up. Following strict procedures. Helping package some orders that can't go to the Automatic Packager. Alert any returns, stock missing and anomalies. Team of 250 in different sectors.",
    skills: ["Retail", "Stock management", "Communication"]
  }
];

document.addEventListener("DOMContentLoaded", () => {
  const jobTitle = document.getElementById("job-title");
  const jobInfo = document.getElementById("job-info");
  const jobDesc = document.getElementById("job-desc");
  const skillsList = document.getElementById("skills-list");
  const prevBtn = document.getElementById("prev");
  const nextBtn = document.getElementById("next");

  if (!jobTitle || !jobInfo || !jobDesc || !skillsList || !prevBtn || !nextBtn) {
    console.error("Elements manquants. Vérifie les IDs dans ton HTML.");
    return;
  }

  let currentIndex = 0;

  function renderExperience(index) {
    const exp = experiences[index];
    jobTitle.textContent = exp.title;
    jobInfo.innerHTML = exp.info.map(i => `<li>${i}</li>`).join("");
    jobDesc.textContent = exp.desc;
    skillsList.innerHTML = exp.skills.map(s => `<li>${s}</li>`).join("");
  }

  prevBtn.addEventListener("click", () => {
    currentIndex = (currentIndex - 1 + experiences.length) % experiences.length;
    renderExperience(currentIndex);
  });

  nextBtn.addEventListener("click", () => {
    currentIndex = (currentIndex + 1) % experiences.length;
    renderExperience(currentIndex);
  });

  renderExperience(currentIndex);
});