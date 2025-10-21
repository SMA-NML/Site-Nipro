<?php
// sobre.php — Página Sobre moderna (usa header.php e footer.php existentes)
// Requisitos esperados:
// - header.php deve abrir o HTML e carregar Bootstrap/CSS globais (opcionalmente AOS).
// - footer.php deve fechar o HTML e, se possível, carregar JS globais (Bootstrap/AOS).
// - Esta página contém apenas o conteúdo principal (hero, counters, timeline, MVV, equipe, CTA).

include 'header.php';
?>

<main id="conteudo-sobre">
  <!-- HERO -->
  <section class="hero position-relative d-grid place-items-center text-white" style="min-height:58vh;background:url('assets/img/hero-sobre.jpg') center/cover no-repeat;">
    <span class="position-absolute top-0 start-0 w-100 h-100" style="background:rgba(0,0,0,.45)"></span>
    <div class="container position-relative text-center" data-aos="fade-up">
      <span class="badge rounded-pill text-bg-primary mb-3 px-3 py-2"><i class="bi bi-award me-1"></i> Qualidade e Inovação</span>
      <h1 class="display-5 fw-bold mb-3">Sobre a Nipro Medical Ltda.</h1>
      <p class="lead mx-auto" style="max-width: 880px;">
        Há décadas entregando soluções médicas com foco em segurança do paciente, eficiência clínica e parceria com profissionais da saúde.
      </p>
      <div class="mt-3">
        <a href="produtos.php" class="btn btn-outline-light btn-lg">
          <i class="bi bi-box-seam me-2"></i>Conheça nossos produtos
        </a>
      </div>
    </div>
  </section>

  <!-- NÚMEROS (Counters) -->
  <section class="py-5 bg-body">
    <div class="container">
      <div class="row text-center g-4" data-aos="fade-up">
        <div class="col-6 col-md-3">
          <div class="counter fw-bold" style="font-size:clamp(2rem,4vw,3rem)" data-target="25">0</div>
          <div class="opacity-75">anos no Brasil</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="counter fw-bold" style="font-size:clamp(2rem,4vw,3rem)" data-target="1200">0</div>
          <div class="opacity-75">hospitais atendidos</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="counter fw-bold" style="font-size:clamp(2rem,4vw,3rem)" data-target="15">0</div>
          <div class="opacity-75">linhas de produtos</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="counter fw-bold" style="font-size:clamp(2rem,4vw,3rem)" data-target="100">0</div>
          <div class="opacity-75">% foco em qualidade</div>
        </div>
      </div>
    </div>
  </section>

  <!-- HISTÓRIA (Timeline) -->
  <section class="py-5">
    <div class="container">
      <div class="row align-items-start g-5">
        <div class="col-lg-5" data-aos="fade-right">
          <h2 class="fw-bold mb-3">Nossa História</h2>
          <p class="text-secondary">
            Uma trajetória construída com pesquisa, desenvolvimento e compromisso com a saúde. Conheça marcos importantes que nos trouxeram até aqui.
          </p>
          <hr class="my-4">
          <div class="d-flex align-items-center gap-3 mb-2">
            <span class="icon-circle lg"><i class="bi bi-shield-check"></i></span>
            <div>
              <div class="fw-semibold">Compliance e Qualidade</div>
              <small class="text-secondary">Processos alinhados a padrões internacionais.</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="icon-circle lg"><i class="bi bi-heart-pulse"></i></span>
            <div>
              <div class="fw-semibold">Cuidado ao Paciente</div>
              <small class="text-secondary">Segurança e confiabilidade em primeiro lugar.</small>
            </div>
          </div>
        </div>
        <div class="col-lg-7" data-aos="fade-left">
          <div class="position-relative ps-4" style="--brand:#0d6efd">
            <span class="position-absolute top-0 bottom-0 start-0" style="width:2px;background:rgba(13,110,253,.25)"></span>
            <div class="mb-3 ps-2 position-relative">
              <span class="position-absolute start-0 translate-middle rounded-circle" style="width:10px;height:10px;background:var(--brand);box-shadow:0 0 0 4px rgba(13,110,253,.15);"></span>
              <h6 class="mb-1">1999</h6>
              <p class="mb-0 text-secondary">Início das operações no Brasil, estabelecendo parcerias com centros de referência.</p>
            </div>
            <div class="mb-3 ps-2 position-relative">
              <span class="position-absolute start-0 translate-middle rounded-circle" style="width:10px;height:10px;background:var(--brand);box-shadow:0 0 0 4px rgba(13,110,253,.15);"></span>
              <h6 class="mb-1">2008</h6>
              <p class="mb-0 text-secondary">Ampliação do portfólio com linhas para cirurgias cardíacas e terapia intensiva.</p>
            </div>
            <div class="mb-3 ps-2 position-relative">
              <span class="position-absolute start-0 translate-middle rounded-circle" style="width:10px;height:10px;background:var(--brand);box-shadow:0 0 0 4px rgba(13,110,253,.15);"></span>
              <h6 class="mb-1">2016</h6>
              <p class="mb-0 text-secondary">Produção nacional de dispositivos-chave, fortalecendo a cadeia local.</p>
            </div>
            <div class="mb-3 ps-2 position-relative">
              <span class="position-absolute start-0 translate-middle rounded-circle" style="width:10px;height:10px;background:var(--brand);box-shadow:0 0 0 4px rgba(13,110,253,.15);"></span>
              <h6 class="mb-1">2022</h6>
              <p class="mb-0 text-secondary">Investimentos em P&D para oxigenadores e cateteres de última geração.</p>
            </div>
            <div class="mb-0 ps-2 position-relative">
              <span class="position-absolute start-0 translate-middle rounded-circle" style="width:10px;height:10px;background:var(--brand);box-shadow:0 0 0 4px rgba(13,110,253,.15);"></span>
              <h6 class="mb-1">2025</h6>
              <p class="mb-0 text-secondary">Integração digital com parceiros e iniciativas de sustentabilidade.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MISSÃO, VISÃO, VALORES -->
  <section class="py-5 bg-body-secondary">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">Missão, Visão e Valores</h2>
        <p class="text-secondary m-0">Os princípios que guiam nossas decisões e nosso compromisso com a saúde.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="50">
          <div class="card h-100 shadow-sm">
            <div class="card-body p-4">
              <div class="icon-circle"><i class="bi bi-bullseye"></i></div>
              <h5 class="card-title">Missão</h5>
              <p class="card-text text-secondary">
                Desenvolver e disponibilizar soluções médico-hospitalares que elevem a qualidade do cuidado, com segurança e eficiência clínica.
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="150">
          <div class="card h-100 shadow-sm">
            <div class="card-body p-4">
              <div class="icon-circle"><i class="bi bi-eye"></i></div>
              <h5 class="card-title">Visão</h5>
              <p class="card-text text-secondary">
                Ser referência em inovação e confiabilidade no segmento de dispositivos médicos no Brasil e na América Latina.
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="250">
          <div class="card h-100 shadow-sm">
            <div class="card-body p-4">
              <div class="icon-circle"><i class="bi bi-stars"></i></div>
              <h5 class="card-title">Valores</h5>
              <ul class="text-secondary mb-0">
                <li>Ética e compliance</li>
                <li>Qualidade e segurança</li>
                <li>Respeito às pessoas</li>
                <li>Inovação contínua</li>
                <li>Sustentabilidade</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

   <!-- CTA -->
  <section class="py-5" style="background:linear-gradient(135deg, rgba(13,110,253,.1), rgba(13,110,253,.03));">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8" data-aos="fade-right">
          <h3 class="mb-2">Quer falar com nosso time?</h3>
          <p class="text-secondary m-0">Tire dúvidas sobre produtos, cadastro e suporte técnico.</p>
        </div>
        <div class="col-lg-4 text-lg-end" data-aos="fade-left">
          <a href="contato.php#fale-conosco" class="btn btn-primary btn-lg">
            <i class="bi bi-telephone me-2"></i> Fale com a Nipro
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- JS da página (independente do footer): anima counters + inicializa AOS se existir) -->
<script>
(function(){
  // Inicializa AOS (se a lib estiver presente em header/footer)
  document.addEventListener('DOMContentLoaded', function(){
    if (window.AOS && typeof AOS.init === 'function') {
      AOS.init({ once: true, duration: 700, easing: 'ease-out' });
    }
  });

  // Counters usando IntersectionObserver
  const $counters = document.querySelectorAll('.counter');
  if ('IntersectionObserver' in window && $counters.length) {
    const animate = (el) => {
      const target = +el.getAttribute('data-target');
      const duration = 1200;
      const start = performance.now();
      const from = 0;
      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const value = Math.floor(from + (target - from) * progress);
        el.textContent = value.toLocaleString('pt-BR');
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver((entries, obs)=>{
      entries.forEach(entry=>{
        if (entry.isIntersecting) {
          animate(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, {threshold:.35});
    $counters.forEach(c => io.observe(c));
  }
})();
</script>

<?php include 'footer.php'; ?>
