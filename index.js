document.getElementById('email').addEventListener('input', function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const feedback = document.createElement('span');
    feedback.style.color = emailRegex.test(email) ? 'green' : 'red';
    feedback.textContent = emailRegex.test(email) ? '✔️ Valid' : '❌ Invalid email';
    this.parentNode.appendChild(feedback);
    setTimeout(() => feedback.remove(), 2000);
});