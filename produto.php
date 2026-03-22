<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Produto | RolimStorms</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header class="navbar">
        <div class="logo-area">
            <img src="img/logo.png" class="logo-img">
            <div class="logo-text">
                RolimStorms <br>
                <small>Inovação & Tecnologia</small>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="moda.html" class="active">Moda</a></li>
                <li><a href="carrinho.html">Carrinho</a></li>
                <li><a href="#sobre">Sobre</a></li>
            </ul>
        </nav>
    </header>

    <section class="main-section">

        <!-- GALERIA -->
        <div class="info-block">
            <div class="service-img-box">
                <img id="img-principal" class="service-img" src="" alt="">
            </div>

            <div class="icon-group" id="galeria"></div>
        </div>

        <!-- INFO DO PRODUTO -->
        <div class="info-block">
            <h1 id="nome-produto"></h1>
            <p id="descricao" style="margin:15px 0; color:#ccc;"></p>
            <h2 id="valor" style="color:#a269ff;"></h2>
            <div style="margin:20px 0;">
                <p style="margin-bottom:10px;">Tamanho:</p>

                <div class="btn-group" id="tamanhos">
                    <button class="btn small" onclick="selecionarTamanho('P')">P</button>
                    <button class="btn small" onclick="selecionarTamanho('M')">M</button>
                    <button class="btn small" onclick="selecionarTamanho('G')">G</button>
                </div>

                <p id="tamanho-selecionado" style="margin-top:10px;color:#a269ff;"></p>
            </div>


            <a href="#" class="btn" onclick="adicionarCarrinho()">Adicionar ao carrinho</a>


            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                            Informações
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the first item's accordion body.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                            Comunicado Importante
                        </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">1-Reembolsos só serão realizados após o produto retornar ao endereço do remetente e chegar novamente à nossa base. O cliente tem o prazo de 7 dias corridos após o recebimento para entrar em contato com o nosso suporte pelo e-mail: EQUIPEROLIMSORMS@GMAIL.COM
                            <br>
                            2-Não nos responsabilizamos por atrasos, extravios ou problemas causados pelos Correios. Após efetuarmos a postagem, a entrega passa a ser de responsabilidade dos Correios. Oferecemos suporte e acompanhamento do caso, porém a responsabilidade é inteiramente dos Correios.
                            <br>
                            3-Ao preencher seu endereço, certifique-se de que todas as informações estão corretas. Em alguns casos conseguimos alterar o endereço após a compra, porém em outros isso não é possível.
                            <br>
                            4-Se os Correios tentarem realizar a entrega e não houver sucesso, o produto será direcionado para a agência mais próxima do seu endereço. Ele ficará disponível para retirada por até 5 dias úteis. Caso o cliente não faça a retirada dentro desse prazo, a mercadoria retornará para o nosso centro de distribuição no RJ.
                            Nesse caso, será necessário gerar uma nova etiqueta de envio, e um novo frete será cobrado, pois o cliente não realizou a retirada no prazo estabelecido.
                            <br>
                            5-Para trocas por defeito de fábrica, é necessário enviar fotos e vídeos do produto para análise da nossa equipe.
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <footer class="footer">
        <p class="footer-links">
            <a href="moda.html">Voltar para produtos</a>
        </p>
    </footer>

    <script>
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");

        fetch(`api/produto.php?id=${id}`)
            .then(res => res.json())
            .then(produto => {

                document.getElementById("nome-produto").innerText = produto.nome;
                document.getElementById("descricao").innerText = produto.descricao;
                document.getElementById("valor").innerText = "R$ " + Number(produto.valor).toFixed(2);

                const imgPrincipal = document.getElementById("img-principal");
                imgPrincipal.src = produto.imagem1;

                const galeria = document.getElementById("galeria");

                [produto.imagem1, produto.imagem2, produto.imagem3].forEach(img => {
                    if (img) {
                        galeria.innerHTML += `
                    <img src="${img}" 
                         style="width:60px; cursor:pointer; border-radius:6px"
                         onclick="document.getElementById('img-principal').src='${img}'">
                `;
                    }
                });
            });
    </script>

    <!-- CODIOGO DO ACCORDION -->
    <script>
        document.querySelectorAll(".accordion-button").forEach(button => {
            button.addEventListener("click", () => {

                const item = button.closest(".accordion-item");
                const body = item.querySelector(".accordion-collapse");
                const isOpen = !button.classList.contains("collapsed");

                // Fecha todos
                document.querySelectorAll(".accordion-collapse").forEach(c => {
                    c.style.maxHeight = null;
                    c.classList.remove("show");
                });

                document.querySelectorAll(".accordion-button").forEach(b => {
                    b.classList.add("collapsed");
                });

                // Abre o clicado
                if (!isOpen) {
                    body.classList.add("show");
                    body.style.maxHeight = body.scrollHeight + "px";
                    button.classList.remove("collapsed");
                }
            });
        });
    </script>

    <script>
        let tamanhoSelecionado = null;

        function selecionarTamanho(tamanho) {
            tamanhoSelecionado = tamanho;

            document.getElementById("tamanho-selecionado").innerText =
                "Tamanho selecionado: " + tamanho;

            document.querySelectorAll("#tamanhos .btn").forEach(btn => {
                btn.style.background = "#a269ff";
            });
        }

        function adicionarCarrinho() {

            if (!tamanhoSelecionado) {
                alert("Escolha um tamanho antes de adicionar ao carrinho");
                return;
            }

            const produto = {
                id: id,
                nome: document.getElementById("nome-produto").innerText,
                valor: document.getElementById("valor").innerText.replace("R$ ", ""),
                imagem: document.getElementById("img-principal").src,
                tamanho: tamanhoSelecionado,
                qtd: 1
            };

            let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];

            const existente = carrinho.find(p =>
                p.id == produto.id && p.tamanho == produto.tamanho
            );

            if (existente) {
                existente.qtd++;
            } else {
                carrinho.push(produto);
            }

            localStorage.setItem("carrinho", JSON.stringify(carrinho));
            alert("Produto adicionado ao carrinho 🛒");
        }
    </script>


</body>

</html>