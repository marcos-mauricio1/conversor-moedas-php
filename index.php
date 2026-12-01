<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Converor de Moedas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>

        <?php

        //cotação vinda da API Do banco central
        $inicio = date("m-d-Y", strtotime("-7 days"));
        $fim = date("m-d-Y");

        $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\'' . $inicio . '\'&@dataFinalCotacao=\'' . $fim . '\'&$top=100&$format=json&$select=cotacaoCompra,dataHoraCotacao';


        $dados = json_decode(file_get_contents($url), true);

        $cotacao = $dados["value"][0]["cotacaoCompra"];



        //requisição get para pegar o saldo do index.html
        $saldo = (float) $_GET["num"] ?? 0;
        $conversao = $saldo / $cotacao;


        //formatação de moedas com intecionalização
        

        $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);

        // Testei com echo e funciona porem para deixar melhor visuamente vou colocar dentro de uma tabela
        

        // echo ("Seus " . numfmt_format_currency($padrao, $saldo, "BRL") . "equivalem a " . numfmt_format_currency($padrao, $conversao, "USD")); 
        

        ?>

        <div class="resultado">
            <table>

                <h1>Conversor de moedas</h1>
                <thead>
                    <tr>
                        <th>Informação</th>
                        <th>Valor</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Cotação atual (BCB)</td>
                        <td><?= numfmt_format_currency($padrao, $cotacao, "BRL"); ?></td>
                    </tr>

                    <tr>
                        <td>Saldo</td>
                        <td><?= numfmt_format_currency($padrao, $saldo, "BRL") ?></td>
                    </tr>

                    <tr>
                        <td>Valor convertido</td>
                        <td><?= numfmt_format_currency($padrao, $conversao, "USD") ?></td>
                    </tr>

                </tbody>
            </table>
        </div>
        <a href="javascript:history.go(-1)" class="btn-voltar">← Voltar</a>
    </main>
</body>

</html>