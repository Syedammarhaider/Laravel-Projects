// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
  const boxes = document.querySelectorAll('.box');

  window.addEventListener('scroll', checkBoxes);

  function checkBoxes() {
      const triggerBottom = window.innerHeight / 5 * 4;

      boxes.forEach(box => {
          const boxTop = box.getBoundingClientRect().top;

          if (boxTop < triggerBottom) {
              box.classList.add('show');
          } else {
              box.classList.remove('show');
          }
      });
  }

  // Initial check to show boxes if already in view
  checkBoxes();
});