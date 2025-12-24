// CAROUSEL FUNCTIONALITY
let currentSlideIndex = 0;

function showSlide(index) {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');

    // Fazer o carrossel circular
    if (index >= slides.length) {
        currentSlideIndex = 0;
    } else if (index < 0) {
        currentSlideIndex = slides.length - 1;
    } else {
        currentSlideIndex = index;
    }

    // Remover classe active de todos os slides e dots
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    // Adicionar classe active ao slide e dot atual
    slides[currentSlideIndex].classList.add('active');
    dots[currentSlideIndex].classList.add('active');
}

function changeSlide(direction) {
    showSlide(currentSlideIndex + direction);
}

function currentSlide(index) {
    showSlide(index);
}

// Auto-play do carrossel a cada 5 segundos
let autoPlayInterval = setInterval(() => {
    changeSlide(1);
}, 5000);

// Pausar auto-play quando o usuário interage com o carrossel
const carouselContainer = document.querySelector('.carousel-container');
if (carouselContainer) {
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(autoPlayInterval);
    });

    carouselContainer.addEventListener('mouseleave', () => {
        autoPlayInterval = setInterval(() => {
            changeSlide(1);
        }, 5000);
    });
}

// FORM AGENDAMENTO
const formularioAgendamento = document.getElementById('formularioAgendamento');
if (formularioAgendamento) {
    formularioAgendamento.addEventListener('submit', (e) => {
        e.preventDefault();

        const nome = formularioAgendamento.querySelector('input[type="text"]').value;
        const telefone = formularioAgendamento.querySelector('input[type="tel"]').value;
        const servico = formularioAgendamento.querySelector('select').value;
        const dataHora = formularioAgendamento.querySelector('input[type="datetime-local"]').value;

        // Validação básica
        if (nome && telefone && servico && dataHora) {
            // Mostrar mensagem de sucesso (você pode integrar com backend depois)
            alert(`Agendamento confirmado!\n\nNome: ${nome}\nTelefone: ${telefone}\nServiço: ${servico}\nData/Hora: ${dataHora}\n\nEntramos em contato em breve!`);

            // Limpar formulário
            formularioAgendamento.reset();
        } else {
            alert('Por favor, preencha todos os campos!');
        }
    });
}

// Smooth scroll para links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animação ao entrar na viewport
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'slideUp 0.6s ease forwards';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Adicionar animação aos cards de serviço
document.querySelectorAll('.servico-card').forEach(card => {
    card.style.opacity = '0';
    observer.observe(card);
});

// Adicionar estilo de animação
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);

// Inicializar primeiro slide
showSlide(0);
