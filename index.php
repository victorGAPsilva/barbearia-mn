\<s!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbearia MN - Estilo e Tradição</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/carousel.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/scheduling.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- HEADER -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <h1>BARBEARIA<span class="highlight">MN</span></h1>
            </div>
            <nav class="nav-menu">
                <ul>
                    <li><a href="#carrossel">Galeria</a></li>
                    <li><a href="#servicos">Serviços</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#agendamento" class="btn-agendamento">Agendar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h2>Cortes de Qualidade Premium</h2>
            <p>Estilo, precisão e profissionalismo em cada detalhe</p>
            <a href="#agendamento" class="btn-hero">Agende sua visita</a>
        </div>
    </section>

    <!-- CAROUSEL SECTION -->
    <section id="carrossel" class="carousel-section">
        <h2 class="section-title">Nossa Galeria de Cortes</h2>
        <div class="carousel-container">
            <div class="carousel">
                <div class="carousel-slide active">
                    <div class="slide-placeholder">
                        <span>Corte Clássico</span>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="slide-placeholder">
                        <span>Corte Moderno</span>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="slide-placeholder">
                        <span>Degradê Fino</span>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="slide-placeholder">
                        <span>Linha e Desenho</span>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="slide-placeholder">
                        <span>Barba Impecável</span>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="slide-placeholder">
                        <span>Coloração Premium</span>
                    </div>
                </div>
            </div>
            <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
            <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
        </div>
        <div class="carousel-dots">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
            <span class="dot" onclick="currentSlide(4)"></span>
            <span class="dot" onclick="currentSlide(5)"></span>
        </div>
    </section>

    <!-- SERVIÇOS SECTION -->
    <section id="servicos" class="servicos">
        <h2 class="section-title">Nossos Serviços</h2>
        <div class="servicos-grid" id="servicos-grid">
            <!-- Preenchido via JS -->
            <div class="servico-card">
                <p>Carregando serviços...</p>
            </div>
        </div>
    </section>

    <!-- SOBRE SECTION -->
    <section id="sobre" class="sobre">
        <div class="sobre-content">
            <h2>Sobre a Barbearia MN</h2>
            <p>Somos uma barbearia tradicional que une técnicas clássicas com tendências modernas. Nossos barbeiros são profissionais experientes, dedicados a proporcionar um atendimento de excelência com qualidade premium em cada serviço.</p>
            <p>Com mais de 10 anos de experiência, a Barbearia MN é referência em estilo e qualidade. Trabalhamos com os melhores produtos do mercado e oferecemos um ambiente aconchegante e profissional.</p>
            <div class="sobre-stats">
                <div class="stat">
                    <h3>5000+</h3>
                    <p>Clientes Satisfeitos</p>
                </div>
                <div class="stat">
                    <h3>10+</h3>
                    <p>Anos de Experiência</p>
                </div>
                <div class="stat">
                    <h3>5</h3>
                    <p>Barbeiros Experientes</p>
                </div>
            </div>
        </div>
    </section>

    <!-- AGENDAMENTO SECTION -->
    <section id="agendamento" class="agendamento">
        <h2 class="section-title">Agende sua Visita</h2>
        <form class="agendamento-form" id="formAgendamento">
            <input type="text" id="nome" placeholder="Seu Nome" required>
            <input type="tel" id="telefone" placeholder="Seu Telefone" required>
            <select id="servicoSelect" required>
                <option value="" disabled selected>Selecione um serviço...</option>
                <option value="" disabled>Carregando serviços...</option>
            </select>

            <!-- Custom Date Picker -->
            <div class="datetime-picker">
                <span class="picker-label">Escolha o Dia</span>
                <div class="days-container" id="days-container">
                    <!-- JS will populate -->
                </div>

                <span class="picker-label">Escolha o Horário</span>
                <div class="time-grid" id="time-grid">
                    <p style="color: #666; font-size: 0.9rem;">Selecione um dia primeiro.</p>
                </div>
            </div>

            <input type="datetime-local" id="data_hora" required class="hidden-input">
            <button type="submit" class="btn-submit">Confirmar Agendamento</button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>BARBEARIA MN</h3>
                <p>Estilo & Tradição</p>
            </div>
            <div class="footer-section">
                <h3>Contato</h3>
                <p>📱 (11) 98765-4321</p>
                <p>📧 contato@barbeariamn.com</p>
            </div>
            <div class="footer-section">
                <h3>Horário</h3>
                <p>Seg-Sex: 09:00 - 19:00</p>
                <p>Sábado: 09:00 - 17:00</p>
                <p>Domingo: Fechado</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Barbearia MN. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="assets/js/carousel.js"></script>
    <script src="assets/js/api.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            // Carregar Serviços
            const grid = document.getElementById('servicos-grid');
            const select = document.getElementById('servicoSelect');
            
            try {
                const servicos = await fetchServicos();
                
                if (servicos && servicos.length > 0) {
                    // Limpar loading
                    grid.innerHTML = '';
                    select.innerHTML = '<option value="" disabled selected>Selecione um serviço...</option>';

                    // Função para escolher ícone
                    const getIcon = (nome) => {
                        const n = nome.toLowerCase();
                        if (n.includes('barba')) return '<i class="fas fa-user-tie"></i>';
                        if (n.includes('sobrancelha')) return '<i class="fas fa-eye"></i>';
                        if (n.includes('lavagem') || n.includes('hidrata')) return '<i class="fas fa-pump-soap"></i>';
                        if (n.includes('completo')) return '<i class="fas fa-star"></i>';
                        return '<i class="fas fa-scissors"></i>';
                    };

                    servicos.forEach(servico => {
                        // Adicionar ao Grid
                        const card = document.createElement('div');
                        card.className = 'servico-card';
                        card.innerHTML = `
                            <div class="servico-icon">${getIcon(servico.nome)}</div>
                            <h3>${servico.nome}</h3>
                            <p>${servico.descricao || ''}</p>
                            <span class="preco">R$ ${parseFloat(servico.preco).toFixed(2).replace('.', ',')}</span>
                        `;
                        grid.appendChild(card);

                        // Adicionar ao Select
                        const option = document.createElement('option');
                        option.value = servico.id;
                        option.textContent = `${servico.nome} - R$ ${parseFloat(servico.preco).toFixed(2).replace('.', ',')}`;
                        select.appendChild(option);
                    });
                } else {
                    grid.innerHTML = '<p>Nenhum serviço disponível no momento.</p>';
                    select.innerHTML = '<option value="" disabled>Nenhum serviço disponível</option>';
                }
            } catch (error) {
                console.error('Erro ao carregar:', error);
                grid.innerHTML = '<p>Erro ao carregar serviços.</p>';
                select.innerHTML = '<option value="" disabled>Erro ao carregar serviços</option>';
            }

            // Handle Form Submit
            document.getElementById('formAgendamento').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const dataHoraInput = document.getElementById('data_hora');
                if (!dataHoraInput.value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Atenção',
                        text: 'Por favor, selecione um dia e um horário.',
                        confirmButtonColor: '#d4af37',
                        background: '#1a1a1a',
                        color: '#fff'
                    });
                    return;
                }

                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Enviando...';

                const data = {
                    nome: document.getElementById('nome').value,
                    telefone: document.getElementById('telefone').value,
                    servico: document.getElementById('servicoSelect').value,
                    data_hora: dataHoraInput.value
                };

                const result = await createAgendamento(data);
                
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;

                if (result && !result.error) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Agendado!',
                        text: 'Agendamento realizado com sucesso!',
                        confirmButtonColor: '#d4af37',
                        background: '#1a1a1a',
                        color: '#fff'
                    });
                    e.target.reset();
                    // Reset custom picker
                    document.querySelectorAll('.day-card.selected, .time-slot.selected').forEach(el => el.classList.remove('selected'));
                    document.getElementById('data_hora').value = '';
                    // Reload page to refresh availability if needed
                    window.location.reload();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao realizar agendamento. Tente novamente.',
                        confirmButtonColor: '#d4af37',
                        background: '#1a1a1a',
                        color: '#fff'
                    });
                }
            });

            // Initialize Custom Picker
            initDatePicker();
        });

        function initDatePicker() {
            const daysContainer = document.getElementById('days-container');
            const timeGrid = document.getElementById('time-grid');
            const hiddenInput = document.getElementById('data_hora');
            
            const days = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
            const today = new Date();
            let selectedDate = null;

            // Generate next 14 days
            for (let i = 0; i < 14; i++) {
                const date = new Date(today);
                date.setDate(today.getDate() + i);
                
                // Skip Sundays (if closed)
                if (date.getDay() === 0) continue;

                const dayCard = document.createElement('div');
                dayCard.className = 'day-card';
                dayCard.innerHTML = `
                    <span class="day-name">${days[date.getDay()]}</span>
                    <span class="day-number">${date.getDate()}</span>
                `;
                
                dayCard.onclick = () => {
                    document.querySelectorAll('.day-card').forEach(c => c.classList.remove('selected'));
                    dayCard.classList.add('selected');
                    selectedDate = date;
                    generateTimeSlots(date);
                    hiddenInput.value = ''; // Reset time until selected
                };

                daysContainer.appendChild(dayCard);
            }

            function generateTimeSlots(date) {
                timeGrid.innerHTML = '';
                const startHour = 9;
                const endHour = (date.getDay() === 6) ? 17 : 19; // Sat closes earlier

                for (let h = startHour; h < endHour; h++) {
                    // Create slots for :00 only (1 hour interval)
                    ['00'].forEach(min => {
                        const timeString = `${h.toString().padStart(2, '0')}:${min}`;
                        const slotBtn = document.createElement('button');
                        slotBtn.type = 'button'; // Prevent form submit
                        slotBtn.className = 'time-slot';
                        slotBtn.textContent = timeString;

                        // Check if past time (for today)
                        const slotDate = new Date(date);
                        slotDate.setHours(h, parseInt(min), 0, 0);
                        
                        if (slotDate < new Date()) {
                            slotBtn.disabled = true;
                            slotBtn.title = "Horário já passou";
                        }

                        slotBtn.onclick = () => {
                            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                            slotBtn.classList.add('selected');
                            
                            // Format for datetime-local input (YYYY-MM-DDTHH:mm)
                            // Adjust for timezone offset to keep local time correct
                            const offset = slotDate.getTimezoneOffset() * 60000;
                            const localISOTime = (new Date(slotDate - offset)).toISOString().slice(0, 16);
                            hiddenInput.value = localISOTime;
                        };

                        timeGrid.appendChild(slotBtn);
                    });
                }
            }
        }
    </script>
</body>
</html>
