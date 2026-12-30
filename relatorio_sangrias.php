<?php
require_once __DIR__ . '/config.php';

$mesSelecionado = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
$anoSelecionado = isset($_GET['ano']) ? (int)$_GET['ano'] : (int)date('Y');

// Lista de Sangrias do mês
$stmt = $pdo->prepare("
    SELECT data_referencia, valor_sangria 
    FROM tab_caixa_diario 
    WHERE MONTH(data_referencia) = ? 
      AND YEAR(data_referencia) = ? 
      AND valor_sangria > 0
    ORDER BY data_referencia ASC
");
$stmt->execute([$mesSelecionado, $anoSelecionado]);
$sangrias = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalSangrias = 0;
foreach ($sangrias as $s) {
    $totalSangrias += (float)$s['valor_sangria'];
}

$mesesNomes = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$nomeMes = $mesesNomes[$mesSelecionado];

include('nav/header.php');
?>
<body>
<?php include('../../topo.php'); ?>

<div class="container-fluid px-3 py-0">

    <!-- Cabeçalho -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 15px; background: #fff; padding: 10px 15px; border-radius: 8px; border: 1px solid #e5e7eb;">
        
        <!-- Título -->
        <div style="min-width: 200px;">
            <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #111827;">Relat&oacute;rio de Sangrias</h2>
            <div style="font-size: 12px; color: #6b7280; font-weight: 500;">
                M&ecirc;s: <?= $nomeMes ?> de <?= $anoSelecionado ?>
            </div>
        </div>

        <!-- Botões Direita -->
        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <button class="lc-btn-outline" onclick="window.history.back()" style="height: 32px; padding: 0 15px; font-size: 12px; background: #fff; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                &larr; Voltar
            </button>
        </div>
    </div>

    <!-- Área Principal -->
    <div style="max-width: 800px; margin: 0 auto;">
        
        <!-- Card Resumo -->
        <div class="lc-card" style="margin-bottom: 15px; background: #fdf0ef; border: 1px solid #fadbd8; border-radius: 6px; padding: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; border-left: 4px solid #e74c3c;">
            <div style="font-size: 12px; font-weight: 700; color: #c0392b; text-transform: uppercase;">Total de Sangrias no M&ecirc;s</div>
            <div style="font-size: 28px; font-weight: 900; color: #c0392b; margin-top: 5px;">R$ <?= number_format($totalSangrias, 2, ',', '.') ?></div>
        </div>

        <!-- Tabela -->
        <div class="lc-section-panel">
            <div class="lc-section-header">
                <span class="lc-section-title saida-color"><i class="bi bi-dash-circle"></i> Sangrias Registradas</span>
                <span class="lc-badge-count"><?= count($sangrias) ?></span>
            </div>
            <div class="lc-table-wrap">
                <?php if (count($sangrias) === 0): ?>
                    <div style="padding: 40px; text-align: center; color: #777; font-size: 14px;">
                        Nenhuma sangria registrada neste m&ecirc;s.
                    </div>
                <?php else: ?>
                    <table class="lc-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th style="text-align: right;">Valor da Sangria</th>
                                <th style="width: 36px; text-align: center;">
                                    <input type="checkbox" id="chkTodasSangrias" title="Selecionar todas" aria-label="Selecionar todas as sangrias" style="cursor: pointer; vertical-align: middle;">
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sangrias as $s): 
                                $dataBr = date('d/m/Y', strtotime($s['data_referencia']));
                                $valorFmt = number_format((float)$s['valor_sangria'], 2, ',', '.');
                            ?>
                            <tr class="linha-sangria" style="cursor: pointer;">
                                <td>
                                    <div style="font-weight: 600; color: #333;"><?= $dataBr ?></div>
                                </td>
                                <td style="text-align: right; font-weight: 700; color: #c0392b;">
                                    R$ <?= $valorFmt ?>
                                </td>
                                <td style="text-align: center;">
                                    <input type="checkbox" class="chk-sangria" data-centavos="<?= (int)round((float)$s['valor_sangria'] * 100) ?>" aria-label="Selecionar sangria de <?= $dataBr ?>" style="cursor: pointer; vertical-align: middle;">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <?php if (count($sangrias) > 0): ?>
            <!-- Soma das sangrias selecionadas (fora da área de rolagem) -->
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 10px 16px; background: #f7f8fa; border-top: 1px solid #e2e4e9; flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 600; color: #6b7280;">
                    <span id="qtdSelecionadas">Nenhuma selecionada</span>
                    <button type="button" id="btnLimparSelecao" class="lc-btn-outline" style="display: none; height: 26px; padding: 0 10px; font-size: 11px; background: #fff; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer;">Limpar</button>
                </div>
                <div style="font-size: 12px; font-weight: 700; color: #6b7280;">
                    Total selecionado:
                    <span id="totalSelecionado" style="font-size: 16px; font-weight: 800; color: #c0392b; margin-left: 6px;">R$ 0,00</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
    </div>

</div>

<div style="position: fixed; bottom: 10px; right: 15px; font-size: 11px; color: #9ca3af; z-index: 9999; font-family: 'Inter', sans-serif; pointer-events: none;">
    By Marcelo Silvestro
</div>

<?php include('../../baixo.php'); ?>
<script src="../../menu.js.hhvm"></script>
<script>
// Seleção de sangrias para conferência: soma em centavos, só na tela (nada é gravado).
(function () {
    var todas = document.getElementById('chkTodasSangrias');
    if (!todas) return; // mês sem sangrias

    var checks = Array.prototype.slice.call(document.querySelectorAll('.chk-sangria'));
    var btnLimpar = document.getElementById('btnLimparSelecao');

    function atualizar() {
        var qtd = 0, centavos = 0;
        checks.forEach(function (c) {
            if (c.checked) {
                qtd++;
                centavos += parseInt(c.getAttribute('data-centavos'), 10);
            }
            c.closest('tr').style.background = c.checked ? '#fdf0ef' : '';
        });
        todas.checked = qtd === checks.length;
        todas.indeterminate = qtd > 0 && qtd < checks.length;
        btnLimpar.style.display = qtd > 0 ? '' : 'none';
        document.getElementById('qtdSelecionadas').textContent =
            qtd === 0 ? 'Nenhuma selecionada' : qtd + (qtd === 1 ? ' selecionada' : ' selecionadas');
        document.getElementById('totalSelecionado').textContent =
            'R$ ' + (centavos / 100).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function marcarTodas(valor) {
        checks.forEach(function (c) { c.checked = valor; });
        atualizar();
    }

    checks.forEach(function (c) {
        c.addEventListener('change', atualizar);
        // Clicar em qualquer ponto da linha também marca/desmarca
        c.closest('tr').addEventListener('click', function (e) {
            if (e.target === c) return;
            c.checked = !c.checked;
            atualizar();
        });
    });
    todas.addEventListener('change', function () { marcarTodas(todas.checked); });
    btnLimpar.addEventListener('click', function () { marcarTodas(false); });

    // O navegador pode restaurar as marcações ao recarregar ou voltar para a página
    window.addEventListener('pageshow', atualizar);
})();
</script>

</body>
</html>
