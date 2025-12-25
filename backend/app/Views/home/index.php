<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbearia MN - Estilo e Tradição</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/carousel.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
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
                    <li><a href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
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
        <div class="servicos-grid">
            <?php if(isset($data['servicos']) && !empty($data['servicos'])): ?>
                <?php foreach($data['servicos'] as $servico): ?>
                    <div class="servico-card">
                        <div class="servico-icon">✂️</div>
                        <h3><?= $servico['nome'] ?></h3>
                        <p><?= $servico['descricao'] ?></p>
                        <span class="preco">R$ <?= number_format($servico['preco'], 2, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback se não houver dados do banco -->
                <div class="servico-card">
                    <div class="servico-icon">✂️</div>
                    <h3>Corte de Cabelo</h3>
                    <p>Cortes executados com precisão e estilo</p>
                    <span class="preco">R$ 50,00</span>
                </div>
                <div class="servico-card">
                    <div class="servico-icon">🧔</div>
                    <h3>Barba & Bigode</h3>
                    <p>Acabamento impecável com produtos premium</p>
                    <span class="preco">R$ 35,00</span>
                </div>
            <?php endif; ?>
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
        <form class="agendamento-form" action="<?= BASE_URL ?>/agendamento/store" method="POST">
            <input type="text" name="nome" placeholder="Seu Nome" required>
            <input type="tel" name="telefone" placeholder="Seu Telefone" required>
            <select name="servico" required>
                <option value="">Escolha o Serviço</option>
                <?php if(isset($data['servicos'])): ?>
                    <?php foreach($data['servicos'] as $servico): ?>
                        <option value="<?= $servico['id'] ?>"><?= $servico['nome'] ?> - R$ <?= number_format($servico['preco'], 2, ',', '.') ?></option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="1">Corte de Cabelo</option>
                    <option value="2">Barba & Bigode</option>
                <?php endif; ?>
            </select>
            <input type="datetime-local" name="data_hora" required>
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

    <script src="<?= BASE_URL ?>/assets/js/caroseul.js"></script>
</body>
</html>
