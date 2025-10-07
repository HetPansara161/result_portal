document.addEventListener("DOMContentLoaded", () => {
  // FAQ toggle animation
  document.querySelectorAll(".faq-q").forEach((q) => {
    q.addEventListener("click", () => {
      const faq = q.closest(".faq");
      faq.classList.toggle("open");
    });
  });

  // Popup auto-close
  const popup = document.querySelector(".popup");
  if (popup) {
    setTimeout(() => popup.classList.add("hide"), 3000);
  }
});
