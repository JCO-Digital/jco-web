// Make YOAST FAQ block an accordion: one answer open at a time.
document.addEventListener("DOMContentLoaded", () => {
  const faqQuestions = document.querySelectorAll(
    ".schema-faq-section .schema-faq-question",
  );

  faqQuestions.forEach((question, index) => {
    // Convert the question to a button element for accessibility.
    const button = document.createElement("button");
    button.type = "button";
    button.className = question.className;
    button.innerHTML = question.innerHTML;
    button.setAttribute("aria-expanded", "false");

    const answer = question.nextElementSibling as HTMLElement | null;
    if (answer) {
      const section = question.closest(".schema-faq-section");
      answer.id ||= `${section?.id || `faq-${index}`}-answer`;
      button.setAttribute("aria-controls", answer.id);
    }

    question.replaceWith(button);

    // Toggle this answer and close the others.
    button.addEventListener("click", () => {
      if (!answer) return;
      const isOpen = answer.classList.contains("faq-a-open");

      document
        .querySelectorAll(".schema-faq-section .schema-faq-question")
        .forEach((q) => {
          const ans = q.nextElementSibling as HTMLElement | null;
          if (ans) {
            ans.classList.remove("faq-a-open");
            ans.style.height = "0";
          }
          q.classList.remove("faq-q-open");
          q.setAttribute("aria-expanded", "false");
        });

      if (!isOpen) {
        button.classList.add("faq-q-open");
        button.setAttribute("aria-expanded", "true");
        answer.classList.add("faq-a-open");
        answer.style.height = `${answer.scrollHeight}px`;
      }
    });
  });
});
