session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Impacto - O Essencial do Jogo</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f6f7f8;
    color:#222;
}

/* TOPO */

.topbar{
    background:#0f4d3a;
    color:white;
    text-align:center;
    padding:10px;
    font-size:.9rem;
    letter-spacing:1px;
}

/* HEADER */

header{
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 8%;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.logo img{
    width:180px;
    transition:.3s;
}

.logo img:hover{
    transform:scale(1.03);
}

nav ul{
    list-style:none;
    display:flex;
    gap:35px;
}

nav a{
    text-decoration:none;
    color:#222;
    font-weight:500;
    transition:.3s;
    position:relative;
}

nav a:hover{
    color:#c6d800;
}

nav a::after{
    content:'';
    position:absolute;
    width:0;
    height:2px;
    background:#c6d800;
    left:0;
    bottom:-5px;
    transition:.3s;
}

nav a:hover::after{
    width:100%;
}

/* HERO */

.hero{
    min-height:90vh;

    background:
    linear-gradient(
    rgba(0,0,0,.75),
    rgba(0,0,0,.55)
    ),

    url('https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?auto=format&fit=crop&w=1800&q=80');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;

    padding:0 8%;
}

.hero-content{
    max-width:650px;
    color:white;
}

.hero-content span{
    color:#c6d800;
}

.hero-content h1{
    font-family:'Playfair Display',serif;
    font-size:5.5rem;
    line-height:1;
    margin-bottom:25px;
}

.hero-content p{
    font-size:1.1rem;
    line-height:1.8;
    margin-bottom:40px;
    color:#eee;
}

/* BOTÕES */

.btn{
    display:inline-block;
    text-decoration:none;
    padding:16px 35px;
    border-radius:50px;
    font-weight:600;
    transition:.3s;
}

.btn-primary{
    background:#c6d800;
    color:black;
}

.btn-primary:hover{
    transform:translateY(-4px);
}

.btn-secondary{
    border:2px solid white;
    color:white;
    margin-left:15px;
}

.btn-secondary:hover{
    background:white;
    color:black;
}

/* RESPONSIVO */

@media(max-width:900px){

    header{
        flex-direction:column;
        gap:20px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
        gap:15px;
    }

    .hero{
        text-align:center;
        justify-content:center;
    }

    .hero-content h1{
        font-size:3.5rem;
    }

    .btn{
        display:block;
        margin:10px auto;
        width:250px;
    }

    .btn-secondary{
        margin-left:auto;
    }
}

</style>
</head>

<body>

<div class="topbar">
🚚 ENTREGA PARA TODO O BRASIL • PRODUTOS OFICIAIS • COMPRA SEGURA
</div>

<header>

<div class="logo">
<a href="#">
<img src="https://i.ibb.co/gMRbvLwj/Whats-App-Image-2026-06-05-at-14-22-51.jpg" alt="Impacto">
</a>
</div>

<nav>
<ul>
<li><a href="#">Início</a></li>
<li><a href="#">Produtos</a></li>
<li><a href="#">Categorias</a></li>
<li><a href="#">Novidades</a></li>
<li><a href="#">Sobre Nós</a></li>
<li><a href="#">Contato</a></li>
</ul>
</nav>

</header>

<section class="hero">

<div class="hero-content">

<h1>
O ESSENCIAL<br>
<span>DO JOGO</span>
</h1>

<p>
Equipamentos, acessórios e vestuário esportivo para atletas que exigem qualidade, desempenho e estilo dentro e fora das quadras.
</p>

<a href="#" class="btn btn-primary">
Comprar Agora
</a>

<a href="#" class="btn btn-secondary">
Ver Produtos
</a>

</div>

</section>
<style>

/* TÍTULOS */

.section-title{
    text-align:center;
    margin-bottom:60px;
}

.section-title h2{
    font-family:'Playfair Display',serif;
    font-size:3rem;
    color:#111;
}

.section-title p{
    color:#777;
    margin-top:10px;
}

/* CATEGORIAS */

.categorias{
    padding:100px 8%;
    background:white;
}

.grid-categorias{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:25px;
}

.card-cat{
    background:#fff;
    border-radius:18px;
    padding:40px 20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
    transition:.3s;
    cursor:pointer;
}

.card-cat:hover{
    transform:translateY(-8px);
}

.card-cat .icon{
    font-size:3rem;
    margin-bottom:15px;
}

.card-cat h3{
    font-size:1rem;
}

/* ESTATÍSTICAS */

.stats{
    background:#0f4d3a;
    padding:70px 8%;
    color:white;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
    text-align:center;
}

.stats h2{
    font-size:3rem;
    color:#c6d800;
}

.stats p{
    margin-top:10px;
}

/* PRODUTOS */

.produtos{
    padding:100px 8%;
    background:#f6f7f8;
}

.grid-produtos{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
}

.card-produto{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
    transition:.3s;
}

.card-produto:hover{
    transform:translateY(-10px);
}

.card-produto img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.info{
    padding:25px;
}

.info h3{
    margin-bottom:10px;
    font-size:1.1rem;
}

.preco{
    font-size:1.4rem;
    font-weight:700;
    color:#0f4d3a;
    margin-bottom:20px;
}

.btn-produto{
    display:inline-block;
    background:#c6d800;
    color:black;
    text-decoration:none;
    padding:12px 20px;
    border-radius:30px;
    font-weight:600;
    transition:.3s;
}

.btn-produto:hover{
    transform:translateY(-3px);
}

/* RESPONSIVO */

@media(max-width:1100px){

    .grid-categorias{
        grid-template-columns:repeat(3,1fr);
    }

    .grid-produtos{
        grid-template-columns:repeat(2,1fr);
    }

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:700px){

    .grid-categorias{
        grid-template-columns:repeat(2,1fr);
    }

    .grid-produtos{
        grid-template-columns:1fr;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

}

</style>

<!-- CATEGORIAS -->

<section class="categorias">

<div class="section-title">
<h2>Categorias</h2>
<p>Encontre tudo para elevar seu desempenho.</p>
</div>

<div class="grid-categorias">

<div class="card-cat">
<div class="icon">🎾</div>
<h3>Raquetes</h3>
</div>

<div class="card-cat">
<div class="icon">🟢</div>
<h3>Bolas</h3>
</div>

<div class="card-cat">
<div class="icon">👟</div>
<h3>Tênis</h3>
</div>

<div class="card-cat">
<div class="icon">🎒</div>
<h3>Mochilas</h3>
</div>

<div class="card-cat">
<div class="icon">🏅</div>
<h3>Acessórios</h3>
</div>

<div class="card-cat">
<div class="icon">👕</div>
<h3>Vestuário</h3>
</div>

</div>

</section>

<!-- ESTATÍSTICAS -->

<section class="stats">

<div class="stats-grid">

<div>
<h2>5.000+</h2>
<p>Clientes Atendidos</p>
</div>

<div>
<h2>300+</h2>
<p>Produtos Premium</p>
</div>

<div>
<h2>98%</h2>
<p>Satisfação dos Clientes</p>
</div>

<div>
<h2>Brasil</h2>
<p>Entrega Nacional</p>
</div>

</div>

</section>

<!-- PRODUTOS -->

<section class="produtos">

<div class="section-title">
<h2>Produtos em Destaque</h2>
<p>Os favoritos dos nossos clientes.</p>
</div>

<div class="grid-produtos">

<div class="card-produto">

<img src="https://images.tcdn.com.br/img/img_prod/585092/tenis_wilson_rush_pro_5_branco_e_verde_masculino_14783_1_8a74d4aec1bfc120faeb490df5700732.jpg">

<div class="info">

<h3>Tênis Performance</h3>

<div class="preco">
R$ 1.499,90
</div>

<a href="#" class="btn-produto">
Comprar
</a>

</div>

</div>

<div class="card-produto">

<img src="https://images.tcdn.com.br/img/img_prod/1255283/180_raquete_tenis_wilson_pro_staff_97_classic_l3_sem_cordas_3069_1_191b5c721f91e32ee60ba5a36c976611.jpeg">

<div class="info">

<h3>Raquete Premium</h3>

<div class="preco">
R$ 2.199,90
</div>

<a href="#" class="btn-produto">
Comprar
</a>

</div>

</div>

<div class="card-produto">

<img src="https://images.tcdn.com.br/img/img_prod/589314/bola_de_tnis_wilson_championship_extra_duty_tu_1_20260509105428_8b8d66e0fa9d.jpg">

<div class="info">

<h3>Bolas Profissionais</h3>

<div class="preco">
R$ 72,90
</div>

<a href="#" class="btn-produto">
Comprar
</a>

</div>

</div>

<div class="card-produto">

<img src="https://http2.mlstatic.com/D_940696-MLA82336236343_022025-C.jpg">

<div class="info">

<h3>Mochila Esportiva</h3>

<div class="preco">
R$ 799,90
</div>

<a href="#" class="btn-produto">
Comprar
</a>

</div>

</div>

</div>

</section>
<style>

/* SOBRE */

.sobre{
    padding:100px 8%;
    background:white;

    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
}

.sobre img{
    width:100%;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,.10);
}

.sobre-texto h2{
    font-family:'Playfair Display',serif;
    font-size:3rem;
    margin-bottom:25px;
}

.sobre-texto p{
    line-height:2;
    color:#666;
    margin-bottom:20px;
}

/* DEPOIMENTOS */

.depoimentos{
    padding:100px 8%;
    background:#f6f7f8;
}

.grid-depoimentos{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
}

.depoimento{
    background:white;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.estrelas{
    color:#c6d800;
    font-size:1.2rem;
    margin-bottom:15px;
}

.depoimento p{
    color:#666;
    line-height:1.8;
    margin-bottom:15px;
}

.depoimento strong{
    color:#0f4d3a;
}

/* NEWSLETTER */

.newsletter{
    background:#0f4d3a;
    color:white;
    text-align:center;
    padding:100px 8%;
}

.newsletter h2{
    font-family:'Playfair Display',serif;
    font-size:3rem;
    margin-bottom:20px;
}

.newsletter p{
    max-width:600px;
    margin:auto;
    margin-bottom:30px;
    color:#ddd;
}

.newsletter form{
    max-width:650px;
    margin:auto;
    display:flex;
    gap:15px;
}

.newsletter input{
    flex:1;
    padding:18px;
    border:none;
    border-radius:50px;
    outline:none;
}

.newsletter button{
    border:none;
    background:#c6d800;
    padding:18px 30px;
    border-radius:50px;
    font-weight:700;
    cursor:pointer;
}

/* FOOTER */

footer{
    background:#081d16;
    color:white;
    padding:70px 8% 30px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:40px;
}

.footer-col h4{
    margin-bottom:20px;
    color:#c6d800;
}

.footer-col p,
.footer-col a{
    color:#cfcfcf;
    text-decoration:none;
    display:block;
    margin-bottom:12px;
}

.footer-col a:hover{
    color:white;
}

.copy{
    margin-top:50px;
    text-align:center;
    border-top:1px solid rgba(255,255,255,.1);
    padding-top:25px;
    color:#999;
}

/* RESPONSIVO */

@media(max-width:900px){

    .sobre{
        grid-template-columns:1fr;
    }

    .grid-depoimentos{
        grid-template-columns:1fr;
    }

    .footer-grid{
        grid-template-columns:1fr;
    }

    .newsletter form{
        flex-direction:column;
    }

}

</style>

<!-- SOBRE -->

<section class="sobre">

<img src="https://www.alexandretaleb.com.br/wp-content/uploads/2014/09/tenis-alexandre-taleb.jpg" alt="Sobre a Impacto">

<div class="sobre-texto">

<h2>Excelência em Cada Detalhe</h2>

<p>
A Impacto nasceu para oferecer produtos esportivos de alto desempenho para atletas e apaixonados pelo esporte. Trabalhamos com marcas reconhecidas e equipamentos selecionados para proporcionar conforto, tecnologia e resultados superiores.
</p>

<p>
Nosso compromisso é entregar qualidade, confiança e a melhor experiência de compra para clientes de todo o Brasil.
</p>

<a href="#" class="btn btn-primary">
Conheça Nossa História
</a>

</div>

</section>

<!-- DEPOIMENTOS -->

<section class="depoimentos">

<div class="section-title">
<h2>O Que Nossos Clientes Dizem</h2>
<p>A opinião de quem já compra na Impacto.</p>
</div>

<div class="grid-depoimentos">

<div class="depoimento">

<div class="estrelas">
★★★★★
</div>

<p>
Produtos de excelente qualidade e entrega muito rápida. Com certeza voltarei a comprar.
</p>

<strong>Lucas Martins</strong>

</div>

<div class="depoimento">

<div class="estrelas">
★★★★★
</div>

<p>
A melhor loja esportiva que encontrei. Ótimos preços e atendimento impecável.
</p>

<strong>Mariana Silva</strong>

</div>

<div class="depoimento">

<div class="estrelas">
★★★★★
</div>

<p>
Os produtos chegaram exatamente como anunciado. Recomendo para qualquer atleta.
</p>

<strong>Pedro Oliveira</strong>

</div>

</div>

</section>

<!-- NEWSLETTER -->

<section class="newsletter">

<h2>Receba Novidades</h2>

<p>
Cadastre seu e-mail e fique por dentro dos lançamentos, promoções e ofertas exclusivas.
</p>

<form>

<input type="email" placeholder="Digite seu e-mail">

<button type="submit">
Cadastrar
</button>

</form>

</section>

<!-- RODAPÉ -->

<footer>

<div class="footer-grid">

<div class="footer-col">

<h4>Impacto</h4>

<p>
O essencial do jogo para quem busca desempenho, qualidade e estilo.
</p>

</div>

<div class="footer-col">

<h4>Institucional</h4>

<a href="#">Sobre Nós</a>
<a href="#">Trocas e Devoluções</a>
<a href="#">Política de Privacidade</a>
<a href="#">Termos de Uso</a>

</div>

<div class="footer-col">

<h4>Ajuda</h4>

<a href="#">FAQ</a>
<a href="#">Pagamentos</a>
<a href="#">Entrega</a>
<a href="#">Suporte</a>

</div>

<div class="footer-col">

<h4>Contato</h4>

<p>contato@impacto.com.br</p>
<p>(41) 99999-9999</p>
<p>Curitiba - PR</p>

</div>

</div>

<div class="copy">
©️ 2026 Impacto • Todos os direitos reservados.
</div>

</footer>

</body>
</html>
