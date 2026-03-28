// web/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    initSlider();
    animateButtons();
    validateForms();
});

function initSlider() {
    const slider = document.querySelector('.slider');
    if (!slider) return;
    
    let index = 0;
    const slides = document.querySelectorAll('.slider-images img');
    const total = slides.length;
    
    if (total === 0) return;
    
    function showSlide(i) {
        const offset = -i * 100;
        document.querySelector('.slider-images').style.transform = `translateX(${offset}%)`;
    }
    
    function nextSlide() {
        index = (index + 1) % total;
        showSlide(index);
    }
    
    function prevSlide() {
        index = (index - 1 + total) % total;
        showSlide(index);
    }
    
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');
    
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);
    
    setInterval(nextSlide, 3000);
}

function animateButtons() {
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    });
}

function validateForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Пожалуйста, заполните все обязательные поля');
            }
        });
    });
}