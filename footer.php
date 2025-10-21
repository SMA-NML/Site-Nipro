  </div><!-- /.container -->
</main>

<footer class="bg-body border-top pt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-4">
        <div class="d-flex align-items-center mb-2">
          <img src="/img/logo.png" alt="Nipro" height="28" class="me-2">
        </div>
        <p class="text-secondary mb-2">Qualidade e segurança em soluções hospitalares.</p>
        <div class="d-flex gap-3 fs-4">
          <a class="link-secondary" href="https://www.linkedin.com/company/nipro-corporation-global/" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a class="link-secondary" href="https://www.youtube.com/@NiproGroup" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <div class="col-6 col-md-2">
        <h6 class="text-uppercase text-secondary">Institucional</h6>
        <ul class="list-unstyled">
          <li><a class="text-decoration-none" href="/sobre.php">Sobre</a></li>
          <li><a class="text-decoration-none" href="/privacidade.php">Privacidade (LGPD)</a></li>
          <li><a class="text-decoration-none" href="/contato.php">Contato</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-3">
        <h6 class="text-uppercase text-secondary">Produtos</h6>
        <ul class="list-unstyled">
          <li><a class="text-decoration-none" href="/oxig.php">Oxigenadores</a></li>
          <li><a class="text-decoration-none" href="/ace.php">Acessórios</a></li>
          <li><a class="text-decoration-none" href="/avf.php">AVF e Cateteres</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="text-uppercase text-secondary">Fale Conosco</h6>
        <ul class="list-unstyled">
          <li><i class="bi bi-envelope me-1"></i> <a class="text-decoration-none" href="mailto:<?= htmlspecialchars($contact_email) ?>"><?= htmlspecialchars($contact_email) ?></a></li>
          <?php if (!empty($contact_phone)): ?><li><i class="bi bi-telephone me-1"></i> <a class="text-decoration-none" href="tel:<?= preg_replace('/\D+/','',$contact_phone) ?>"><?= htmlspecialchars($contact_phone) ?></a></li><?php endif; ?>
          <?php if (!empty($contact_city)): ?><li><i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($contact_city) ?></li><?php endif; ?>
        </ul>
        <form class="d-flex gap-2 mt-2" action="/contato.php" method="get">
          <input type="hidden" name="assunto" value="Newsletter">
          <input type="email" class="form-control form-control-sm" name="email" placeholder="Seu e-mail" required>
          <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-send"></i></button>
        </form>
      </div>
    </div>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3 border-top mt-4 py-3 small text-secondary">
      <div>© <span id="year"></span> Nipro Medical Ltda. — Todos os direitos reservados.</div>
      <div><i class="bi bi-shield-lock"></i> Tratamento de dados conforme Lei Geral de Proteção de Dados (LGPD).</div>
    </div>
  </div>
</footer>

<!-- Banner LGPD simples -->
<div id="lgpdBanner" class="toast align-items-center text-bg-dark border-0 position-fixed bottom-0 start-50 translate-middle-x mb-3" role="alert" style="z-index:1080; display:none;">
  <div class="d-flex">
    <div class="toast-body">
      Utilizamos cookies para melhorar sua experiência. Ao continuar, você concorda com nossa <a href="/privacidade.php" class="link-light text-decoration-underline">Política de Privacidade</a>.
    </div>
    <button type="button" class="btn btn-success btn-sm m-2" id="lgpdOk"><i class="bi bi-check2-circle me-1"></i> Ok</button>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/nipro-modern.js"></script>

<!-- Script utilitário rápido (busca + LGPD) -->
<script>
  // Prefixa "site:dominio" na busca
  (function(){
    const f = document.getElementById('siteSearchForm');
    if (!f) return;
    const host = (location.host || 'nipro.com.br');
    f.addEventListener('submit', function(ev){
      const q = f.querySelector('[name="q"]');
      if (q && q.value && !q.value.includes('site:')) {
        q.value = 'site:' + host + ' ' + q.value;
      }
    });
  })();

  // Banner LGPD
  (function(){
    const key = 'nipro_lgpd_ok';
    if (!localStorage.getItem(key)) {
      const el = document.getElementById('lgpdBanner');
      if (el) { el.style.display = 'block'; new bootstrap.Toast(el).show(); }
      const ok = document.getElementById('lgpdOk');
      ok && ok.addEventListener('click', function(){
        localStorage.setItem(key, '1');
        const toast = bootstrap.Toast.getOrCreateInstance(document.getElementById('lgpdBanner'));
        toast.hide();
      });
    }
  })();
</script>

<!-- JSON-LD Organization (ajuste URLs das redes sociais quando tiver) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Nipro Medical Ltda.",
  "url": "https://<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'nipro.com.br') ?>",
  "logo": "https://<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'nipro.com.br') ?>/img/nipro-mark.svg",
  "sameAs": [
    "https://www.linkedin.com/company/nipro",
    "https://www.instagram.com/nipro",
    "https://www.youtube.com/@nipro"
  ]
}
</script>
</body>
</html>