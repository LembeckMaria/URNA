<?php
session_start();
include 'includes/header.php';
include 'includes/crud.php';


$partidos = listarPartidos();
?>
<div class="pamonha" >
    <div class="sla"></div>
    <div class="azul" id="botao-votar">Clique<br> para <br> votar</div>
</div>

<div id="popup-urna" class="popup-overlay" style="display: none;">
    <div class="popup-content">
        <button id="fechar-popup" class="fechar-btn">&times;</button>
        <div class="card-urna">
            <?php if (isset($_GET['popup'])): ?>
                <?php if (isset($_GET['voto'])): ?>
                    <?php if ($_GET['voto'] === 'ok'): ?>
                        <h3 style="color:lime;">Voto computado com sucesso!</h3>
                    <?php elseif ($_GET['voto'] === 'branco' || $_GET['voto'] === 'nulo' || $_GET['voto'] === 'legenda'): ?>
                        <h3 style="color:orange;">Voto registrado!</h3>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (isset($_GET['tipo']) && $_GET['tipo'] === 'candidato'): ?>
                    <div class="photo" style="background-image: url('<?= htmlspecialchars($_GET['foto']); ?>');"></div>
                    <div class="nomCand"><?= htmlspecialchars($_GET['nome']); ?></div>
                    <div class="numberCand"><?= htmlspecialchars($_GET['numero']); ?></div>
                    <div class="dudao"><?= htmlspecialchars($_GET['partido']); ?></div>

                    <form action="votar.php" method="POST">
                        <input type="hidden" name="numero" value="<?= htmlspecialchars($_GET['numero']); ?>">
                        <button type="submit" class="btnVotar">VOTAR NO CANDIDATO</button>
                    </form>

                <?php elseif (isset($_GET['tipo']) && $_GET['tipo'] === 'partido'): ?>
                     <div class="photo" style="background-image: url('<?= htmlspecialchars($_GET['foto']); ?>');"></div>
                     <div class="nomPartido"><?= htmlspecialchars($_GET['nome']); ?></div>
                     <div class="numPartido"><?= htmlspecialchars($_GET['numero']); ?></div>
                      <form action="votar.php" method="POST">
                        <input type="hidden" name="numero" value="<?= htmlspecialchars($_GET['numero']); ?>">
                        <input type="hidden" name="tipo" value="legenda">
                        <button type="submit" class="btnLegenda">VOTAR POR LEGENDA</button>
                    </form>

                <?php elseif (isset($_GET['erro'])): ?>
                    <h3 style="color:white;">Nenhum candidato ou partido encontrado.</h3>
                    <form action="buscar.php" method="GET">
                        <input type="password" name="numero" placeholder="Digite novamente" required>
                        <button type="submit" class="button-urna">➜</button>
                    </form>
                    <div class="botoes-voto-simples">
                        <form action="votar.php" method="POST" style="display: inline;">
                            <input type="hidden" name="tipo" value="branco">
                            <button type="submit" class="btnBranco">BRANCO</button>
                        </form>
                        <form action="votar.php" method="POST" style="display: inline;">
                            <input type="hidden" name="tipo" value="nulo">
                            <button type="submit" class="btnNulo">NULO</button>
                        </form>
                    </div>

                <?php else: ?>
                    <form action="buscar.php" method="GET">
                        <h3>DIGITE O NÚMERO</h3>
                        <input type="password" name="numero" required>
                         <button type="submit" class="button-urna">➜</button>
                    </form>
                    <div class="botoes-voto-simples">
                        <form action="votar.php" method="POST" style="display: inline;">
                            <input type="hidden" name="tipo" value="branco">
                            <button type="submit" class="btnBranco">BRANCO</button>
                        </form>
                        <form action="votar.php" method="POST" style="display: inline;">
                            <input type="hidden" name="tipo" value="nulo">
                            <button type="submit" class="btnNulo">NULO</button>
                        </form>
                    </div>

                <?php endif; ?>
            <?php else: ?>
                 <form action="buscar.php" method="GET">
                    <h3>DIGITE O NÚMERO</h3>
                    <input type="password" name="numero" required>
                    <button type="submit" class="button-urna">➜</button>
                </form>
                 <div class="botoes-voto-simples">
                    <form action="votar.php" method="POST" style="display: inline;">
                        <input type="hidden" name="tipo" value="branco">
                        <button type="submit" class="btnBranco">BRANCO</button>
                    </form>
                    <form action="votar.php" method="POST" style="display: inline;">
                        <input type="hidden" name="tipo" value="nulo">
                        <button type="submit" class="btnNulo">NULO</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Som de voto computado com sucesso -->
<audio id="som-sucesso" src="assets/audio/confirma.mp3" preload="auto"></audio>

<script>

    // Função para obter parâmetros da URL
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const popupElement = document.getElementById('popup-urna');
        const voto = getQueryParam('voto');
        const erro = getQueryParam('erro');

        // Se houver um parâmetro de sucesso ou erro (e o pop-up estiver visível), 
        // significa que acabamos de retornar de votar.php
        if (voto || erro) {
            // Se houver um voto de sucesso (e a tela de confirmação estiver visível)
            if (voto === 'ok') {
                const audio = document.getElementById('som-sucesso');
                if (audio) {
                    audio.play().catch((e) => {
                        console.log("Erro ao tocar o som:", e);
                    });
                }
            }

            // --- LÓGICA DE FECHAMENTO AUTOMÁTICO ---
            
            // Tempo em milissegundos para mostrar a mensagem de sucesso/erro (Ex: 3 segundos)
            const tempoParaFechar = 1000; 

            setTimeout(() => {
                // Remove todos os parâmetros da URL (popup, voto, erro, etc.)
                // e recarrega a página. Isso fecha o pop-up.
                window.location.href = window.location.pathname; // Redireciona para /index.php
            }, tempoParaFechar);
        }
        
        // --- Lógica para ABRIR o Pop-up (Mantida) ---
        // Se o pop-up estiver visível (i.e. 'popup=1' ou 'tipo=candidato' na URL), 
        // garantimos que a classe de exibição esteja ativa.

        if (getQueryParam('popup') || getQueryParam('tipo')) {
             if (popupElement) {
                popupElement.style.display = 'flex';
            }
        }

        // Lógica para FECHAMENTO MANUAL do Pop-up (Botão 'x')
        const fecharBtn = document.getElementById('fechar-popup');
        if (fecharBtn) {
            fecharBtn.addEventListener('click', function() {
                // Redireciona para index.php sem parâmetros para fechar o pop-up
                window.location.href = window.location.pathname; 
            });
        }
    });

    // Função para obter parâmetros da URL
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    // Quando a página carregar
    document.addEventListener('DOMContentLoaded', function () {
        const voto = getQueryParam('voto');
        if (voto === 'ok') {
            const audio = document.getElementById('som-sucesso');
            if (audio) {
                audio.play().catch((e) => {
                    console.log("Erro ao tocar o som:", e);
                });
            }
        }
    });
</script>


<?php
include 'includes/footer.php';
?>