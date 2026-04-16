<?php include 'includes/data.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Impact & Sustainability Summit 2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ════════════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════════ -->
<section class="hero">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="hero-badge">Sustentabilidade &amp; Impacto</span>
                <div class="event-date">15 de Outubro de 2025 &nbsp;|&nbsp; São Paulo, Brasil</div>
                <h1>Global Impact &amp;<br>Sustainability Summit</h1>
                <p class="lead mt-3 text-center mx-auto">
                    O maior encontro internacional que conecta Startups de Impacto, ONGs, líderes
                    corporativos e especialistas em ESG para construir juntos um futuro sustentável.
                </p>
                <a href="#inscricao" class="btn btn-hero btn-lg mt-4 px-5">
                    Inscreva-se Gratuitamente
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     SOBRE
════════════════════════════════════════════════════════════ -->
<section class="section-sobre">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="section-label"></div>
                <h2>Quem faz parte deste movimento?</h2>
                <p class="mt-2" style="color: var(--grey-mid);">Quatro pilares que transformam o debate em ação.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card pillar-card p-4 text-center">
                    <h5 class="card-title">Startups de Impacto</h5>
                    <p class="card-text text-muted small">
                        Empreendedores que usam tecnologia e inovação para resolver problemas socioambientais em escala.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card pillar-card p-4 text-center">
                    <h5 class="card-title">ONGs</h5>
                    <p class="card-text text-muted small">
                        Organizações que trabalham na linha de frente da transformação social e ambiental.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card pillar-card p-4 text-center">
                    <h5 class="card-title">Grandes Marcas</h5>
                    <p class="card-text text-muted small">
                        Corporações comprometidas com metas ambiciosas de sustentabilidade e responsabilidade social.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card pillar-card p-4 text-center">
                    <h5 class="card-title">ESG</h5>
                    <p class="card-text text-muted small">
                        Especialistas que guiam organizações em práticas de governança ambiental, social e corporativa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     FORMULÁRIO
════════════════════════════════════════════════════════════ -->
<section class="section-form" id="inscricao">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="section-label"></div>
                <h2>Faça sua Inscrição</h2>
                <p style="color: var(--grey-mid);">Vagas limitadas. Garanta já o seu lugar no Summit.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-wrapper">
                    <form id="form-inscricao" method="post" novalidate>

                        <!-- Nome -->
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nome" name="nome"
                                   placeholder="Seu nome completo">
                            <div class="invalid-feedback" id="erro-nome"></div>
                        </div>

                        <!-- Email e Telefone -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="seu@email.com">
                                <div class="invalid-feedback" id="erro-email"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="telefone" class="form-label">Telefone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="telefone" name="telefone"
                                       placeholder="(00) 00000-0000">
                                <div class="invalid-feedback" id="erro-telefone"></div>
                            </div>
                        </div>

                        <!-- Cidade -->
                        <div class="mb-3">
                            <label for="cidade" class="form-label">Cidade <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="cidade" name="cidade"
                                   placeholder="Ex: São Paulo">
                            <div class="invalid-feedback" id="erro-cidade"></div>
                        </div>

                        <!-- Tipo de Participante -->
                        <div class="mb-3">
                            <label for="tipo-participante" class="form-label">
                                Tipo de Participante <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="tipo-participante" name="tipo_participante">
                                <option value="" disabled selected>Selecione seu perfil</option>
                                <?php foreach ($participantTypes as $type): ?>
                                    <option value="<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback" id="erro-tipo"></div>
                        </div>

                        <!-- Campos do Empreendedor -->
                        <div id="entrepreneur-fields" class="mb-3">
                            <p class="entrepreneur-title">Informações sobre sua Startup</p>
                            <div class="mb-3">
                                <label for="startup-nome" class="form-label">Nome da Startup / Empresa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="startup-nome" name="startup_nome"
                                       placeholder="Nome da sua empresa">
                                <div class="invalid-feedback" id="erro-startup-nome"></div>
                            </div>
                            <div class="mb-0">
                                <label for="setor-impacto" class="form-label">Setor de Impacto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="setor-impacto" name="setor_impacto"
                                       placeholder="Ex: Agro, Educação, Saúde...">
                                <div class="invalid-feedback" id="erro-setor"></div>
                            </div>
                        </div>

                        <!-- Interesses -->
                        <div class="mb-3">
                            <label class="form-label">
                                Interesses no Evento <span class="text-danger">*</span>
                                <span class="text-muted fw-normal small">(máximo 3)</span>
                            </label>
                            <div class="row g-2">
                                <?php foreach ($interests as $interest): ?>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input interesse-check" type="checkbox"
                                               name="interesses[]"
                                               id="interesse-<?= htmlspecialchars(strtolower(str_replace(' ', '-', $interest))) ?>"
                                               value="<?= htmlspecialchars($interest) ?>">
                                        <label class="form-check-label"
                                               for="interesse-<?= htmlspecialchars(strtolower(str_replace(' ', '-', $interest))) ?>">
                                            <?= htmlspecialchars($interest) ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="text-danger small mt-1" id="erro-interesses" style="display:none;">
                                Selecione pelo menos 1 interesse.
                            </div>
                        </div>

                        <!-- Mensagem com contador -->
                        <div class="mb-3">
                            <label for="mensagem" class="form-label">Mensagem / Observações</label>
                            <textarea class="form-control" id="mensagem" name="mensagem"
                                      rows="4" placeholder="Escreva uma mensagem, dúvidas ou expectativas..."></textarea>
                            <div class="char-counter mt-1">
                                <span id="char-count">0 / 500</span>
                            </div>
                        </div>

                        <!-- Aceite de Termos -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="aceite-termos"
                                       name="aceite_termos">
                                <label class="form-check-label" for="aceite-termos">
                                    Li e concordo com os <a href="#" class="text-accent">Termos de Participação</a>
                                    e a <a href="#" class="text-accent">Política de Privacidade</a>.
                                    <span class="text-danger">*</span>
                                </label>
                            </div>
                            <div class="text-danger small mt-1" id="erro-termos" style="display:none;">
                                Você precisa aceitar os termos para continuar.
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <button type="button" id="btn-preview" class="btn btn-outline-secondary flex-fill">
                                Visualizar Resumo
                            </button>
                            <button type="submit" class="btn btn-primary flex-fill fw-semibold">
                                Enviar Inscrição
                            </button>
                        </div>

                    </form>

                    <div id="success-msg" style="display:none;" class="text-center py-5">
                        <div class="success-icon mb-4">&#10003;</div>
                        <h3 class="fw-800 mb-2">Formulário Enviado com Sucesso!</h3>
                        <p class="text-muted mb-0">Sua inscrição foi recebida. Em breve você receberá um e-mail de confirmação.</p>
                    </div>
                </div><!-- /.form-wrapper -->
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     MODAL — PREVIEW
════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-header-dark">
                <h5 class="modal-title" id="previewModalLabel">Resumo da Inscrição</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body px-4 py-3" id="modal-content">
            </div>
            <div class="modal-footer">
                <p class="text-muted small me-auto">Revise os dados acima antes de enviar.</p>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary"
                        onclick="document.getElementById('form-inscricao').submit()">
                    Confirmar e Enviar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════════════════ -->
<footer class="text-center">
    <div class="container">
        <p class="mb-0">
            &copy; 2025 Global Impact &amp; Sustainability Summit
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
