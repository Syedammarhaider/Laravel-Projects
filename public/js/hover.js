
  const container = document.getElementById('container');
  const colors = ['#e74c3c', '#8e44ad', '#3498db', '#e67e22', '#2ecc71'];
  const ROWS = 20;  // Updated to 20 rows
  const COLS = 90;  // Updated to 60 columns
  const SQUARES = ROWS * COLS; // 1200 squares

  for (let i = 0; i < SQUARES; i++) {
    const square = document.createElement('div');
    square.classList.add('square');

    square.addEventListener('mouseover', () => setColor(square));
    square.addEventListener('mouseout', () => removeColor(square));

    container.appendChild(square);
  }

  function setColor(element) {
    const color = getRandomColor();
    const number = getRandomNumber();

    element.style.background = color;
    element.style.boxShadow = `0 0 2px ${color}, 0 0 2px ${color}`;
    element.setAttribute('title', `Color: ${color}\nNumber: ${number}`);
  }

  function removeColor(element) {
    element.style.background = '#1d1d1d';
    element.style.boxShadow = '0 0 2px #000';
    element.removeAttribute('title');
  }

  function getRandomColor() {
    return colors[Math.floor(Math.random() * colors.length)];
  }

  function getRandomNumber() {
    return Math.floor(Math.random() * 50);
  }