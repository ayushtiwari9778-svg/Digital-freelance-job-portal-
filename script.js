document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".nav-links");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      const open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  const search = document.getElementById("jobSearch");
  const cards = Array.from(document.querySelectorAll(".searchable-job"));
  const noResults = document.getElementById("noSearchResults");
  if (search) {
    search.addEventListener("input", function () {
      const term = search.value.trim().toLowerCase();
      let visible = 0;
      cards.forEach(function (card) {
        const match = card.dataset.search.includes(term);
        card.classList.toggle("hidden", !match);
        if (match) visible++;
      });
      if (noResults) noResults.classList.toggle("hidden", visible !== 0);
    });
  }
});
