<?php
function binarioParaTexto($binario) {
    $binario = preg_replace('/\s+/', '', $binario);
    if (!preg_match('/^[01]+$/', $binario)) {
        return "Binário inválido!";
    }
    
    $texto = '';
    $bytes = str_split($binario, 8);
    foreach ($bytes as $byte) {
        if (strlen($byte) === 8) {
            $texto .= chr(bindec($byte));
        }
    }
    return $texto;
}

$feedback = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['binario_completo'])) {
        $cpf_binario = $_POST['binario_completo'];
        $cpf_decodificado = binarioParaTexto($cpf_binario);
        
        if (strlen($cpf_binario) !== 88) {
            $feedback = "<div class='error'>❌ ERRO: Você digitou ".strlen($cpf_binario)." bits. O CPF precisa ter EXATAMENTE 88 bits (11 bytes). Comece novamente!</div>";
        } else {
            $feedback = "<div class='error'>✔️ CPF completo! Mas... ❌ Formato inválido! Por favor, digite novamente.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel ="stylesheet" href="css/cpf.css">
    <title>Cadastro de CPF</title>
 
</head>
<body>
    <h1>Cadastro de CPF</h1>
    
    <div class="container">
        <div class="instructions">
            <p>Por favor, digite seu CPF em código binário. Cada dígito do CPF deve ser convertido para 8 bits (1 byte).</p>
            <p>Exemplo: O número 1 em binário é <code>00110001</code> (ASCII para '1').</p>
            <p>Digite um bit por vez no campo abaixo:</p>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <input type="text" id="bitInput" maxlength="1" pattern="[01]" 
                   title="Apenas 0 ou 1 são permitidos" placeholder="0 ou 1">
            <button onclick="adicionarBit()"  style="background-color:rgb(213, 10, 10);">Adicionar Bit</button>
            <button onclick="limparTudo()" style="background-color:rgb(94, 212, 30);">Limpar Tudo</button>
        </div>
        
        <h3>Byte Atual:</h3>
        <div id="binario_parcial" class="byte-block current-byte"></div>
        
        <h3>Progresso do CPF Binário:</h3>
        <div id="binario_completo"></div>
        
        <h3>CPF Decodificado Parcial:</h3>
        <input type="text" id="cpf_decodificado" readonly style="width: 100%; padding: 10px; font-size: 18px;">
        
        <div style="margin: 20px 0;">
            <span class="counter">Bits digitados: <span id="bitCounter">0</span>/88</span>
        </div>
        
        <form method="post" style="margin-top: 30px;">
            <input type="hidden" id="binario_hidden" name="binario_completo">
            <button type="submit" disabled id="submitBtn" style="padding: 10px 20px; font-size: 18px; background-color: #FFCCCC;">
                Enviar CPF Binário (88 bits completos necessários)
            </button>
        </form>
        
        <?php echo $feedback; ?>
    </div>

    <script>
        let currentByte = '';
        
        function adicionarBit() {
            const bitInput = document.getElementById('bitInput');
            const binarioParcial = document.getElementById('binario_parcial');
            const binarioCompleto = document.getElementById('binario_completo');
            const cpfDecodificado = document.getElementById('cpf_decodificado');
            const submitBtn = document.getElementById('submitBtn');
            const binarioHidden = document.getElementById('binario_hidden');
            const bitCounter = document.getElementById('bitCounter');
            
            // Verifica se é 0 ou 1
            if (bitInput.value !== '0' && bitInput.value !== '1') {
                alert('ERRO: Apenas os dígitos 0 ou 1 são permitidos!');
                bitInput.value = '';
                bitInput.focus();
                return;
            }
            
            // Adiciona o bit ao byte atual
            currentByte += bitInput.value;
            binarioParcial.textContent = currentByte;
            
            // Quando completar 8 bits (1 byte)
            if (currentByte.length === 8) {
                // Adiciona ao binário completo
                if (binarioCompleto.textContent.length > 0) {
                    binarioCompleto.innerHTML += ' <span class="byte-block">' + currentByte + '</span>';
                } else {
                    binarioCompleto.innerHTML = '<span class="byte-block">' + currentByte + '</span>';
                }
                
                // Decodifica apenas o byte atual
                const caractere = String.fromCharCode(parseInt(currentByte, 2));
                const cpfAtual = cpfDecodificado.value + caractere;
                cpfDecodificado.value = cpfAtual;
                
                // Reseta o byte atual
                currentByte = '';
                binarioParcial.textContent = '';
                
                // Atualiza o contador de bits
                const totalBits = (binarioCompleto.textContent.replace(/\s+/g, '').length);
                bitCounter.textContent = totalBits;
                
                // Atualiza o campo hidden com todos os bits
                const todosOsBits = binarioCompleto.textContent.replace(/\s+/g, '');
                binarioHidden.value = todosOsBits;
                
                // Habilita o botão de enviar quando tiver 88 bits (11 bytes)
                submitBtn.disabled = todosOsBits.length !== 88;
            }
            
            // Limpa o campo de entrada e foca nele novamente
            bitInput.value = '';
            bitInput.focus();
        }
        
        function limparTudo() {
            currentByte = '';
            document.getElementById('binario_parcial').textContent = '';
            document.getElementById('binario_completo').innerHTML = '';
            document.getElementById('cpf_decodificado').value = '';
            document.getElementById('binario_hidden').value = '';
            document.getElementById('bitCounter').textContent = '0';
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('bitInput').focus();
            
            // Adiciona um alerta para piorar a experiência
            alert('Todos os bits foram apagados! Comece novamente do zero.');
        }
    </script>
</body>
</html>