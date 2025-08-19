// Get all input elements
const inputs = document.querySelectorAll('.form-control input');

// Add focus and blur events to each input
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('active'); // Add active class for wave effect
        createWave(this); // Create wave animation
    });

    input.addEventListener('blur', function() {
        if (!this.value) {
            this.parentElement.classList.remove('active'); // Remove active class if empty
        }
    });
});

// Function to create wave animation
function createWave(input) {
    const wave = document.createElement('span');
    wave.classList.add('wave');
    const rect = input.getBoundingClientRect();
    wave.style.left = `${event.clientX - rect.left}px`;
    wave.style.top = `${event.clientY - rect.top}px`;
    input.parentElement.appendChild(wave);

    // Animate and remove wave
    setTimeout(() => {
        wave.style.transform = 'scale(2)';
        wave.style.opacity = '0';
    }, 10);

    setTimeout(() => {
        wave.remove();
    }, 500);
}