class Typewriter {
    constructor(elementId, texts, waitTime = 2000) {
        this.element = document.getElementById(elementId);
        this.texts = texts; // Array of strings to type
        this.waitTime = waitTime; // Time to wait before deleting
        this.txt = '';
        this.wordIndex = 0;
        this.isDeleting = false;
        this.type();
    }

    type() {
        const current = this.wordIndex % this.texts.length;
        const fullTxt = this.texts[current];

        if (this.isDeleting) {
            this.txt = fullTxt.substring(0, this.txt.length - 1);
        } else {
            this.txt = fullTxt.substring(0, this.txt.length + 1);
        }

        this.element.innerHTML = this.txt;

        let typeSpeed = 100;

        if (this.isDeleting) {
            typeSpeed /= 2;
        }

        if (!this.isDeleting && this.txt === fullTxt) {
            typeSpeed = this.waitTime; // Buffer at end of word
            this.isDeleting = true;
        } else if (this.isDeleting && this.txt === '') {
            this.isDeleting = false;
            this.wordIndex++;
            typeSpeed = 500; // Pause before start typing new word
        }

        setTimeout(() => this.type(), typeSpeed);
    }
}

// Initialize if element exists
document.addEventListener('DOMContentLoaded', () => {
    const typewriterElement = document.getElementById('code-typewriter');
    if (typewriterElement) {
        new Typewriter('code-typewriter', [
            '<?php echo "Hello World"; ?>',
            'SELECT * FROM success;',
            'import { Innovation } from "ManTech";',
            'git commit -m "New Future";',
            'console.log("Welcome");'
        ]);
    }
});
